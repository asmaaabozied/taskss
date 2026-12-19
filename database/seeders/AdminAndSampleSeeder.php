<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Response;
use App\Models\Survey;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminAndSampleSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@iman.jo'],
            [
                'name' => 'مدير منصة إيمان - كشك وطن',
                'password' => Hash::make('Admin@123456'),
            ]
        );

        $survey = Survey::with('questions.options')->where('slug', 'university-students-needs')->first();
        if (! $survey) {
            return;
        }

        // Only seed realistic sample students if there are no responses with student_name yet
        if ($survey->responses()->whereNotNull('student_name')->count() > 0) {
            return;
        }

        // Clear legacy pre-expansion sample responses if they only have empty student_name
        $survey->responses()->whereNull('student_name')->delete();

        $questions = $survey->questions->keyBy('order');

        $samples = [
            [
                'student_name' => 'أحمد محمود عبدالله الزعبي',
                'university_id' => '0214582',
                'university_name' => 'الجامعة الأردنية',
                'faculty_major' => 'تكنولوجيا المعلومات - علم الحاسوب',
                'academic_year' => 'سنة ثالثة',
                'phone' => '0791234501',
                'email' => 'ahmad.zoubi@ju.edu.jo',
                'hours_ago' => 2,
                'answers' => [
                    1 => [2, 6],
                    2 => [1, 5],
                    3 => 3,
                    4 => [2, 3],
                    5 => [3, 4, 10],
                    6 => 1,
                    7 => 1,
                    8 => 1,
                    9 => 1,
                    10 => 2,
                    11 => 2,
                    12 => [1, 2, 3],
                    13 => 1,
                    14 => [1, 2],
                    15 => [1, 2],
                    16 => 'أتمنى توفير معسكرات عملية في الذكاء الاصطناعي وربط مباشر مع شركات البرمجة في عمّان.',
                ],
            ],
            [
                'student_name' => 'سارة خالد يوسف الطراونة',
                'university_id' => '202210489',
                'university_name' => 'جامعة العلوم والتكنولوجيا الأردنية',
                'faculty_major' => 'الهندسة - الهندسة الصناعية',
                'academic_year' => 'سنة رابعة',
                'phone' => '0785543202',
                'email' => 'sara.tarawneh@just.edu.jo',
                'hours_ago' => 6,
                'answers' => [
                    1 => [3, 5, 6],
                    2 => [2, 3],
                    3 => 3,
                    4 => [2, 4],
                    5 => [2, 5, 6, 10],
                    6 => 1,
                    7 => 1,
                    8 => 1,
                    9 => 1,
                    10 => 1,
                    11 => 1,
                    12 => [2, 3, 4],
                    13 => 1,
                    14 => [2, 4],
                    15 => [1, 4],
                    16 => 'نحتاج ورش تطبيقية في إدارة المشاريع وإعداد السيرة الذاتية الاحترافية.',
                ],
            ],
            [
                'student_name' => 'عمر رامي حسين الحديدي',
                'university_id' => '202309112',
                'university_name' => 'الجامعة الهاشمية',
                'faculty_major' => 'الاقتصاد والعلوم الإدارية - التسويق',
                'academic_year' => 'سنة ثانية',
                'phone' => '0776612303',
                'email' => 'omar.hadidi@hu.edu.jo',
                'hours_ago' => 11,
                'answers' => [
                    1 => [1, 3],
                    2 => [2, 5],
                    3 => 2,
                    4 => [2, 3],
                    5 => [1, 7, 9],
                    6 => 2,
                    7 => 1,
                    8 => 1,
                    9 => 1,
                    10 => 3,
                    11 => 2,
                    12 => [1, 4, 5],
                    13 => 1,
                    14 => [1, 3],
                    15 => [3, 4],
                    16 => 'التسويق الرقمي وصناعة المحتوى والعمل الحر مجالات نحتاج التدريب العملي فيها.',
                ],
            ],
            [
                'student_name' => 'لينا سامي إبراهيم المومني',
                'university_id' => '202107834',
                'university_name' => 'جامعة اليرموك',
                'faculty_major' => 'الأعمال - المحاسبة',
                'academic_year' => 'سنة رابعة',
                'phone' => '0798834104',
                'email' => 'lina.momani@yu.edu.jo',
                'hours_ago' => 19,
                'answers' => [
                    1 => [4, 5, 6],
                    2 => [1, 4],
                    3 => 1,
                    4 => [1, 3],
                    5 => [5, 8, 10],
                    6 => 1,
                    7 => 1,
                    8 => 2,
                    9 => 1,
                    10 => 2,
                    11 => 3,
                    12 => [1, 2, 3],
                    13 => 2,
                    14 => [1, 5],
                    15 => [1, 5],
                    16 => 'توسيع فرص التدريب العملي للطلبة في إربد والمحافظات.',
                ],
            ],
            [
                'student_name' => 'زيد طارق علي القضاة',
                'university_id' => '202203419',
                'university_name' => 'جامعة البلقاء التطبيقية',
                'faculty_major' => 'تكنولوجيا المعلومات - الأمن السيبراني',
                'academic_year' => 'سنة ثالثة',
                'phone' => '0781199205',
                'email' => 'zaid.qudah@bau.edu.jo',
                'hours_ago' => 28,
                'answers' => [
                    1 => [2],
                    2 => [1, 4],
                    3 => 3,
                    4 => [2, 4],
                    5 => [3, 4, 5],
                    6 => 2,
                    7 => 1,
                    8 => 1,
                    9 => 1,
                    10 => 2,
                    11 => 1,
                    12 => [1, 2],
                    13 => 1,
                    14 => [1, 2, 3],
                    15 => [1, 2],
                    16 => 'توفير مختبرات تطبيقية وشهادات معتمدة بعد إتمام الدورات.',
                ],
            ],
            [
                'student_name' => 'نور الهدى محمد النسور',
                'university_id' => '202401298',
                'university_name' => 'الجامعة الأردنية',
                'faculty_major' => 'اللغات الأجنبية - اللغة الإنجليزية',
                'academic_year' => 'سنة أولى',
                'phone' => '0794401906',
                'email' => 'noor.nsour@ju.edu.jo',
                'hours_ago' => 42,
                'answers' => [
                    1 => [1, 5],
                    2 => [2, 3],
                    3 => 1,
                    4 => [3, 4],
                    5 => [1, 5, 6, 9],
                    6 => 3,
                    7 => 2,
                    8 => 1,
                    9 => 1,
                    10 => 3,
                    11 => 3,
                    12 => [1, 5],
                    13 => 1,
                    14 => [3, 4],
                    15 => [4, 5],
                    16 => 'إرشاد مهني للطلبة الجدد ودورات تصميم جرافيكي.',
                ],
            ],
            [
                'student_name' => 'يزن عماد صالح المجالي',
                'university_id' => '202105520',
                'university_name' => 'جامعة مؤتة',
                'faculty_major' => 'إدارة الأعمال - إدارة الأعمال',
                'academic_year' => 'سنة رابعة',
                'phone' => '0779923407',
                'email' => 'yazan.majali@mutah.edu.jo',
                'hours_ago' => 60,
                'answers' => [
                    1 => [3, 4, 6],
                    2 => [3, 5],
                    3 => 2,
                    4 => [2, 3],
                    5 => [2, 7, 8, 10],
                    6 => 1,
                    7 => 1,
                    8 => 1,
                    9 => 1,
                    10 => 1,
                    11 => 2,
                    12 => [2, 3, 4],
                    13 => 1,
                    14 => [2, 5],
                    15 => [1, 3, 4],
                    16 => 'التركيز على ربط طلبة جامعات الجنوب بفرص التدريب والتشغيل عن بُعد والوجاهي.',
                ],
            ],
            [
                'student_name' => 'رغد فادي جمال العتيبي',
                'university_id' => '202304411',
                'university_name' => 'جامعة الأميرة سمية للتكنولوجيا',
                'faculty_major' => 'تكنولوجيا المعلومات - هندسة البرمجيات',
                'academic_year' => 'سنة ثانية',
                'phone' => '0796654808',
                'email' => 'raghad.otaibi@psut.edu.jo',
                'hours_ago' => 84,
                'answers' => [
                    1 => [2, 3],
                    2 => [1, 2],
                    3 => 3,
                    4 => [3, 4],
                    5 => [3, 4, 7],
                    6 => 2,
                    7 => 1,
                    8 => 1,
                    9 => 1,
                    10 => 2,
                    11 => 1,
                    12 => [1, 2, 4],
                    13 => 1,
                    14 => [3],
                    15 => [2, 3],
                    16 => 'مبادرة رائعة، نتطلع للهاكاثونات وفعاليات ريادة الأعمال.',
                ],
            ],
        ];

        foreach ($samples as $idx => $sample) {
            $submittedAt = Carbon::now()->subHours($sample['hours_ago']);
            $response = Response::create([
                'survey_id' => $survey->id,
                'student_name' => $sample['student_name'],
                'university_id' => $sample['university_id'],
                'university_name' => $sample['university_name'],
                'faculty_major' => $sample['faculty_major'],
                'academic_year' => $sample['academic_year'],
                'phone' => $sample['phone'],
                'email' => $sample['email'],
                'consent_accepted' => true,
                'confirmation_code' => sprintf('KW-%s-%04d', date('Y'), $idx + 1001),
                'submitted_at' => $submittedAt,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeded Sample',
                'created_at' => $submittedAt,
                'updated_at' => $submittedAt,
            ]);

            foreach ($questions as $order => $question) {
                $val = $sample['answers'][$order] ?? null;
                if ($question->type === 'multiple_choice' && is_array($val)) {
                    foreach ($val as $optOrder) {
                        $option = $question->options->firstWhere('order', $optOrder);
                        if ($option) {
                            Answer::create([
                                'response_id' => $response->id,
                                'question_id' => $question->id,
                                'option_id' => $option->id,
                                'text_answer' => null,
                                'other_text' => null,
                            ]);
                        }
                    }
                } elseif ($question->type === 'single_choice') {
                    $option = $question->options->firstWhere('order', (int) $val) ?? $question->options->first();
                    Answer::create([
                        'response_id' => $response->id,
                        'question_id' => $question->id,
                        'option_id' => $option?->id,
                        'text_answer' => null,
                        'other_text' => null,
                    ]);
                } else {
                    Answer::create([
                        'response_id' => $response->id,
                        'question_id' => $question->id,
                        'option_id' => null,
                        'text_answer' => is_string($val) ? $val : null,
                        'other_text' => null,
                    ]);
                }
            }
        }
    }
}
