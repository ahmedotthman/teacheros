<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ExamTakerController extends Controller
{
    /**
     * Start or Continue an Exam Attempt
     */
    public function show(Exam $exam)
    {
        $user = Auth::user();

        // 1. Check Enrollment
        if (!$user->enrolledCourses->contains($exam->course_id)) {
            return redirect()->route('student.browse')->with('error', 'يجب أن تكون مشتركاً في الكورس لدخول الامتحان.');
        }

        // 2. CHECK FOR COMPLETED ATTEMPT
        // We look for the LATEST completed attempt.
        $completedAttempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', $user->id)
            ->whereNotNull('submitted_at')
            ->latest()
            ->first();

        // CRITICAL CHANGE: Only block if an attempt exists AND retake is NOT allowed
        // If 'allow_retake' is true, we ignore this check and proceed to create a new attempt below.
        if ($completedAttempt && !$completedAttempt->allow_retake) {
            return redirect()->route('student.exam.results', $exam->id);
        }

        // 3. Start or Resume Attempt
        // This will find an existing "started" attempt (if they refreshed) OR create a fresh one
        // because the query above didn't block us.
        $attempt = ExamAttempt::firstOrCreate(
            [
                'exam_id' => $exam->id,
                'user_id' => $user->id,
                'status' => 'started' 
            ],
            [
                'started_at' => now(),
                'score' => 0,
                'answers_log' => []
            ]
        );

        // 4. Calculate Remaining Time
        $remainingSeconds = null;
        if ($exam->duration_minutes > 0) {
            $endTime = $attempt->started_at->copy()->addMinutes($exam->duration_minutes);
            $remainingSeconds = now()->diffInSeconds($endTime, false);

            if ($remainingSeconds <= 0) {
                return $this->submit(new Request(), $exam, true); 
            }
        }

        $exam->load('questions');

        return view('student.exam.take', compact('exam', 'attempt', 'remainingSeconds'));
    }

    /**
     * Handle Exam Submission
     */
    public function submit(Request $request, Exam $exam, $forced = false)
    {
        $user = Auth::user();
        
        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', $user->id)
            ->where('status', 'started')
            ->first();

        if (!$attempt) {
            return redirect()->route('student.exam.results', $exam->id);
        }

        // 1. Merge Answers
        $submittedAnswers = $request->input('answers', []);
        
        // 2. Grading Logic
        $totalMark = 0;
        $earnedMark = 0;
        $exam->load('questions');

        foreach($exam->questions as $question) {
            $qid = $question->id;
            $qMark = $question->pivot->mark ?? $question->default_mark;
            $totalMark += $qMark;

            if (isset($submittedAnswers[$qid])) {
                $userAns = $submittedAnswers[$qid];
                $isCorrect = false;
                
                $options = is_string($question->options) ? json_decode($question->options, true) : $question->options;

                if ($question->type === 'mcq') {
                    foreach($options as $idx => $opt) {
                        if (($opt['is_correct'] ?? false) && (string)$idx === (string)$userAns) {
                            $isCorrect = true;
                        }
                    }
                } elseif ($question->type === 'truefalse') {
                    $correctVal = $options['correct_value'] ?? null;
                    $userBool = filter_var($userAns, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                    if ($userBool === $correctVal) $isCorrect = true;
                }
                
                if ($isCorrect) $earnedMark += $qMark;
            }
        }

        // 3. Determine Pass/Fail
        $passPercent = $exam->pass_percentage;
        $scorePercent = ($totalMark > 0) ? ($earnedMark / $totalMark) * 100 : 0;
        $isPassed = $scorePercent >= $passPercent;

        // 4. Update Attempt
        $attempt->update([
            'status' => $isPassed ? 'passed' : 'failed',
            'score' => $earnedMark,
            'submitted_at' => now(),
            'answers_log' => $submittedAnswers
        ]);

        // 5. Gamification (Optional checks)
        if ($isPassed) {
            if (method_exists($user, 'awardTrophies')) {
                $user->awardTrophies(25);
            }
        }

        $message = $forced ? 'انتهى الوقت! تم تسليم الإجابات تلقائياً.' : 'تم تسليم الامتحان بنجاح.';
        
        return redirect()->route('student.exam.results', $exam->id)->with('success', $message);
    }

    public function results(Exam $exam)
    {
        $user = Auth::user();

        $completedAttempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('user_id', $user->id)
            ->whereNotNull('submitted_at')
            ->latest()
            ->first();

        if (!$completedAttempt) {
            return redirect()->route('student.exam.take', $exam->id)
                ->with('error', 'لم تقم بأداء هذا الامتحان بعد.');
        }

        return view('student.exam.result', compact('exam', 'completedAttempt'));
    }
}