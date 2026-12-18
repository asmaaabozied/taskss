<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Question;
use App\Models\Survey;
use Illuminate\Database\Seeder;

class SurveySeeder extends Seeder
{
    public function run(): void
    {
        $survey = Survey::updateOrCreate(
            ['slug' => 'university-students-needs'],
            [
                'title' => 'استبيان احتياجات الطلبة الجامعيين',
                'subtitle' => 'معاً نبني مستقبلاً أفضل',
                'is_active' => true,
            ]
        );

        $questionsData = [
            [
                'order' => 1,
                'text' => 'ما هو تخصصك الجامعي؟',
                'type' => 'single_choice',
                'is_required' => true,
                'options' => [
                    'العلوم الإنسانية',
                    'العلوم الإدارية والمالية',
                    'الهندسة والتكنولوجيا',
                    'العلوم الطبية والصحية',
                    'تخصص آخر',
                ],
            ],
            [
                'order' => 2,
                'text' => 'ما هو مستواك الدراسي؟',
                'type' => 'single_choice',
                'is_required' => true,
                'options' => [
                    'سنة أولى',
                    'سنة ثانية',
                    'سنة ثالثة',
                    'سنة رابعة',
                    'أخرى',
                ],
            ],
            [
                'order' => 3,
                'text' => 'ما هي الدورات التدريبية التي تفضلها؟',
                'type' => 'single_choice',
                'is_required' => true,
                'options' => [
                    'مهارات تقنية رقمية',
                    'إدارة المشاريع',
                    'التسويق الإلكتروني',
                    'اللغات',
                    'أخرى',
                ],
            ],
            [
                'order' => 4,
                'text' => 'ما هي طريقة التعلم المناسبة لك؟',
                'type' => 'single_choice',
                'is_required' => true,
                'options' => [
                    'حضوري في الجامعة',
                    'أونلاين عبر الإنترنت',
                    'مزيج من الاثنين',
                ],
            ],
            [
                'order' => 5,
                'text' => 'ما هي أبرز التحديات التي تواجهك في الحصول على التدريب؟',
                'type' => 'single_choice',
                'is_required' => true,
                'options' => [
                    'قلة الفرص',
                    'البعد عن المؤسسات',
                    'الوقت والالتزام',
                    'التكلفة المالية',
                    'أخرى',
                ],
            ],
            [
                'order' => 6,
                'text' => 'ما هي مجالات العمل التي تهتم بها بعد التخرج؟',
                'type' => 'single_choice',
                'is_required' => true,
                'options' => [
                    'القطاع الحكومي',
                    'القطاع الخاص',
                    'العمل الحر',
                    'أخرى',
                ],
            ],
            [
                'order' => 7,
                'text' => 'كيف تقيم أهمية منصة إيمان لك؟',
                'type' => 'single_choice',
                'is_required' => true,
                'options' => [
                    'مهمة جداً',
                    'مهمة',
                    'متوسطة',
                    'قليلة',
                ],
            ],
            [
                'order' => 8,
                'text' => 'أي ملاحظات أو اقتراحات تود مشاركتها؟',
                'type' => 'text',
                'is_required' => false,
                'options' => [],
            ],
        ];

        foreach ($questionsData as $qData) {
            $question = Question::updateOrCreate(
                [
                    'survey_id' => $survey->id,
                    'order' => $qData['order'],
                ],
                [
                    'text' => $qData['text'],
                    'type' => $qData['type'],
                    'is_required' => $qData['is_required'],
                ]
            );

            foreach ($qData['options'] as $idx => $label) {
                Option::updateOrCreate(
                    [
                        'question_id' => $question->id,
                        'order' => $idx + 1,
                    ],
                    [
                        'label' => $label,
                    ]
                );
            }
        }
    }
}
