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
        $description = "انطلاقاً من إيماننا بقدرات الشباب الأردني وأهمية تطوير مهاراتهم، جاءت مبادرة كشك وطن لتكون حلقة وصل بين طلبة الجامعات ومؤسسات التدريب والتأهيل والتشغيل، من خلال توفير فرص تدريبية وتطويرية تلبي احتياجاتهم وتساعدهم على اكتساب المهارات المطلوبة في سوق العمل.\n\nومن خلال هذا الاستبيان، نسعى إلى التعرف على احتياجاتكم التدريبية، والدورات التي ترغبون بالالتحاق بها، والمهارات التي تطمحون إلى تطويرها، لنتمكن من تصميم برامج تلبي تطلعاتكم وتسهم في بناء مستقبلكم المهني.";

        $survey = Survey::updateOrCreate(
            ['slug' => 'university-students-needs'],
            [
                'title' => 'مبادرة كشك وطن 🇯🇴',
                'subtitle' => 'رأيك يصنع الفرق، ومشاركتك خطوة نحو مستقبل أفضل.',
                'description' => $description,
                'is_active' => true,
            ]
        );

        $questionsData = [
            // Section 2: الاحتياجات التدريبية
            [
                'order' => 1,
                'section' => 'الاحتياجات التدريبية',
                'text' => 'ما الدورات التدريبية التي ترغب بالالتحاق بها؟',
                'type' => 'multiple_choice',
                'is_required' => true,
                'allow_other' => true,
                'options' => [
                    'التسويق الإلكتروني وصناعة المحتوى',
                    'البرمجة وتكنولوجيا المعلومات والذكاء الاصطناعي',
                    'إدارة المشاريع وريادة الأعمال',
                    'المحاسبة والإدارة المالية',
                    'اللغة الإنجليزية والمحادثة',
                    'تأهيل لسوق العمل والمقابلات الوظيفية',
                    'أخرى، يرجى التوضيح',
                ],
            ],
            [
                'order' => 2,
                'section' => 'الاحتياجات التدريبية',
                'text' => 'ما المهارات التي ترغب بتطويرها؟',
                'type' => 'multiple_choice',
                'is_required' => true,
                'allow_other' => true,
                'options' => [
                    'المهارات التقنية والرقمية',
                    'مهارات التواصل والإقناع والعمل الجماعي',
                    'القيادة وإدارة الوقت',
                    'حل المشكلات والتفكير النقدي',
                    'العمل الحر والتسويق الشخصي',
                    'أخرى، يرجى التوضيح',
                ],
            ],
            [
                'order' => 3,
                'section' => 'الاحتياجات التدريبية',
                'text' => 'هل تفضل التدريب الوجاهي أم الإلكتروني أم كلاهما؟',
                'type' => 'single_choice',
                'is_required' => true,
                'allow_other' => false,
                'options' => [
                    'تدريب وجاهي',
                    'تدريب إلكتروني (أونلاين)',
                    'كلاهما (مدمج)',
                ],
            ],
            [
                'order' => 4,
                'section' => 'الاحتياجات التدريبية',
                'text' => 'ما الأوقات المناسبة لك للتدريب؟',
                'type' => 'multiple_choice',
                'is_required' => true,
                'allow_other' => false,
                'options' => [
                    'الفترة الصباحية',
                    'الفترة المسائية',
                    'أيام عطلة نهاية الأسبوع (الجمعة والسبت)',
                    'أوقات مرنة حسب جدول المحاضرات',
                ],
            ],

            // Section 3: المهارات المطلوبة لسوق العمل
            [
                'order' => 5,
                'section' => 'المهارات المطلوبة لسوق العمل',
                'text' => 'ما أبرز المهارات المطلوبة لسوق العمل التي تهمك؟',
                'type' => 'multiple_choice',
                'is_required' => true,
                'allow_other' => true,
                'options' => [
                    'التسويق الإلكتروني',
                    'إدارة المشاريع',
                    'الذكاء الاصطناعي',
                    'البرمجة وتكنولوجيا المعلومات',
                    'اللغة الإنجليزية',
                    'مهارات الاتصال والتواصل',
                    'ريادة الأعمال',
                    'المحاسبة والإدارة',
                    'التصميم الجرافيكي وصناعة المحتوى',
                    'مهارات المقابلات الشخصية وكتابة السيرة الذاتية',
                    'أخرى، يرجى التوضيح',
                ],
            ],

            // Section 4: التشغيل وفرص العمل
            [
                'order' => 6,
                'section' => 'التشغيل وفرص العمل',
                'text' => 'هل تبحث حالياً عن فرصة عمل؟',
                'type' => 'single_choice',
                'is_required' => true,
                'allow_other' => false,
                'options' => [
                    'نعم، أبحث حالياً',
                    'قريباً بعد إنهاء الفصل الحالي',
                    'لا حالياً',
                ],
            ],
            [
                'order' => 7,
                'section' => 'التشغيل وفرص العمل',
                'text' => 'هل ترغب بالحصول على تدريب عملي؟',
                'type' => 'single_choice',
                'is_required' => true,
                'allow_other' => false,
                'options' => [
                    'نعم، أرغب بشدة',
                    'ربما حسب طبيعة التدريب',
                    'لا حالياً',
                ],
            ],
            [
                'order' => 8,
                'section' => 'التشغيل وفرص العمل',
                'text' => 'هل ترغب بفرص عمل جزئية أثناء الدراسة؟',
                'type' => 'single_choice',
                'is_required' => true,
                'allow_other' => false,
                'options' => [
                    'نعم',
                    'لا',
                ],
            ],
            [
                'order' => 9,
                'section' => 'التشغيل وفرص العمل',
                'text' => 'هل ترغب بالحصول على فرص عمل بعد التخرج؟',
                'type' => 'single_choice',
                'is_required' => true,
                'allow_other' => false,
                'options' => [
                    'نعم',
                    'لا',
                ],
            ],
            [
                'order' => 10,
                'section' => 'التشغيل وفرص العمل',
                'text' => 'هل لديك سيرة ذاتية جاهزة؟',
                'type' => 'single_choice',
                'is_required' => true,
                'allow_other' => false,
                'options' => [
                    'نعم، جاهزة ومحدثة',
                    'لدي سيرة ذاتية ولكنها تحتاج تطوير',
                    'لا، أحتاج المساعدة في إعدادها',
                ],
            ],

            // Section 5: الأفكار والمبادرات
            [
                'order' => 11,
                'section' => 'الأفكار والمبادرات',
                'text' => 'هل لديك فكرة مشروع أو مبادرة ترغب بتنفيذها؟',
                'type' => 'single_choice',
                'is_required' => true,
                'allow_other' => true,
                'options' => [
                    'نعم، لدي فكرة جاهزة للتنفيذ',
                    'لدي فكرة أولية وتحتاج توجيه ودعم',
                    'لا حالياً',
                    'أخرى، يرجى التوضيح',
                ],
            ],
            [
                'order' => 12,
                'section' => 'الأفكار والمبادرات',
                'text' => 'ما الخدمات التي تتمنى أن يوفرها كشك وطن للطلبة؟',
                'type' => 'multiple_choice',
                'is_required' => true,
                'allow_other' => true,
                'options' => [
                    'دورات تدريبية مجانية أو بأسعار رمزية',
                    'ربط مباشر مع شركات وفرص تشغيل وتدريب عملي',
                    'ورش كتابة السيرة الذاتية والمقابلات الوظيفية',
                    'حاضنة أفكار ودعم للمشاريع الريادية',
                    'إرشاد مهني وتوجيه لاختيار المسار الوظيفي',
                    'أخرى، يرجى التوضيح',
                ],
            ],
            [
                'order' => 13,
                'section' => 'الأفكار والمبادرات',
                'text' => 'هل ترغب بالمشاركة في الأنشطة والفعاليات التي تنظمها المبادرة؟',
                'type' => 'single_choice',
                'is_required' => true,
                'allow_other' => false,
                'options' => [
                    'نعم، بكل تأكيد',
                    'نعم، حسب توفر الوقت',
                    'لا حالياً',
                ],
            ],

            // Section 6: قياس احتياجات الطلبة
            [
                'order' => 14,
                'section' => 'قياس احتياجات الطلبة',
                'text' => 'ما أبرز الصعوبات التي تواجهك في تطوير مهاراتك؟',
                'type' => 'multiple_choice',
                'is_required' => true,
                'allow_other' => true,
                'options' => [
                    'التكلفة المالية المرتفعة للدورات',
                    'قلة الفرص التدريبية العملية الموثوقة',
                    'ضيق الوقت وتعارض المواعيد مع الجامعة',
                    'عدم وضوح المسار المهني المطلوب لسوق العمل',
                    'البعد الجغرافي عن مراكز التدريب',
                    'أخرى، يرجى التوضيح',
                ],
            ],
            [
                'order' => 15,
                'section' => 'قياس احتياجات الطلبة',
                'text' => 'ما المجالات التي ترى أنها غير متوفرة بشكل كافٍ في جامعتك؟',
                'type' => 'multiple_choice',
                'is_required' => true,
                'allow_other' => true,
                'options' => [
                    'التدريب العملي التطبيقي قبل التخرج',
                    'مهارات الذكاء الاصطناعي والتحول الرقمي',
                    'ريادة الأعمال وتأسيس المشاريع',
                    'التوجيه المهني وربط الطلبة بسوق العمل',
                    'اللغات ومهارات التواصل المهني',
                    'أخرى، يرجى التوضيح',
                ],
            ],
            [
                'order' => 16,
                'section' => 'قياس احتياجات الطلبة',
                'text' => 'ما الخدمات التي تتوقع أن يقدمها لك كشك وطن؟ (أو أي ملاحظات واقتراحات إضافية)',
                'type' => 'text',
                'is_required' => false,
                'allow_other' => false,
                'options' => [],
            ],
        ];

        $keptQuestionIds = [];

        foreach ($questionsData as $qData) {
            $question = Question::updateOrCreate(
                [
                    'survey_id' => $survey->id,
                    'order' => $qData['order'],
                ],
                [
                    'section' => $qData['section'],
                    'text' => $qData['text'],
                    'type' => $qData['type'],
                    'is_required' => $qData['is_required'],
                    'allow_other' => $qData['allow_other'],
                ]
            );

            $keptQuestionIds[] = $question->id;
            $keptOptionIds = [];

            foreach ($qData['options'] as $idx => $label) {
                $opt = Option::updateOrCreate(
                    [
                        'question_id' => $question->id,
                        'order' => $idx + 1,
                    ],
                    [
                        'label' => $label,
                    ]
                );
                $keptOptionIds[] = $opt->id;
            }

            Option::where('question_id', $question->id)
                ->whereNotIn('id', $keptOptionIds)
                ->delete();
        }

        Question::where('survey_id', $survey->id)
            ->whereNotIn('id', $keptQuestionIds)
            ->delete();
    }
}
