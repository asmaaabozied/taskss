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
            'slug' => $survey->slug,
            'questions' => $survey->questions->map(fn ($q) => [
                'id' => $q->id,
                'order' => $q->order,
                'text' => $q->text,
                'type' => $q->type,
                'is_required' => $q->is_required,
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
            'answers' => ['required', 'array', 'min:1'],
            'answers.*.question_id' => ['required', 'integer', 'distinct'],
            'answers.*.option_id' => ['nullable', 'integer'],
            'answers.*.text_answer' => ['nullable', 'string', 'max:2000'],
        ], [
            'survey_id.required' => 'معرف الاستبيان مطلوب.',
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

            if ($question->type === 'single_choice') {
                $optionId = $submitted['option_id'] ?? null;

                if ($question->is_required && ! $optionId) {
                    $errors["question_{$question->id}"] = ["يرجى اختيار إجابة للسؤال رقم {$question->order}."];
                    continue;
                }

                if ($optionId !== null) {
                    $validOption = Option::where('id', $optionId)
                        ->where('question_id', $question->id)
                        ->exists();

                    if (! $validOption) {
                        $errors["question_{$question->id}"] = ["الخيار المحدد للسؤال رقم {$question->order} غير صالح."];
                        continue;
                    }
                }

                $rowsToInsert[] = [
                    'question_id' => $question->id,
                    'option_id' => $optionId,
                    'text_answer' => null,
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
                ];
            }
        }

        if (! empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        $surveyResponse = DB::transaction(function () use ($survey, $request, $rowsToInsert) {
            $response = SurveyResponse::create([
                'survey_id' => $survey->id,
                'submitted_at' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
            ]);

            foreach ($rowsToInsert as $row) {
                Answer::create([
                    'response_id' => $response->id,
                    'question_id' => $row['question_id'],
                    'option_id' => $row['option_id'],
                    'text_answer' => $row['text_answer'],
                ]);
            }

            return $response;
        });

        return response()->json([
            'message' => 'تم حفظ إجاباتك بنجاح.',
            'response_id' => $surveyResponse->id,
            'submitted_at' => $surveyResponse->submitted_at->toIso8601String(),
        ], 201);
    }
}
