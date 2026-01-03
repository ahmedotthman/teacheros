<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Course;
use Illuminate\Support\Facades\DB;

class PhysicsQuestionBankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Find or Create a Physics Course to attach questions to
        $course = Course::firstOrCreate(
            ['title' => 'الفيزياء - الصف الثالث الثانوي'],
            [
                'description' => 'منهج الفيزياء للثانوية العامة: الكهربية، المغناطيسية، والفيزياء الحديثة.',
                'price' => 0,
                'status' => 'published',
                'teacher_id' => 1 // Ensure this user ID exists or change it
            ]
        );

        $questions = [
            // --- UNIT 1: ELECTRICITY (Ohm's Law & Kirchhoff) ---
            [
                'type' => 'mcq',
                'question_text' => 'سلك معدني طوله L ومساحة مقطعه A ومقاومته R. إذا زاد طوله إلى الضعف وقلت مساحة مقطعه إلى النصف، فإن مقاومته تصبح:',
                'default_mark' => 2,
                'explanation' => 'بما أن R = ρL/A. عند زيادة الطول للضعف (2L) وتقليل المساحة للنصف (0.5A)، تصبح المقاومة الجديدة 2 / 0.5 = 4 أضعاف.',
                'options' => [
                    ['text' => 'R', 'is_correct' => false],
                    ['text' => '2R', 'is_correct' => false],
                    ['text' => '4R', 'is_correct' => true],
                    ['text' => '8R', 'is_correct' => false],
                ]
            ],
            [
                'type' => 'mcq',
                'question_text' => 'في قانون كيرشوف الأول، مجموع التيارات الداخلة إلى نقطة يساوي مجموع التيارات الخارجة منها. هذا القانون يعبر عن مبدأ حفظ:',
                'default_mark' => 1,
                'explanation' => 'قانون كيرشوف الأول يعتمد على مبدأ حفظ الشحنة الكهربية.',
                'options' => [
                    ['text' => 'الطاقة', 'is_correct' => false],
                    ['text' => 'الشحنة', 'is_correct' => true],
                    ['text' => 'الكتلة', 'is_correct' => false],
                    ['text' => 'كمية التحرك', 'is_correct' => false],
                ]
            ],
            [
                'type' => 'truefalse',
                'question_text' => 'عند توصيل عدة مقاومات على التوازي، تكون المقاومة المكافئة أصغر من أصغر مقاومة في المجموعة.',
                'default_mark' => 1,
                'explanation' => 'في التوصيل على التوازي، يزداد عدد المسارات المتاحة للتيار، مما يقلل المقاومة الكلية لتكون أقل من أقل مقاومة.',
                'options' => ['correct_value' => true]
            ],

            // --- UNIT 2: MAGNETIC EFFECT ---
            [
                'type' => 'mcq',
                'question_text' => 'سلك مستقيم يمر به تيار كهربي موضوع عمودياً على مجال مغناطيسي منتظم. تكون القوة المغناطيسية المؤثرة عليه:',
                'default_mark' => 1,
                'explanation' => 'القوة F = BIL sin(theta). عندما يكون السلك عمودياً (الزاوية 90)، تكون القوة قيمة عظمى.',
                'options' => [
                    ['text' => 'صفر', 'is_correct' => false],
                    ['text' => 'قيمة عظمى', 'is_correct' => true],
                    ['text' => 'نصف القيمة العظمى', 'is_correct' => false],
                    ['text' => 'لا تتأثر', 'is_correct' => false],
                ]
            ],
            [
                'type' => 'mcq',
                'question_text' => 'جلفانومتر مقاومة ملفه 50 أوم، يراد تحويله إلى أميتر يقيس تياراً أقصاه 10 أمثال التيار الذي يتحمله الجلفانومتر. قيمة مجزئ التيار (Rs) المطلوبة هي:',
                'default_mark' => 3,
                'explanation' => 'القانون: Rs = (Ig * Rg) / (I - Ig). بما أن I = 10 Ig، فإن Rs = (Ig * 50) / (9 Ig) = 50/9 = 5.55 أوم.',
                'options' => [
                    ['text' => '5.55 أوم', 'is_correct' => true],
                    ['text' => '10 أوم', 'is_correct' => false],
                    ['text' => '50 أوم', 'is_correct' => false],
                    ['text' => '0.5 أوم', 'is_correct' => false],
                ]
            ],

            // --- UNIT 3: INDUCTION ---
            [
                'type' => 'mcq',
                'question_text' => 'تعتمد فكرة عمل المحول الكهربي على ظاهرة:',
                'default_mark' => 1,
                'explanation' => 'المحول الكهربي يعتمد على الحث المتبادل بين ملفين (ابتدائي وثانوي).',
                'options' => [
                    ['text' => 'الحث الذاتي', 'is_correct' => false],
                    ['text' => 'الحث المتبادل', 'is_correct' => true],
                    ['text' => 'التأثير الكهروحراري', 'is_correct' => false],
                    ['text' => 'عزم الازدواج', 'is_correct' => false],
                ]
            ],
            [
                'type' => 'mcq',
                'question_text' => 'وفقاً لقاعدة لينز، يكون اتجاه التيار المستحث بحيث:',
                'default_mark' => 2,
                'explanation' => 'قاعدة لينز تنص على أن التيار المستحث يولد مجالاً مغناطيسياً يعاكس التغير في الفيض المسبب له.',
                'options' => [
                    ['text' => 'يزيد التغير في الفيض', 'is_correct' => false],
                    ['text' => 'يعاكس التغير في الفيض المسبب له', 'is_correct' => true],
                    ['text' => 'يكون في نفس اتجاه المجال الأصلي دائماً', 'is_correct' => false],
                    ['text' => 'لا علاقة له بالفيض', 'is_correct' => false],
                ]
            ],

            // --- UNIT 4: AC CIRCUITS ---
            [
                'type' => 'mcq',
                'question_text' => 'في دائرة الرنين (RLC)، تكون المعاوقة الكلية للدائرة:',
                'default_mark' => 2,
                'explanation' => 'في حالة الرنين، تتلاشى المفاعلة الحثية مع المفاعلة السعوية (XL = Xc)، وتصبح المعاوقة Z مساوية للمقاومة الأومية R فقط (أقل قيمة).',
                'options' => [
                    ['text' => 'مساوية للصفر', 'is_correct' => false],
                    ['text' => 'أقل ما يمكن ومساوية للمقاومة الأومية', 'is_correct' => true],
                    ['text' => 'أكبر ما يمكن', 'is_correct' => false],
                    ['text' => 'مساوية للفرق بين المفاعلتين', 'is_correct' => false],
                ]
            ],

            // --- MODERN PHYSICS ---
            [
                'type' => 'mcq',
                'question_text' => 'في التأثير الكهروضوئي، انبعاث الإلكترونات من سطح المعدن يتوقف على:',
                'default_mark' => 1,
                'explanation' => 'شرط الانبعاث هو أن يكون تردد الضوء الساقط أكبر من التردد الحرج للمعدن. الشدة تؤثر في عدد الإلكترونات فقط بعد تحقق الشرط.',
                'options' => [
                    ['text' => 'شدة الضوء الساقط', 'is_correct' => false],
                    ['text' => 'تردد الضوء الساقط', 'is_correct' => true],
                    ['text' => 'زمن التعرض للضوء', 'is_correct' => false],
                    ['text' => 'سرعة الضوء', 'is_correct' => false],
                ]
            ],
            [
                'type' => 'mcq',
                'question_text' => 'يعتبر الليزر ضوءاً مترابطاً (Coherent) لأن فوتوناته:',
                'default_mark' => 1,
                'explanation' => 'الترابط يعني أن الفوتونات تنطلق بنفس الطور ولها نفس التردد والاتجاه.',
                'options' => [
                    ['text' => 'لها نفس الشدة', 'is_correct' => false],
                    ['text' => 'متفقة في الطور والتردد', 'is_correct' => true],
                    ['text' => 'تتحرك بسرعات مختلفة', 'is_correct' => false],
                    ['text' => 'تخضع لقانون التربيع العكسي', 'is_correct' => false],
                ]
            ],
            [
                'type' => 'mcq',
                'question_text' => 'في البوابة المنطقية AND، يكون الخرج High (1) فقط عندما:',
                'default_mark' => 1,
                'explanation' => 'بوابة AND تتطلب أن تكون جميع المدخلات 1 ليكون الخرج 1.',
                'options' => [
                    ['text' => 'يكون أحد المدخلات 1', 'is_correct' => false],
                    ['text' => 'تكون جميع المدخلات 0', 'is_correct' => false],
                    ['text' => 'تكون جميع المدخلات 1', 'is_correct' => true],
                    ['text' => 'يكون أحد المدخلات 0', 'is_correct' => false],
                ]
            ],
            
            // --- ESSAY / SHORT ANSWER ---
            [
                'type' => 'essay',
                'question_text' => 'اشرح الفكرة العلمية التي بني عليها عمل الميكروسكوب الإلكتروني، موضحاً سبب قدرته على التكبير العالي مقارنة بالميكروسكوب الضوئي.',
                'default_mark' => 5,
                'explanation' => 'يعتمد على الطبيعة الموجية للإلكترون (معادلة دي براولي). يمكن تعجيل الإلكترونات لسرعات عالية جداً فتقل الطول الموجي المصاحب لها ليصبح أقل من أبعاد الفيروسات، مما يسمح برؤيتها.',
                'options' => [
                    'model_answer' => 'يعتمد على الطبيعة الموجية للإلكترون طبقاً لمعادلة دي براولي (λ = h/mv). عند استخدام فرق جهد عالٍ جداً، تزداد طاقة حركة الإلكترونات وسرعتها، فيقل الطول الموجي المصاحب لها ليصبح أقصر بكثير من الطول الموجي للضوء المرئي، مما يسمح برصد تفاصيل دقيقة جداً وأجسام متناهية الصغر.',
                    'allow_upload' => false
                ]
            ],
        ];

        foreach ($questions as $q) {
            Question::create([
                'course_id' => $course->id,
                'type' => $q['type'],
                'question_text' => $q['question_text'],
                'default_mark' => $q['default_mark'],
                'explanation' => $q['explanation'],
                'options' => $q['options'], // Laravel casts this to JSON automatically based on model
            ]);
        }
    }
}