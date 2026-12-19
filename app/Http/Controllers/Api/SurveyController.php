<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Option;
use App\Models\Response as SurveyResponse;
use App\Models\Survey;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SurveyController extends Controller
{
    public function active(): JsonResponse
    {
        $survey = Survey::with(['questions.options'])
            ->where('is_active', true)
            ->firstOrFail();

        return response()->json([
            'id' => $survey->id,
            'title' => $survey->title,
            'subtitle' => $survey->subtitle,
            'description' => $survey->description,
            'slug' => $survey->slug,
            'questions' => $survey->questions->map(fn ($q) => [
                'id' => $q->id,
                'section' => $q->section,
                'order' => $q->order,
                'text' => $q->text,
                'type' => $q->type,
                'is_required' => $q->is_required,
                'allow_other' => $q->allow_other,
                'options' => $q->options->map(fn ($o) => [
                    'id' => $o->id,
                    'order' => $o->order,
                    'label' => $o->label,
                ])->values(),
            ])->values(),
        ]);
    }

    public function storeResponse(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'survey_id' => ['required', 'integer', 'exists:surveys,id'],
            'student' => ['required', 'array'],
            'student.student_name' => ['required', 'string', 'min:3', 'max:180'],
            'student.university_id' => ['required', 'string', 'min:2', 'max:64'],
            'student.university_name' => ['required', 'string', 'min:2', 'max:180'],
            'student.faculty_major' => ['required', 'string', 'min:2', 'max:180'],
            'student.academic_year' => ['required', 'string', 'min:2', 'max:64'],
            'student.phone' => ['required', 'string', 'min:7', 'max:32'],
            'student.email' => ['required', 'email', 'max:180'],
            'consent_accepted' => ['required', 'accepted'],
            'answers' => ['required', 'array', 'min:1'],
            'answers.*.question_id' => ['required', 'integer', 'distinct'],
            'answers.*.option_id' => ['nullable', 'integer'],
            'answers.*.option_ids' => ['nullable', 'array'],
            'answers.*.option_ids.*' => ['integer'],
            'answers.*.text_answer' => ['nullable', 'string', 'max:2000'],
            'answers.*.other_text' => ['nullable', 'string', 'max:500'],
        ], [
            'survey_id.required' => 'معرف الاستبيان مطلوب.',
            'student.student_name.required' => 'يرجى إدخال اسم الطالب الرباعي.',
            'student.university_id.required' => 'يرجى إدخال الرقم الجامعي.',
            'student.university_name.required' => 'يرجى اختيار أو إدخال اسم الجامعة.',
            'student.faculty_major.required' => 'يرجى إدخال الكلية والتخصص.',
            'student.academic_year.required' => 'يرجى اختيار السنة الدراسية.',
            'student.phone.required' => 'يرجى إدخال رقم الهاتف.',
            'student.email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'student.email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'consent_accepted.accepted' => 'يرجى الموافقة على استخدام البيانات لأغراض مبادرة كشك وطن والتواصل معك.',
            'answers.required' => 'يرجى الإجابة على أسئلة الاستبيان قبل الإرسال.',
        ]);

        $survey = Survey::with(['questions.options'])
            ->where('id', $validated['survey_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $answersByQuestion = collect($validated['answers'])->keyBy('question_id');
        $errors = [];
        $rowsToInsert = [];

        foreach ($survey->questions as $question) {
            $submitted = $answersByQuestion->get($question->id);
            $validOptionIds = $question->options->pluck('id')->all();
            $otherOptionIds = $question->options
                ->filter(fn ($o) => str_contains($o->label, 'أخرى'))
                ->pluck('id')
                ->all();

            $otherText = isset($submitted['other_text']) ? trim((string) $submitted['other_text']) : null;
            if ($otherText === '') {
                $otherText = null;
            }

            if ($question->type === 'multiple_choice') {
                $selectedIds = collect($submitted['option_ids'] ?? [])
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->values()
                    ->all();

                if ($question->is_required && empty($selectedIds)) {
                    $errors["question_{$question->id}"] = ["يرجى اختيار إجابة واحدة على الأقل للسؤال رقم {$question->order}."];
                    continue;
                }

                $invalid = array_diff($selectedIds, $validOptionIds);
                if (! empty($invalid)) {
                    $errors["question_{$question->id}"] = ["أحد الخيارات المحددة للسؤال رقم {$question->order} غير صالح."];
                    continue;
                }

                foreach ($selectedIds as $optId) {
                    $isOtherOpt = in_array($optId, $otherOptionIds, true);
                    $rowsToInsert[] = [
                        'question_id' => $question->id,
                        'option_id' => $optId,
                        'text_answer' => null,
                        'other_text' => $isOtherOpt ? $otherText : null,
                    ];
                }
            } elseif ($question->type === 'single_choice') {
                $optionId = isset($submitted['option_id']) ? (int) $submitted['option_id'] : null;

                if ($question->is_required && ! $optionId) {
                    $errors["question_{$question->id}"] = ["يرجى اختيار إجابة للسؤال رقم {$question->order}."];
                    continue;
                }

                if ($optionId !== null && ! in_array($optionId, $validOptionIds, true)) {
                    $errors["question_{$question->id}"] = ["الخيار المحدد للسؤال رقم {$question->order} غير صالح."];
                    continue;
                }

                $isOtherOpt = $optionId !== null && in_array($optionId, $otherOptionIds, true);

                $rowsToInsert[] = [
                    'question_id' => $question->id,
                    'option_id' => $optionId,
                    'text_answer' => null,
                    'other_text' => $isOtherOpt ? $otherText : null,
                ];
            } else {
                $textAnswer = isset($submitted['text_answer']) ? trim((string) $submitted['text_answer']) : null;
                if ($textAnswer === '') {
                    $textAnswer = null;
                }

                if ($question->is_required && $textAnswer === null) {
                    $errors["question_{$question->id}"] = ["يرجى كتابة إجابة للسؤال رقم {$question->order}."];
                    continue;
                }

                $rowsToInsert[] = [
                    'question_id' => $question->id,
                    'option_id' => null,
                    'text_answer' => $textAnswer,
                    'other_text' => null,
                ];
            }
        }

        if (! empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        $student = $validated['student'];

        $surveyResponse = DB::transaction(function () use ($survey, $request, $student, $rowsToInsert) {
            $response = SurveyResponse::create([
                'survey_id' => $survey->id,
                'student_name' => trim($student['student_name']),
                'university_id' => trim($student['university_id']),
                'university_name' => trim($student['university_name']),
                'faculty_major' => trim($student['faculty_major']),
                'academic_year' => trim($student['academic_year']),
                'phone' => trim($student['phone']),
                'email' => trim($student['email']),
                'consent_accepted' => true,
                'submitted_at' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
            ]);

            $code = sprintf('KW-%s-%04d', now()->format('Y'), $response->id + 1000);
            $response->forceFill(['confirmation_code' => $code])->save();

            foreach ($rowsToInsert as $row) {
                Answer::create([
                    'response_id' => $response->id,
                    'question_id' => $row['question_id'],
                    'option_id' => $row['option_id'],
                    'text_answer' => $row['text_answer'],
                    'other_text' => $row['other_text'],
                ]);
            }

            return $response;
        });

        return response()->json([
            'message' => 'تم تسجيل مشاركتك بنجاح في مبادرة كشك وطن.',
            'response_id' => $surveyResponse->id,
            'confirmation_code' => $surveyResponse->confirmation_code,
            'student_name' => $surveyResponse->student_name,
            'email' => $surveyResponse->email,
            'submitted_at' => $surveyResponse->submitted_at->toIso8601String(),
        ], 201);
    }
}
