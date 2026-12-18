<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\Response as SurveyResponse;
use App\Models\Survey;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        $survey = Survey::with(['questions.options'])
            ->where('is_active', true)
            ->firstOrFail();

        $totalResponses = SurveyResponse::where('survey_id', $survey->id)->count();
        $todayResponses = SurveyResponse::where('survey_id', $survey->id)
            ->whereDate('submitted_at', today())
            ->count();
        $weekResponses = SurveyResponse::where('survey_id', $survey->id)
            ->where('submitted_at', '>=', now()->subDays(7))
            ->count();

        $optionCounts = Answer::selectRaw('option_id, COUNT(*) as total')
            ->whereNotNull('option_id')
            ->whereHas('response', fn ($q) => $q->where('survey_id', $survey->id))
            ->groupBy('option_id')
            ->pluck('total', 'option_id');

        $questionsBreakdown = $survey->questions->map(function ($question) use ($optionCounts, $totalResponses, $survey) {
            if ($question->type === 'single_choice') {
                $options = $question->options->map(function ($opt) use ($optionCounts, $totalResponses) {
                    $count = (int) ($optionCounts[$opt->id] ?? 0);
                    $percentage = $totalResponses > 0 ? round(($count / $totalResponses) * 100, 1) : 0;

                    return [
                        'id' => $opt->id,
                        'order' => $opt->order,
                        'label' => $opt->label,
                        'count' => $count,
                        'percentage' => $percentage,
                    ];
                })->values();

                return [
                    'id' => $question->id,
                    'order' => $question->order,
                    'text' => $question->text,
                    'type' => $question->type,
                    'options' => $options,
                ];
            }

            $textAnswers = Answer::with('response')
                ->where('question_id', $question->id)
                ->whereNotNull('text_answer')
                ->where('text_answer', '!=', '')
                ->whereHas('response', fn ($q) => $q->where('survey_id', $survey->id))
                ->latest('id')
                ->take(30)
                ->get()
                ->map(fn ($ans) => [
                    'id' => $ans->id,
                    'response_id' => $ans->response_id,
                    'text' => $ans->text_answer,
                    'submitted_at' => $ans->response?->submitted_at?->toIso8601String(),
                ])
                ->values();

            $answeredCount = Answer::where('question_id', $question->id)
                ->whereNotNull('text_answer')
                ->where('text_answer', '!=', '')
                ->whereHas('response', fn ($q) => $q->where('survey_id', $survey->id))
                ->count();

            return [
                'id' => $question->id,
                'order' => $question->order,
                'text' => $question->text,
                'type' => $question->type,
                'answered_count' => $answeredCount,
                'text_answers' => $textAnswers,
            ];
        })->values();

        return response()->json([
            'survey' => [
                'id' => $survey->id,
                'title' => $survey->title,
                'subtitle' => $survey->subtitle,
            ],
            'summary' => [
                'total_responses' => $totalResponses,
                'today_responses' => $todayResponses,
                'week_responses' => $weekResponses,
                'questions_count' => $survey->questions->count(),
            ],
            'questions' => $questionsBreakdown,
        ]);
    }

    public function responses(Request $request): JsonResponse
    {
        $survey = Survey::with('questions')->where('is_active', true)->firstOrFail();
        $search = trim((string) $request->query('search', ''));
        $perPage = min(max((int) $request->query('per_page', 15), 5), 100);

        $query = SurveyResponse::with(['answers.option'])
            ->where('survey_id', $survey->id)
            ->orderByDesc('submitted_at')
            ->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                if (is_numeric($search)) {
                    $q->orWhere('id', (int) $search);
                }
                $q->orWhereHas('answers', function ($aq) use ($search) {
                    $aq->where('text_answer', 'like', "%{$search}%")
                        ->orWhereHas('option', fn ($oq) => $oq->where('label', 'like', "%{$search}%"));
                });
            });
        }

        $paginated = $query->paginate($perPage);

        $questions = $survey->questions->map(fn ($q) => [
            'id' => $q->id,
            'order' => $q->order,
            'text' => $q->text,
            'type' => $q->type,
        ])->values();

        $rows = collect($paginated->items())->map(function (SurveyResponse $resp) use ($survey) {
            $answersMap = $resp->answers->keyBy('question_id');
            $formatted = [];

            foreach ($survey->questions as $q) {
                $ans = $answersMap->get($q->id);
                $formatted[(string) $q->id] = $ans
                    ? ($ans->option?->label ?? $ans->text_answer ?? '—')
                    : '—';
            }

            return [
                'id' => $resp->id,
                'submitted_at' => $resp->submitted_at?->toIso8601String(),
                'answers' => $formatted,
            ];
        })->values();

        return response()->json([
            'questions' => $questions,
            'data' => $rows,
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total(),
            ],
        ]);
    }

    public function export(): StreamedResponse
    {
        $survey = Survey::with('questions')->where('is_active', true)->firstOrFail();
        $questions = $survey->questions;
        $filename = 'iman-survey-responses-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($survey, $questions) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM so Microsoft Excel displays Arabic characters properly
            fwrite($handle, "\xEF\xBB\xBF");

            $headers = ['رقم الرد', 'تاريخ الإرسال'];
            foreach ($questions as $q) {
                $headers[] = "س{$q->order}: {$q->text}";
            }
            fputcsv($handle, $headers);

            SurveyResponse::with(['answers.option'])
                ->where('survey_id', $survey->id)
                ->orderByDesc('submitted_at')
                ->orderByDesc('id')
                ->chunk(200, function ($responses) use ($handle, $questions) {
                    foreach ($responses as $resp) {
                        $answersMap = $resp->answers->keyBy('question_id');
                        $row = [
                            $resp->id,
                            $resp->submitted_at?->format('Y-m-d H:i:s') ?? '',
                        ];
                        foreach ($questions as $q) {
                            $ans = $answersMap->get($q->id);
                            $row[] = $ans ? ($ans->option?->label ?? $ans->text_answer ?? '') : '';
                        }
                        fputcsv($handle, $row);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
