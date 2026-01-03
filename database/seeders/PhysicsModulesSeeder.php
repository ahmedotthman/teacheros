<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\Chapter;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PhysicsModulesSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Get or Create the Teacher
        $teacher = User::firstOrCreate(
            ['email' => 'teacher@physics.com'],
            [
                'name' => 'Mr. Physics Teacher',
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
                'role' => 'teacher',
                'is_active' => true,
            ]
        );

        // 2. Define the Curriculum Structure
        // Key = Course Title (DB: courses.title)
        // Value = List of Lessons (DB: chapters.title)
        $curriculum = [
            'التيار الكهربي وقانون أوم وقانونا كيرشوف' => [
                'التيار الكهربي، شدة التيار، فرق الجهد، قانون أوم',
                'المقاومة الكهربية وتوصيل المقاومات (توالي وتوازي)',
                'قانون أوم للدائرة المغلقة',
                'قانونا كيرشوف (الأول والثاني)',
            ],
            'التأثير المغناطيسي للتيار الكهربي' => [
                'الفيض المغناطيسي ومجال سلك مستقيم',
                'المجال المغناطيسي لملف دائري وملف لولبي',
                'القوة المغناطيسية والقوة المتبادلة بين سلكين',
                'عزم الازدواج وعزم ثنائي القطب المغناطيسي',
                'أجهزة القياس الكهربي (الجلفانومتر، الأميتر، الفولتميتر، الأوميتر)',
            ],
            'الحث الكهرومغناطيسي' => [
                'قانون فاراداي وقانون لنز',
                'الحث المتبادل والحث الذاتي',
                'المولد الكهربي (الدينامو)',
                'المحول الكهربي والمحرك الكهربي (الموتور)',
            ],
            'دوائر التيار المتردد' => [
                'الأميتر الحراري ودوائر (R, L, C)',
                'دوائر التيار المتردد المتصلة على التوالي (RL, RC, RLC)',
                'الدائرة المهتزة ودائرة الرنين',
            ],
            'ازدواجية الموجة والجسيم' => [
                'إشعاع الجسم الأسود والتأثير الكهروضوئي',
                'ظاهرة كومتون وطبيعة الموجة للجسيم (دي برولي والمجهر الإلكتروني)',
            ],
            'الأطياف الذرية' => [
                'نموذج بور وطيف ذرة الهيدروجين',
                'الأشعة السينية (توليدها وخواصها)',
            ],
            'الليز' => [
                'الأساس العلمي لليزر (الانبعاث التلقائي والمستحث)',
                'أنواع الليزر (الياقوت والهيليوم-نيون) وتطبيقاته',
            ],
            'الإلكترونيات الحديثة' => [
                'أشباه الموصلات والوصلة الثنائية (الدايود)',
                'الترانزستور وتطبيقاته',
                'الإلكترونيات الرقمية والبوابات المنطقية',
            ],
        ];

        // 3. Loop and seed
        foreach ($curriculum as $courseTitle => $lessons) {
            
            // Create the Course
            $course = Course::create([
                'teacher_id' => $teacher->id,
                'title' => $courseTitle,
                'slug' => Str::slug($courseTitle) . '-' . Str::random(4), // Ensure unique slug
                'description' => "شرح كامل لـ $courseTitle للصف الثالث الثانوي",
                'level' => '3rd Secondary',
                'price' => 100.00, // Default price per module
                'status' => 'published',
                'thumbnail' => null,
            ]);

            // Create Chapters (Lessons) for this Course
            foreach ($lessons as $index => $lessonTitle) {
                Chapter::create([
                    'course_id' => $course->id,
                    'title' => $lessonTitle,
                    'order' => $index + 1,
                ]);
            }
        }
    }
}