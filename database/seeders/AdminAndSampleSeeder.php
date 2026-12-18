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
                'name' => 'مدير منصة إيمان',
                'password' => Hash::make('Admin@123456'),
            ]
        );

        $survey = Survey::with('questions.options')->where('slug', 'university-students-needs')->first();
        if (! $survey || $survey->responses()->count() > 0) {
            return;
        }

        $questions = $survey->questions->keyBy('order');

        $samples = [
            [1 => 3, 2 => 3, 3 => 1, 4 => 3, 5 => 4, 6 => 2, 7 => 1, 8 => 'أتمنى توفير دورات مجانية في البرمجة والذكاء الاصطناعي لطلبة الجامعات الأردنية.', 'hours_ago' => 2],
            [1 => 2, 2 => 4, 3 => 2, 4 => 2, 5 => 1, 6 => 2, 7 => 1, 8 => 'منصة رائعة، نحتاج لورش عمل عن إعداد السيرة الذاتية ومقابلات العمل.', 'hours_ago' => 5],
            [1 => 3, 2 => 2, 3 => 1, 4 => 3, 5 => 3, 6 => 3, 7 => 1, 8 => 'مبادرة مميزة جداً، شكراً لفريق كشك وطن ومنصة إيمان.', 'hours_ago' => 8],
            [1 => 4, 2 => 4, 3 => 4, 4 => 1, 5 => 2, 6 => 1, 7 => 2, 8 => 'توفير تدريب عملي في المستشفيات والمراكز الصحية سيكون مفيداً للغاية.', 'hours_ago' => 14],
            [1 => 1, 2 => 1, 3 => 4, 4 => 3, 5 => 4, 6 => 1, 7 => 1, 8 => 'نرغب في دورات محادثة لغة إنجليزية بأسعار رمزية.', 'hours_ago' => 20],
            [1 => 2, 2 => 3, 3 => 3, 4 => 2, 5 => 1, 6 => 3, 7 => 2, 8 => 'التسويق الرقمي والعمل الحر مهمان جداً لجيلنا.', 'hours_ago' => 29],
            [1 => 3, 2 => 4, 3 => 1, 4 => 2, 5 => 4, 6 => 2, 7 => 1, 8 => 'يرجى إصدار شهادات معتمدة بعد إتمام الدورات التدريبية.', 'hours_ago' => 36],
            [1 => 1, 2 => 2, 3 => 3, 4 => 3, 5 => 3, 6 => 2, 7 => 2, 8 => null, 'hours_ago' => 45],
            [1 => 4, 2 => 3, 3 => 2, 4 => 1, 5 => 2, 6 => 2, 7 => 1, 8 => 'توسيع الشراكات مع الجامعات في المحافظات خارج عمّان.', 'hours_ago' => 58],
            [1 => 5, 2 => 5, 3 => 1, 4 => 2, 5 => 1, 6 => 3, 7 => 3, 8 => 'فكرة جميلة وأتمنى استمرارها وتطويرها.', 'hours_ago' => 72],
            [1 => 2, 2 => 1, 3 => 2, 4 => 3, 5 => 4, 6 => 2, 7 => 1, 8 => 'نحتاج توجيه مهني مبكر منذ السنة الأولى.', 'hours_ago' => 86],
            [1 => 3, 2 => 3, 3 => 1, 4 => 3, 5 => 1, 6 => 2, 7 => 1, 8 => 'شكراً على اهتمامكم باحتياجات الطلبة.', 'hours_ago' => 110],
        ];

        foreach ($samples as $sample) {
            $submittedAt = Carbon::now()->subHours($sample['hours_ago']);
            $response = Response::create([
                'survey_id' => $survey->id,
                'submitted_at' => $submittedAt,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeded Sample',
                'created_at' => $submittedAt,
                'updated_at' => $submittedAt,
            ]);

            foreach ($questions as $order => $question) {
                if ($question->type === 'single_choice') {
                    $optionOrder = $sample[$order] ?? 1;
                    $option = $question->options->firstWhere('order', $optionOrder) ?? $question->options->first();
                    Answer::create([
                        'response_id' => $response->id,
                        'question_id' => $question->id,
                        'option_id' => $option?->id,
                        'text_answer' => null,
                    ]);
                } else {
                    Answer::create([
                        'response_id' => $response->id,
                        'question_id' => $question->id,
                        'option_id' => null,
                        'text_answer' => $sample[$order] ?? null,
                    ]);
                }
            }
        }
    }
}
