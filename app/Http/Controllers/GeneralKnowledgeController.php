<?php

namespace App\Http\Controllers;

use App\Support\ExamAccess;
use App\Support\QuestionAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GeneralKnowledgeController extends Controller
{
    /**
     * Display the General Knowledge Arena.
     */
    public function index()
    {
        if (session('user_role') !== 'student') {
            return redirect('/');
        }

        return view('student.general_knowledge');
    }

    /**
     * Fetch up to 20 quiz and exam questions for the chosen subject.
     */
    public function getQuestions(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|in:math,science,english',
            'difficulty' => 'nullable|string|in:easy,medium,hard',
        ]);

        $subject = strtolower(trim($request->subject));

        $query = DB::table('questions')
            ->whereRaw('LOWER(subject) = ?', [$subject])
            ->whereRaw('LOWER(type) IN (?, ?)', ['quiz', 'exam'])
            ->whereNull('archived_at');
        $examAccess = session('user_role') === 'student' && session('user_id')
            ? session('exam_access')
            : null;
        ExamAccess::restrictExamQuestions($query, $examAccess);
        $difficulty = $request->input('difficulty');

        if ($difficulty === null) {
            $questions = $query->inRandomOrder()->limit(20)->get();
        } else {
            $candidates = $query->get();
            $questionIds = $candidates->pluck('id');
            $classIds = $candidates->pluck('class_id')->filter()->unique()->values();

            $answerStats = DB::table('assessment_question_answers as answer_rows')
                ->whereIn('answer_rows.question_id', $questionIds)
                ->whereRaw('LOWER(answer_rows.type) IN (?, ?)', ['quiz', 'exam'])
                ->whereExists(function ($query) {
                    $query->selectRaw('1')
                        ->from('class_students')
                        ->whereColumn('class_students.class_id', 'answer_rows.class_id')
                        ->whereColumn('class_students.student_id', 'answer_rows.student_id');
                })
                ->groupBy('answer_rows.question_id', 'answer_rows.class_id')
                ->selectRaw(
                    'answer_rows.question_id, answer_rows.class_id, '
                    . 'COUNT(DISTINCT answer_rows.student_id) as recorded_count, '
                    . 'COUNT(DISTINCT CASE WHEN answer_rows.is_correct = 1 THEN answer_rows.student_id END) as correct_count'
                )
                ->get()
                ->groupBy('question_id');

            $classSizes = $classIds->isEmpty()
                ? collect()
                : DB::table('class_students')
                    ->whereIn('class_id', $classIds)
                    ->groupBy('class_id')
                    ->selectRaw('class_id, COUNT(DISTINCT student_id) as student_count')
                    ->get()
                    ->keyBy('class_id');

            $questions = $candidates->filter(function ($question) use ($answerStats, $classSizes, $difficulty) {
                $stats = $answerStats->get($question->id, collect());
                if ($question->class_id !== null) {
                    $stats = $stats->where('class_id', $question->class_id);
                }

                $recordedCount = (int) $stats->sum('recorded_count');
                if ($recordedCount === 0) {
                    return true;
                }

                $correctCount = (int) $stats->sum('correct_count');
                $totalStudents = $question->class_id !== null
                    ? (int) ($classSizes->get($question->class_id)->student_count ?? $recordedCount)
                    : $recordedCount;
                if ($totalStudents === 0) {
                    return true;
                }

                $correctRate = ($correctCount / $totalStudents) * 100;
                $questionDifficulty = $correctRate >= 70
                    ? 'easy'
                    : ($correctRate >= 40 ? 'medium' : 'hard');

                return $questionDifficulty === $difficulty;
            })->shuffle()->take(20)->values();
        }

        if ($questions->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => $difficulty === null
                    ? 'No quiz or exam questions found for this subject.'
                    : 'No quiz or exam questions found for this subject and difficulty.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'subject' => $subject,
            'questions' => $questions->map(function ($q) {
                return [
                    'id' => $q->id,
                    'question' => $q->question,
                    'A' => $q->choice_a,
                    'B' => $q->choice_b,
                    'C' => $q->choice_c,
                    'D' => $q->choice_d,
                    'answer' => QuestionAnswer::normalizeKey($q->answer, [
                        'A' => $q->choice_a,
                        'B' => $q->choice_b,
                        'C' => $q->choice_c,
                        'D' => $q->choice_d,
                    ]),
                    'explanation' => $q->explanation,
                ];
            }),
        ]);
    }

    /**
     * Unity game question endpoint.
     * Returns one random Quiz or Exam question across the three subjects,
     * excluding question IDs already answered in the current game.
     */
    public function generateAiQuestion(Request $request)
    {
        $answered = $request->input('answered', '');
        $difficulty = $request->input('difficulty', '');

        $answeredIds = array_values(array_filter(
            array_map('intval', explode(',', (string) $answered)),
            static fn (int $id): bool => $id > 0
        ));

        $baseQuery = DB::table('questions')
            ->whereIn(DB::raw('LOWER(subject)'), ['english', 'math', 'science'])
            ->whereNull('archived_at')
            ->whereIn('type', ['quiz', 'exam']);
        $examAccess = session('user_role') === 'student' && session('user_id')
            ? session('exam_access')
            : null;
        ExamAccess::restrictExamQuestions($baseQuery, $examAccess);

        if (session('user_role') === 'student' && session('user_id')) {
            $studentId = (int) session('user_id');
            $studentSection = DB::table('users')
                ->where('id', $studentId)
                ->where('role', 'student')
                ->value('section');

            $classIds = $studentSection
                ? DB::table('classes')->where('section', $studentSection)->pluck('id')
                : DB::table('class_students')->where('student_id', $studentId)->pluck('class_id');

            $baseQuery->where(function ($query) use ($classIds) {
                $query->whereNull('class_id');
                if ($classIds->isNotEmpty()) {
                    $query->orWhereIn('class_id', $classIds);
                }
            });
        } else {
            $baseQuery->whereNull('class_id');
        }

        if (!empty($answeredIds)) {
            $baseQuery->whereNotIn('id', $answeredIds);
        }

        $diffMap = ['1' => 'easy', '2' => 'easy', '3' => 'average', '4' => 'difficult', '5' => 'difficult'];
        $diffLabel = $diffMap[$difficulty] ?? strtolower($difficulty);
        $validDifficulty = in_array($diffLabel, ['easy', 'average', 'difficult'], true)
            ? $diffLabel
            : null;
        $subjects = (clone $baseQuery)
            ->selectRaw('LOWER(subject) as subject')
            ->distinct()
            ->pluck('subject')
            ->all();
        shuffle($subjects);

        $question = null;
        foreach ($subjects as $subject) {
            $subjectQuery = (clone $baseQuery)->whereRaw('LOWER(subject) = ?', [$subject]);
            $difficultyQuery = clone $subjectQuery;
            if ($validDifficulty !== null) {
                $difficultyQuery->where('difficulty', $validDifficulty);
            }

            $question = $difficultyQuery->inRandomOrder()->first()
                ?? $subjectQuery->inRandomOrder()->first();
            if ($question) {
                break;
            }
        }

        if (!$question) {
            return response()->json([
                'success' => false,
                'message' => 'No questions available.',
            ], 404);
        }

        return response()->json([
            'success'     => true,
            'id'          => $question->id,
            'question'    => $question->question,
            'A'           => $question->choice_a,
            'B'           => $question->choice_b,
            'C'           => $question->choice_c,
            'D'           => $question->choice_d,
            'answer'      => QuestionAnswer::normalizeKey($question->answer, [
                'A' => $question->choice_a,
                'B' => $question->choice_b,
                'C' => $question->choice_c,
                'D' => $question->choice_d,
            ]),
            'explanation' => $question->explanation ?? '',
            'definition'  => $question->explanation ?? '',
            'subject'     => $question->subject,
            'difficulty'  => $question->difficulty ?? '',
        ]);
    }
}
