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
    public function stats(Request $request): JsonResponse
    {
        $survey = Survey::with(['questions.options'])
            ->where('is_active', true)
            ->firstOrFail();

        $universityFilter = trim((string) $request->query('university', ''));

        $baseResponses = SurveyResponse::where('survey_id', $survey->id);
        if ($universityFilter !== '') {
            $baseResponses->where('university_name', $universityFilter);
        }

        $totalResponses = (clone $baseResponses)->count();
        $todayResponses = (clone $baseResponses)
            ->whereDate('submitted_at', today())
            ->count();
        $weekResponses = (clone $baseResponses)
            ->where('submitted_at', '>=', now()->subDays(7))
            ->count();

        $universitiesCount = SurveyResponse::where('survey_id', $survey->id)
            ->whereNotNull('university_name')
            ->where('university_name', '!=', '')
            ->distinct('university_name')
            ->count('university_name');

        // Breakdown by University (always across all responses so admin can compare universities)
        $byUniversity = SurveyResponse::selectRaw('university_name as label, COUNT(*) as count')
            ->where('survey_id', $survey->id)
            ->whereNotNull('university_name')
            ->where('university_name', '!=', '')
            ->groupBy('university_name')
            ->orderByDesc('count')
            ->get()
            ->map(fn ($row) => [
                'label' => $row->label,
                'count' => (int) $row->count,
            ])
            ->values();

        // Breakdown by Faculty & Major (respects university filter)
        $byMajor = (clone $baseResponses)
            ->selectRaw('faculty_major as label, COUNT(*) as count')
            ->whereNotNull('faculty_major')
            ->where('faculty_major', '!=', '')
            ->groupBy('faculty_major')
            ->orderByDesc('count')
            ->take(10)
            ->get()
            ->map(fn ($row) => [
                'label' => $row->label,
                'count' => (int) $row->count,
            ])
            ->values();

        // Breakdown by Academic Year
        $byAcademicYear = (clone $baseResponses)
            ->selectRaw('academic_year as label, COUNT(*) as count')
            ->whereNotNull('academic_year')
            ->where('academic_year', '!=', '')
            ->groupBy('academic_year')
            ->orderByDesc('count')
            ->get()
            ->map(fn ($row) => [
                'label' => $row->label,
                'count' => (int) $row->count,
            ])
            ->values();

        $optionCountsQuery = Answer::selectRaw('option_id, COUNT(*) as total')
            ->whereNotNull('option_id')
            ->whereHas('response', function ($q) use ($survey, $universityFilter) {
                $q->where('survey_id', $survey->id);
                if ($universityFilter !== '') {
                    $q->where('university_name', $universityFilter);
                }
            })
            ->groupBy('option_id');

        $optionCounts = $optionCountsQuery->pluck('total', 'option_id');

        $questionsBreakdown = $survey->questions->map(function ($question) use ($optionCounts, $totalResponses, $survey, $universityFilter) {
            if (in_array($question->type, ['single_choice', 'multiple_choice'], true)) {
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

                $otherEntries = Answer::with('response')
                    ->where('question_id', $question->id)
                    ->whereNotNull('other_text')
                    ->where('other_text', '!=', '')
                    ->whereHas('response', function ($q) use ($survey, $universityFilter) {
                        $q->where('survey_id', $survey->id);
                        if ($universityFilter !== '') {
                            $q->where('university_name', $universityFilter);
                        }
                    })
                    ->latest('id')
                    ->take(10)
                    ->get()
                    ->map(fn ($ans) => [
                        'id' => $ans->id,
                        'response_id' => $ans->response_id,
                        'student_name' => $ans->response?->student_name,
                        'text' => $ans->other_text,
                    ])
                    ->values();

                return [
                    'id' => $question->id,
                    'section' => $question->section,
                    'order' => $question->order,
                    'text' => $question->text,
                    'type' => $question->type,
                    'options' => $options,
                    'other_entries' => $otherEntries,
                ];
            }

            $textAnswers = Answer::with('response')
                ->where('question_id', $question->id)
                ->whereNotNull('text_answer')
                ->where('text_answer', '!=', '')
                ->whereHas('response', function ($q) use ($survey, $universityFilter) {
                    $q->where('survey_id', $survey->id);
                    if ($universityFilter !== '') {
                        $q->where('university_name', $universityFilter);
                    }
                })
                ->latest('id')
                ->take(30)
                ->get()
                ->map(fn ($ans) => [
                    'id' => $ans->id,
                    'response_id' => $ans->response_id,
                    'student_name' => $ans->response?->student_name,
                    'university_name' => $ans->response?->university_name,
                    'text' => $ans->text_answer,
                    'submitted_at' => $ans->response?->submitted_at?->toIso8601String(),
                ])
                ->values();

            $answeredCount = Answer::where('question_id', $question->id)
                ->whereNotNull('text_answer')
                ->where('text_answer', '!=', '')
                ->whereHas('response', function ($q) use ($survey, $universityFilter) {
                    $q->where('survey_id', $survey->id);
                    if ($universityFilter !== '') {
                        $q->where('university_name', $universityFilter);
                    }
                })
                ->count();

            return [
                'id' => $question->id,
                'section' => $question->section,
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
                'universities_count' => $universitiesCount,
                'questions_count' => $survey->questions->count(),
            ],
            'demographics' => [
                'by_university' => $byUniversity,
                'by_major' => $byMajor,
                'by_academic_year' => $byAcademicYear,
            ],
            'questions' => $questionsBreakdown,
        ]);
    }

    public function responses(Request $request): JsonResponse
    {
        $survey = Survey::with('questions')->where('is_active', true)->firstOrFail();
        $search = trim((string) $request->query('search', ''));
        $university = trim((string) $request->query('university', ''));
        $perPage = min(max((int) $request->query('per_page', 15), 5), 100);

        $query = SurveyResponse::with(['answers.option'])
            ->where('survey_id', $survey->id)
            ->orderByDesc('submitted_at')
            ->orderByDesc('id');

        if ($university !== '') {
            $query->where('university_name', $university);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                if (is_numeric($search)) {
                    $q->orWhere('id', (int) $search);
                }
                $q->orWhere('student_name', 'like', "%{$search}%")
                    ->orWhere('university_id', 'like', "%{$search}%")
                    ->orWhere('university_name', 'like', "%{$search}%")
                    ->orWhere('faculty_major', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('confirmation_code', 'like', "%{$search}%")
                    ->orWhereHas('answers', function ($aq) use ($search) {
                        $aq->where('text_answer', 'like', "%{$search}%")
                            ->orWhere('other_text', 'like', "%{$search}%")
                            ->orWhereHas('option', fn ($oq) => $oq->where('label', 'like', "%{$search}%"));
                    });
            });
        }

        $paginated = $query->paginate($perPage);

        $questions = $survey->questions->map(fn ($q) => [
            'id' => $q->id,
            'section' => $q->section,
            'order' => $q->order,
            'text' => $q->text,
            'type' => $q->type,
        ])->values();

        $rows = collect($paginated->items())->map(function (SurveyResponse $resp) use ($survey) {
            $answersByQ = $resp->answers->groupBy('question_id');
            $formatted = [];

            foreach ($survey->questions as $q) {
                $qAnswers = $answersByQ->get($q->id, collect());
                if ($qAnswers->isEmpty()) {
                    $formatted[(string) $q->id] = '—';
                    continue;
                }

                $parts = $qAnswers->map(function ($ans) {
                    $val = $ans->option?->label ?? $ans->text_answer ?? '';
                    if ($ans->other_text) {
                        $val .= " ({$ans->other_text})";
                    }

                    return $val;
                })->filter()->values()->all();

                $formatted[(string) $q->id] = ! empty($parts) ? implode('، ', $parts) : '—';
            }

            return [
                'id' => $resp->id,
                'confirmation_code' => $resp->confirmation_code,
                'student_name' => $resp->student_name,
                'university_id' => $resp->university_id,
                'university_name' => $resp->university_name,
                'faculty_major' => $resp->faculty_major,
                'academic_year' => $resp->academic_year,
                'phone' => $resp->phone,
                'email' => $resp->email,
                'consent_accepted' => (bool) $resp->consent_accepted,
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

    public function export(Request $request): StreamedResponse
    {
        $survey = Survey::with('questions')->where('is_active', true)->firstOrFail();
        $questions = $survey->questions;
        $university = trim((string) $request->query('university', ''));
        $filename = 'kushk-watan-survey-responses-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($survey, $questions, $university) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM so Microsoft Excel displays Arabic characters properly
            fwrite($handle, "\xEF\xBB\xBF");

            $headers = [
                'رقم التسجيل',
                'رمز التأكيد',
                'تاريخ الإرسال',
                'اسم الطالب الرباعي',
                'الرقم الجامعي',
                'اسم الجامعة',
                'الكلية والتخصص',
                'السنة الدراسية',
                'رقم الهاتف',
                'البريد الإلكتروني',
                'الموافقة على التواصل',
            ];
            foreach ($questions as $q) {
                $headers[] = "س{$q->order}: {$q->text}";
            }
            fputcsv($handle, $headers);

            $query = SurveyResponse::with(['answers.option'])
                ->where('survey_id', $survey->id)
                ->orderByDesc('submitted_at')
                ->orderByDesc('id');

            if ($university !== '') {
                $query->where('university_name', $university);
            }

            $query->chunk(200, function ($responses) use ($handle, $questions) {
                foreach ($responses as $resp) {
                    $answersByQ = $resp->answers->groupBy('question_id');
                    $row = [
                        $resp->id,
                        $resp->confirmation_code ?? '',
                        $resp->submitted_at?->format('Y-m-d H:i:s') ?? '',
                        $resp->student_name ?? '',
                        $resp->university_id ?? '',
                        $resp->university_name ?? '',
                        $resp->faculty_major ?? '',
                        $resp->academic_year ?? '',
                        $resp->phone ?? '',
                        $resp->email ?? '',
                        $resp->consent_accepted ? 'نعم' : 'لا',
                    ];
                    foreach ($questions as $q) {
                        $qAnswers = $answersByQ->get($q->id, collect());
                        $parts = $qAnswers->map(function ($ans) {
                            $val = $ans->option?->label ?? $ans->text_answer ?? '';
                            if ($ans->other_text) {
                                $val .= " ({$ans->other_text})";
                            }

                            return $val;
                        })->filter()->values()->all();
                        $row[] = implode(' | ', $parts);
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
