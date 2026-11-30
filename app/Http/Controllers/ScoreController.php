<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Services\QuizbeeHistory;
use App\Support\ExamAccess;

class ScoreController extends Controller
{
    private function setMissionProgress(int $studentId, string $key, int $progress): void
    {
        if (!Schema::hasTable('student_missions')) {
            return;
        }

        $definitions = [
            'play_match' => ['target' => 1, 'reward' => 15],
            'win_match' => ['target' => 1, 'reward' => 20],
            'win_streak' => ['target' => 3, 'reward' => 40],
        ];
        $definition = $definitions[$key];
        $today = now('Asia/Manila')->toDateString();
        $progress = min((int) $definition['target'], $progress);
        $now = now();
        $mission = DB::table('student_missions')
            ->where('student_id', $studentId)
            ->where('mission_key', $key)
            ->where('mission_date', $today)
            ->first();

        if (!$mission) {
            DB::table('student_missions')->insert([
                'student_id' => $studentId,
                'mission_key' => $key,
                'mission_date' => $today,
                'progress' => $progress,
                'target' => (int) $definition['target'],
                'reward_points' => (int) $definition['reward'],
                'completed_at' => $progress >= (int) $definition['target'] ? $now : null,
                'claimed_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            return;
        }

        DB::table('student_missions')
            ->where('id', $mission->id)
            ->update([
                'progress' => $progress,
                'completed_at' => $progress >= (int) $definition['target'] ? ($mission->completed_at ?: $now) : null,
                'updated_at' => $now,
            ]);
    }

    public function recordMultiplayerWin(Request $request)
    {
        return $this->recordMultiplayerResult('win');
    }

    public function recordMultiplayerLoss(Request $request)
    {
        return $this->recordMultiplayerResult('loss');
    }

    private function recordMultiplayerResult(string $result)
    {
        if (session('user_role') !== 'student' || !session('user_id')) {
            return response()->json([
                'success' => false,
                'message' => 'Please log in as a student to record a multiplayer result.',
            ], 403);
        }

        $studentId = (int) session('user_id');
        $wins = DB::transaction(function () use ($studentId, $result) {
            $student = DB::table('users')
                ->where('id', $studentId)
                ->where('role', 'student')
                ->lockForUpdate()
                ->first(['multiplayer_wins']);

            if (!$student) {
                return null;
            }

            $wins = $result === 'win'
                ? (int) $student->multiplayer_wins + 1
                : max(0, (int) $student->multiplayer_wins - 1);

            DB::table('users')
                ->where('id', $studentId)
                ->update(['multiplayer_wins' => $wins, 'updated_at' => now()]);

            DB::table('multiplayer_match_history')->insert([
                'student_id' => $studentId,
                'result' => $result,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->setMissionProgress($studentId, 'play_match', 1);
            if ($result === 'win') {
                $this->setMissionProgress($studentId, 'win_match', 1);
            }

            $recentResults = DB::table('multiplayer_match_history')
                ->where('student_id', $studentId)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->limit(3)
                ->pluck('result')
                ->all();
            $winStreak = 0;
            foreach ($recentResults as $recentResult) {
                if ($recentResult !== 'win') {
                    break;
                }
                $winStreak++;
            }
            $this->setMissionProgress($studentId, 'win_streak', $winStreak);

            return $wins;
        });

        if ($wins === null) {
            return response()->json([
                'success' => false,
                'message' => 'Student account was not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'wins' => $wins,
            'points' => $wins,
            'tier' => $wins >= 20 ? 'gold' : ($wins >= 15 ? 'silver' : ($wins >= 10 ? 'bronze' : null)),
        ]);
    }

    /**
     * Called by Unity after a quiz/exam session.
     * POST /api/save_score
     * Body: { student_id, class_id, subject, type, quarter, sequence_number, correct, total }
     */
    public function store(Request $request)
    {
        $sessionStudentId = session('user_role') === 'student' ? session('user_id') : null;

        $rules = [
            'class_id'        => 'nullable|integer',
            'subject'         => 'required|string|max:100',
            'type'            => 'required|in:quiz,exam,assessment,quizbee',
            'quarter'         => 'sometimes|integer|between:1,4',
            'sequence_number' => 'sometimes|integer|min:1',
            'correct'         => 'required|integer|min:0',
            'total'           => 'required|integer|min:1',
        ];

        if (!$sessionStudentId) {
            $rules['student_id'] = 'required|integer|exists:users,id';
        }

        $validated = $request->validate($rules);

        $studentId = (int) ($sessionStudentId ?? $validated['student_id']);
        $subject   = strtolower(trim($validated['subject']));
        $type      = $validated['type'] === 'assessment' ? 'quizbee' : $validated['type'];
        $classId   = $validated['class_id'] ?? null;
        if ($classId === null) {
            $classQuery = DB::table('class_students')
                ->join('classes', 'class_students.class_id', '=', 'classes.id')
                ->where('class_students.student_id', $studentId);
            if (Schema::hasColumn('users', 'subject')) {
                $classQuery
                    ->join('users as teachers', 'classes.teacher_id', '=', 'teachers.id')
                    ->whereRaw('LOWER(TRIM(teachers.subject)) = ?', [$subject]);
            }
            $classId = $classQuery->orderBy('classes.id')->value('classes.id');
        }
        $correct   = (int) $validated['correct'];
        $total     = (int) $validated['total'];
        $quarter   = (int) ($validated['quarter'] ?? 1);
        $sequenceNumber = (int) ($validated['sequence_number'] ?? 1);
        if (
            $type === 'exam'
            && !ExamAccess::allows(
                session('exam_access'),
                (int) ($classId ?? 0),
                $subject,
                $quarter,
                $sequenceNumber
            )
        ) {
            return response()->json(['success' => false, 'message' => 'Enter the access code for this exam first.'], 403);
        }
        $mistakes  = max(0, $total - $correct);
        $percent   = $total > 0 ? round(($correct / $total) * 100, 2) : 0;

        if ($type === 'quizbee') {
            app(QuizbeeHistory::class)->completeActiveAttempt();

            return response()->json([
                'success' => true,
                'message' => 'Quizbee history is saved separately from grades.',
                'correct' => $correct,
                'total' => $total,
                'mistakes' => $mistakes,
                'percent' => $percent,
                'highest_correct' => $correct,
                'highest_percent' => $percent,
                'is_new_high_score' => false,
            ]);
        }

        // Fetch student's previous highest score for this subject/type (or overall)
        $prevHighest = DB::table('student_scores')
            ->where('student_id', $studentId)
            ->where('subject', $subject)
            ->where('type', $type)
            ->select(
                DB::raw('MAX(correct) as max_correct'),
                DB::raw('MAX(percent) as max_percent')
            )
            ->first();

        $prevMaxCorrect = $prevHighest ? (int) $prevHighest->max_correct : 0;
        $prevMaxPercent = $prevHighest ? (float) $prevHighest->max_percent : 0;

        $isNewHighScore = ($prevHighest && $prevHighest->max_correct !== null)
            ? ($correct > $prevMaxCorrect || ($correct === $prevMaxCorrect && $percent > $prevMaxPercent))
            : true;

        DB::table('student_scores')->insert([
            'student_id'      => $studentId,
            'class_id'        => $classId,
            'subject'         => $subject,
            'type'            => $type,
            'quarter'         => $quarter,
            'sequence_number' => $sequenceNumber,
            'correct'         => $correct,
            'total'           => $total,
            'percent'         => $percent,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        $highestCorrect = max($prevMaxCorrect, $correct);
        $highestPercent = max($prevMaxPercent, $percent);

        return response()->json([
            'success'           => true,
            'message'           => 'Score saved successfully',
            'correct'           => $correct,
            'total'             => $total,
            'mistakes'          => $mistakes,
            'percent'           => $percent,
            'highest_correct'   => $highestCorrect,
            'highest_percent'   => $highestPercent,
            'is_new_high_score' => $isNewHighScore,
        ]);
    }

    /**
     * Get highest score for a student
     * GET /api/student_high_score?student_id=X&subject=math
     */
    public function getHighScore(Request $request)
    {
        $studentId = $request->query('student_id', session('user_id'));
        if (!$studentId) {
            return response()->json(['success' => false, 'message' => 'Student ID required'], 400);
        }

        $query = DB::table('student_scores')
            ->where('student_id', $studentId);

        if ($request->filled('subject')) {
            $query->where('subject', strtolower(trim($request->subject)));
        }

        $highest = $query->select(
            DB::raw('MAX(correct) as max_correct'),
            DB::raw('MAX(percent) as max_percent'),
            DB::raw('COUNT(*) as total_attempts')
        )->first();

        return response()->json([
            'success'         => true,
            'highest_correct' => $highest ? (int) $highest->max_correct : 0,
            'highest_percent' => $highest ? (float) $highest->max_percent : 0,
            'total_attempts'  => $highest ? (int) $highest->total_attempts : 0,
        ]);
    }
}
