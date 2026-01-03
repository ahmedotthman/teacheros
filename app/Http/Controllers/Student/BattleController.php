<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Battle;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BattleController extends Controller
{
    private const INITIAL_HP = 100;
    private const MAX_ROUNDS = 50; 
    private const BASE_DAMAGE = 15;
    private const BACKFIRE_DAMAGE = 10;
    private const HEAL_AMOUNT = 30;
    private const AI_DELAY_SECONDS = 20; 
    private const AI_USER_ID = 999999999;

    public function lobby() { return view('student.battle.lobby'); }

    public function matchmake(Request $request)
    {
        $user = Auth::user();
        $request->validate(['character' => 'required', 'mode' => 'required|in:pvp,ai']);

        // 1. CLEANUP: Delete old waiting battles created by this user or stale battles
        Battle::where('status', 'waiting')
            ->where('player1_id', $user->id)
            ->delete();
            
        // Delete ghosts (battles waiting for > 10 seconds without updates)
        Battle::where('status', 'waiting')
            ->where('updated_at', '<', Carbon::now()->subSeconds(10))
            ->delete();

        // 2. AI MODE
        if ($request->mode === 'ai') {
            $battle = Battle::create([
                'uuid' => Str::uuid(),
                'player1_id' => $user->id,
                'player1_char' => $request->character,
                'player2_char' => $this->getRandomAIChar($request->character),
                'status' => 'started',
            ]);
            $this->initBattleData($battle, true);
            return response()->json(['status' => 'joined', 'battle_id' => $battle->id, 'message' => 'Initializing Simulation...']);
        }
        
        // 3. PVP MODE: Find Active Waiting Battle
        // Only get battles updated in the last 10 seconds (Active Host)
        $battle = Battle::where('status', 'waiting')
            ->where('player1_id', '!=', $user->id)
            ->whereNull('player2_id')
            ->where('updated_at', '>=', Carbon::now()->subSeconds(10)) 
            ->first();

        if ($battle) {
            $battle->update(['player2_id' => $user->id, 'player2_char' => $request->character, 'status' => 'started']);
            $this->initBattleData($battle, false);
            return response()->json(['status' => 'joined', 'battle_id' => $battle->id, 'message' => 'Opponent Found!']);
        }

        // 4. CREATE NEW WAITING BATTLE
        $battle = Battle::create([
            'uuid' => Str::uuid(), 
            'player1_id' => $user->id, 
            'player1_char' => $request->character, 
            'player2_char' => 'unknown', 
            'status' => 'waiting'
        ]);
        
        return response()->json(['status' => 'waiting', 'battle_id' => $battle->id, 'message' => 'Searching for students...']);
    }

    public function cancel(Request $request)
    {
        $user = Auth::user();
        if($request->battle_id) {
            Battle::where('id', $request->battle_id)
                  ->where('player1_id', $user->id)
                  ->where('status', 'waiting')
                  ->delete();
        }
        return response()->json(['success' => true]);
    }

    public function arena(Battle $battle)
    {
        $user = Auth::user();
        if ($battle->player1_id !== $user->id && $battle->player2_id !== $user->id) abort(403);
        $isP1 = ($battle->player1_id === $user->id);
        $opponent = ($battle->game_state['is_ai_match'] ?? false) ? (object)['name' => 'T.I.T.A.N [AI]', 'id' => self::AI_USER_ID] : ($isP1 ? $battle->player2 : $battle->player1);
        
        // Ensure this matches the generated view path
        return view('student.battle.live', compact('battle', 'isP1', 'opponent'));
    }

    public function getState(Battle $battle)
    {
        // HEARTBEAT: Update timestamp if waiting so we know this lobby is alive
        if($battle->status === 'waiting') {
            $battle->touch(); 
        }

        $state = $battle->game_state;
        
        if (!isset($state['turn_start_at'])) {
            $state['turn_start_at'] = Carbon::now()->toIso8601String();
            $battle->game_state = $state;
            $battle->save();
        }

        // Ensure Question Exists
        $bq = DB::table('battle_questions')->where('battle_id', $battle->id)->where('round_number', $battle->turn)->first();
        if (!$bq) {
            $q = Question::where('type', 'mcq')->inRandomOrder()->first();
            if ($q) {
                DB::table('battle_questions')->insert([
                    'battle_id' => $battle->id, 
                    'question_id' => $q->id, 
                    'round_number' => $battle->turn
                ]);
            }
        }

        // --- AI TIME CHECK ---
        if (($state['is_ai_match'] ?? false) && $battle->status === 'started') {
            $turnStart = Carbon::parse($state['turn_start_at']);
            if (Carbon::now()->greaterThanOrEqualTo($turnStart->addSeconds(self::AI_DELAY_SECONDS))) {
                $state = $this->processAIMove($battle, $state);
                $battle->game_state = $state;
                $battle->save();
            }
        }

        $bq = DB::table('battle_questions')->where('battle_id', $battle->id)->where('round_number', $battle->turn)->first();
        $question = $bq ? Question::find($bq->question_id) : null;

        return response()->json([
            'status' => $battle->status,
            'turn' => $battle->turn,
            'state' => $state,
            'current_question' => $this->formatQuestion($question),
            'winner' => $battle->winner_id
        ])->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    public function submitMove(Request $request, Battle $battle)
    {
        $user = Auth::user();
        $isP1 = ($battle->player1_id === $user->id);
        
        $battle->refresh();
        $state = $battle->game_state;
        
        if ($battle->status !== 'started') return response()->json(['success'=>false]);

        $correct = false;
        $correctIndex = null;
        $selectedIndex = null;
        $powerupType = null;

        if($request->type === 'answer') {
            $selectedIndex = (int)$request->answer;
            $bq = DB::table('battle_questions')->where('battle_id', $battle->id)->where('round_number', $battle->turn)->first();
            if($bq) {
                $q = Question::find($bq->question_id);
                $correctIndex = $this->getCorrectAnswerIndex($q);
                $correct = $this->checkAnswer($q, $request->answer);
            }
        } elseif ($request->type === 'powerup') {
            $correct = true; 
            $powerupType = $request->powerup_key;
            $this->applyPowerup($state, $isP1, $request->powerup_key);
        }

        $state = $this->applyMoveResult($state, $isP1, $correct, $request->type, $selectedIndex, $correctIndex, $powerupType);
        
        $battle->turn++; 
        // DELAY NEXT TURN START BY 4 SECONDS (Animation Buffer)
        $state['turn_start_at'] = Carbon::now()->addSeconds(4)->toIso8601String();
        
        $battle->game_state = $state;
        $battle->save();

        $this->checkWin($battle, $state);

        return response()->json(['success' => true, 'correct' => $correct, 'correct_index' => $correctIndex]);
    }

    private function applyMoveResult($state, $isP1, $correct, $type, $selectedIndex = null, $correctIndex = null, $powerupType = null)
    {
        $me = $isP1 ? 'p1' : 'p2';
        $enemy = $isP1 ? 'p2' : 'p1';
        $action = 'attack';
        $damage = 0;
        $isCrit = false;

        if ($type === 'powerup') {
            $action = 'powerup';
        } elseif ($correct) {
            $damage = self::BASE_DAMAGE;
            if ($state[$me]['buffs']['amp']) { $damage *= 2.5; $isCrit = true; $state[$me]['buffs']['amp'] = false; }
            if ($state[$enemy]['buffs']['shield']) { $damage = 0; $state[$enemy]['buffs']['shield'] = false; $action = 'blocked'; }
            $state[$enemy]['hp'] = max(0, $state[$enemy]['hp'] - $damage);
        } else {
            $action = 'miss';
            $damage = self::BACKFIRE_DAMAGE;
            $state[$me]['hp'] = max(0, $state[$me]['hp'] - $damage);
        }

        $state['last_move'] = [
            'attacker' => $me,
            'action' => $action,
            'powerup_type' => $powerupType, 
            'damage' => $damage,
            'is_crit' => $isCrit,
            'correct' => $correct,
            'selected_index' => $selectedIndex,
            'correct_index' => $correctIndex
        ];
        return $state;
    }

    private function processAIMove($battle, $state)
    {
        $correctIndex = 0;
        $aiSelectedIndex = 0;
        $isCorrect = true; 

        $bq = DB::table('battle_questions')->where('battle_id', $battle->id)->where('round_number', $battle->turn)->first();
        if (!$bq) {
             $q = Question::where('type', 'mcq')->inRandomOrder()->first();
             if($q) {
                 DB::table('battle_questions')->insert(['battle_id'=>$battle->id, 'question_id'=>$q->id, 'round_number'=>$battle->turn]);
                 $bq = (object)['question_id' => $q->id];
             }
        }

        if ($bq) {
            $q = Question::find($bq->question_id);
            if ($q) {
                $correctIndex = $this->getCorrectAnswerIndex($q);
                $aiSelectedIndex = $correctIndex;
            }
        }
        
        $state = $this->applyMoveResult($state, false, $isCorrect, 'answer', (int)$aiSelectedIndex, (int)$correctIndex);
        $battle->turn++;
        $state['turn_start_at'] = Carbon::now()->addSeconds(4)->toIso8601String();
        
        $this->checkWin($battle, $state);
        return $state;
    }

    private function initBattleData($battle, $isAI)
    {
        $qs = Question::where('type', 'mcq')->inRandomOrder()->take(self::MAX_ROUNDS)->get();
        foreach($qs as $i => $q) { DB::table('battle_questions')->insert(['battle_id'=>$battle->id, 'question_id'=>$q->id, 'round_number'=>$i+1]); }
        $battle->game_state = [
            'turn_start_at' => Carbon::now()->toIso8601String(),
            'is_ai_match' => $isAI,
            'p1' => ['hp' => 100, 'inventory' => ['heal'=>1,'shield'=>1,'amp'=>1], 'buffs'=>['shield'=>false, 'amp'=>false]],
            'p2' => ['hp' => 100, 'inventory' => ['heal'=>1,'shield'=>1,'amp'=>1], 'buffs'=>['shield'=>false, 'amp'=>false]],
            'last_move' => null
        ];
        $battle->save();
    }

    private function checkWin($battle, $state)
    {
        $win = null;
        if ($state['p1']['hp'] <= 0) $win = ($state['is_ai_match'] ? self::AI_USER_ID : $battle->player2_id);
        elseif ($state['p2']['hp'] <= 0) $win = $battle->player1_id;
        
        if ($win !== null) { 
            $battle->status = 'finished'; 
            $battle->winner_id = ($win == self::AI_USER_ID) ? null : $win; 
            $battle->save(); 

            if ($battle->winner_id) {
                $winner = \App\Models\User::find($battle->winner_id);
                if ($winner) {
                    $winner->awardTrophies(50);
                    $winner->checkDailyStreak();
                }
            }
        }
    }

    private function checkAnswer($q, $idx) {
        $opts = is_string($q->options) ? json_decode($q->options, true) : $q->options;
        return filter_var($opts[$idx]['is_correct'] ?? false, FILTER_VALIDATE_BOOLEAN);
    }
    
    private function getCorrectAnswerIndex($q) {
        if (!$q) return 0;
        $opts = is_string($q->options) ? json_decode($q->options, true) : $q->options;
        if (!is_array($opts)) return 0;
        foreach ($opts as $idx => $opt) { 
            if (filter_var($opt['is_correct'] ?? false, FILTER_VALIDATE_BOOLEAN)) return (int)$idx; 
        }
        return 0;
    }

    private function formatQuestion($q) {
        if(!$q) return null;
        $opts = is_string($q->options) ? json_decode($q->options, true) : $q->options;
        return [ 'text' => $q->question_text, 'options' => $opts ];
    }
    
    private function getRandomAIChar($uChar) {
        $cs = ['physicist','entropy','tesla','prism'];
        return $cs[array_rand(array_diff($cs, [$uChar]))];
    }
    
    private function applyPowerup(&$state, $isP1, $key) {
        $p = $isP1 ? 'p1' : 'p2';
        if(isset($state[$p]['inventory'][$key]) && $state[$p]['inventory'][$key] > 0) {
            $state[$p]['inventory'][$key]--;
            if($key=='heal') $state[$p]['hp'] = min(100, $state[$p]['hp']+self::HEAL_AMOUNT);
            if($key=='shield') $state[$p]['buffs']['shield'] = true;
            if($key=='amp') $state[$p]['buffs']['amp'] = true;
        }
    }
}