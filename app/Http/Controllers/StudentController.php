<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Section;
use App\Support\QuestionAnswer;
use App\Support\ExamAccess;

class StudentController extends Controller
{
    private function missionDefinitions(): array
    {
        return [
            'daily_login' => [
                'title' => 'Daily Login',
                'description' => 'Visit the student dashboard today.',
                'target' => 1,
                'reward' => 10,
                'icon' => 'fa-calendar-check',
            ],
            'login_streak' => [
                'title' => '3-Day Login Streak',
                'description' => 'Log in on three consecutive days.',
                'target' => 3,
                'reward' => 30,
                'icon' => 'fa-fire',
            ],
            'play_match' => [
                'title' => 'Play a Match',
                'description' => 'Complete one multiplayer match.',
                'target' => 1,
                'reward' => 15,
                'icon' => 'fa-gamepad',
            ],
            'win_match' => [
                'title' => 'Win a Match',
                'description' => 'Win one multiplayer match.',
                'target' => 1,
                'reward' => 20,
                'icon' => 'fa-trophy',
            ],
            'win_streak' => [
                'title' => 'Win 3 in a Row',
                'description' => 'Win three multiplayer matches consecutively.',
                'target' => 3,
                'reward' => 40,
                'icon' => 'fa-fire',
            ],
        ];
    }

    private function ensureMission(int $studentId, string $key, string $date, int $progressIncrement = 0): object
    {
        $definition = $this->missionDefinitions()[$key];
        $mission = DB::table('student_missions')
            ->where('student_id', $studentId)
            ->where('mission_key', $key)
            ->where('mission_date', $date)
            ->first();

        $progress = $mission ? (int) $mission->progress : 0;
        $target = (int) $definition['target'];
        $progress = min($target, $progress + $progressIncrement);
        $now = now();

        if (!$mission) {
            $id = DB::table('student_missions')->insertGetId([
                'student_id' => $studentId,
                'mission_key' => $key,
                'mission_date' => $date,
                'progress' => $progress,
                'target' => $target,
                'reward_points' => (int) $definition['reward'],
                'completed_at' => $progress >= $target ? $now : null,
                'claimed_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $mission = DB::table('student_missions')->where('id', $id)->first();
        } elseif ($progressIncrement > 0 && $progress !== (int) $mission->progress) {
            DB::table('student_missions')
                ->where('id', $mission->id)
                ->update([
                    'progress' => $progress,
                    'completed_at' => $progress >= $target ? ($mission->completed_at ?: $now) : null,
                    'updated_at' => $now,
                ]);
            $mission = DB::table('student_missions')->where('id', $mission->id)->first();
        }

        return $mission;
    }

    public function index(Request $request)
    {
        if (session('user_role') !== 'student' || !session('user_id')) {
            return redirect('/');
        }

        $studentId = session('user_id');
        Section::syncStudentRoster((int) $studentId);
        $studentProfile = DB::table('users')
            ->where('id', $studentId)
            ->first(['lrn', 'section']);
        $multiplayerWins = (int) DB::table('users')
            ->where('id', $studentId)
            ->value('multiplayer_wins');
        $multiplayerHistory = DB::table('multiplayer_match_history')
            ->where('student_id', $studentId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(5, ['result', 'created_at'], 'matches_page')
            ->appends(array_merge($request->except('matches_page'), ['section' => 'grades']));
        $leaderboardClasses = DB::table('class_students')
            ->join('classes', 'class_students.class_id', '=', 'classes.id')
            ->where('class_students.student_id', $studentId)
            ->select('classes.id', 'classes.name', 'classes.section')
            ->orderBy('classes.section')
            ->orderBy('classes.name')
            ->get();

        // Fetch grades (scores)
        $scoreQuery = DB::table('student_scores')
            ->where('student_id', $studentId)
            ->whereNotIn('type', ['quizbee', 'assessment']);
        $gradeSubjects = (clone $scoreQuery)
            ->distinct()
            ->orderBy('subject')
            ->pluck('subject');
        $selectedGradeSubject = (string) $request->query('subject', '');
        if (!$gradeSubjects->contains($selectedGradeSubject)) {
            $selectedGradeSubject = '';
        }
        $selectedGradeType = (string) $request->query('type', '');
        if (!in_array($selectedGradeType, ['quiz', 'exam', 'grade'], true)) {
            $selectedGradeType = '';
        }

        $trendSubjects = (clone $scoreQuery)
            ->whereIn('type', ['quiz', 'exam'])
            ->distinct()
            ->orderBy('subject')
            ->pluck('subject');
        $selectedTrendSubject = (string) $request->query('trend_subject', '');
        if (!$trendSubjects->contains($selectedTrendSubject)) {
            $selectedTrendSubject = $trendSubjects->contains($selectedGradeSubject)
                ? $selectedGradeSubject
                : (string) $trendSubjects->first();
        }

        $scoreTrend = collect();
        if ($selectedTrendSubject !== '') {
            $scoreTrend = DB::table('student_scores')
                ->where('student_id', $studentId)
                ->where('subject', $selectedTrendSubject)
                ->whereIn('type', ['quiz', 'exam'])
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->limit(10)
                ->get(['type', 'quarter', 'sequence_number', 'correct', 'total', 'percent', 'created_at'])
                ->reverse()
                ->values();
        }

        $trendCount = $scoreTrend->count();
        $trendChartPoints = $scoreTrend->values()->map(function ($score, $index) use ($trendCount) {
            $percent = (float) $score->percent;
            $chartPercent = max(0, min(100, $percent));

            return [
                'x' => $trendCount > 1 ? round(60 + ($index * 680 / ($trendCount - 1)), 1) : 400,
                'y' => round(190 - ($chartPercent * 1.6), 1),
                'percent' => round($percent, 2),
                'label' => \Carbon\Carbon::parse($score->created_at)->format('M j'),
                'type' => strtoupper((string) $score->type),
                'quarter' => $score->quarter,
                'sequence' => $score->sequence_number,
            ];
        });
        $trendChange = $trendCount > 1
            ? round((float) $scoreTrend->last()->percent - (float) $scoreTrend[$trendCount - 2]->percent, 2)
            : null;

        $scores = (clone $scoreQuery)
            ->when($selectedGradeSubject !== '', fn ($query) => $query->where('subject', $selectedGradeSubject))
            ->when($selectedGradeType !== '', fn ($query) => $query->where('type', $selectedGradeType))
            ->orderBy('created_at', 'desc')
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'grades_page')
            ->appends(array_merge($request->except('grades_page'), ['section' => 'grades']));

        // Fetch notes from teachers
        $notesQuery = DB::table('student_notes')
            ->join('users', 'student_notes.teacher_id', '=', 'users.id')
            ->where('student_notes.student_id', $studentId)
            ->select('student_notes.*', 'users.first_name as teacher_first', 'users.last_name as teacher_last')
            ->orderBy('student_notes.created_at', 'desc')
            ->orderByDesc('student_notes.id');
        $notes = (clone $notesQuery)
            ->paginate(10, ['*'], 'notes_page')
            ->appends(array_merge($request->except('notes_page'), ['section' => 'notes']));
        $notificationNotes = (clone $notesQuery)->limit(3)->get();
        $unreadNotes = DB::table('student_notes')
            ->where('student_id', $studentId)
            ->whereNull('read_at')
            ->count();
        $activeSection = $request->query('section') === 'notes' ? 'notes' : 'grades';

        $quizbeeHistoryAvailable = Schema::hasTable('quizbee_attempts')
            && Schema::hasTable('quizbee_attempt_questions')
            && Schema::hasColumn('quizbee_attempt_questions', 'student_answer_key')
            && Schema::hasColumn('quizbee_attempt_questions', 'student_answer_text')
            && Schema::hasColumn('quizbee_attempt_questions', 'is_correct');
        $quizbeeAttempts = collect();
        if ($quizbeeHistoryAvailable) {
            $quizbeeAttempts = DB::table('quizbee_attempts')
                ->join('quizbee_attempt_questions', 'quizbee_attempts.id', '=', 'quizbee_attempt_questions.attempt_id')
                ->where('quizbee_attempts.student_id', $studentId)
                ->whereNotNull('quizbee_attempt_questions.answered_at')
                ->orderByDesc('quizbee_attempts.started_at')
                ->orderBy('quizbee_attempt_questions.id')
                ->select(
                    'quizbee_attempts.id',
                    'quizbee_attempts.started_at',
                    'quizbee_attempt_questions.subject',
                    'quizbee_attempt_questions.question',
                    'quizbee_attempt_questions.correct_answer_key',
                    'quizbee_attempt_questions.correct_answer_text',
                    'quizbee_attempt_questions.student_answer_key',
                    'quizbee_attempt_questions.student_answer_text',
                    'quizbee_attempt_questions.is_correct'
                )
                ->get()
                ->groupBy('id');
        }

        $missions = collect();
        $missionPoints = 0;
        $missionStreak = 0;
        $characterUnlocks = collect([
            [
                'key' => 'spearman',
                'name' => 'Spearman',
                'description' => 'A steadfast frontline fighter.',
                'points_required' => 105,
                'icon' => 'fa-khanda',
            ],
            [
                'key' => 'bowman',
                'name' => 'Bowman',
                'description' => 'A precise ranged specialist.',
                'points_required' => 200,
                'icon' => 'fa-bullseye',
            ],
            [
                'key' => 'wizard',
                'name' => 'Wizard',
                'description' => 'A master of arcane knowledge.',
                'points_required' => 250,
                'icon' => 'fa-hat-wizard',
            ],
        ])->map(function (array $character) use ($missionPoints) {
            $character['unlocked'] = $missionPoints >= $character['points_required'];
            $character['progress_percent'] = min(100, (int) round(
                ($missionPoints / $character['points_required']) * 100
            ));

            return (object) $character;
        });

        if (Schema::hasTable('student_missions')) {
            $today = now('Asia/Manila')->toDateString();
            $this->ensureMission((int) $studentId, 'daily_login', $today, 1);

            foreach ($this->missionDefinitions() as $key => $definition) {
                $row = $this->ensureMission((int) $studentId, $key, $today);
                $missions->put($key, (object) array_merge($definition, [
                    'key' => $key,
                    'progress' => (int) $row->progress,
                    'target' => (int) $row->target,
                    'reward' => (int) $row->reward_points,
                    'completed' => $row->completed_at !== null,
                    'claimed' => $row->claimed_at !== null,
                    'progress_percent' => $row->target > 0
                        ? min(100, round(((int) $row->progress / (int) $row->target) * 100))
                        : 0,
                ]));
            }

            $missionPoints = (int) DB::table('users')
                ->where('id', $studentId)
                ->value('mission_points');

            $characterUnlocks = $characterUnlocks->map(function ($character) use ($missionPoints) {
                $character->unlocked = $missionPoints >= $character->points_required;
                $character->progress_percent = min(100, (int) round(
                    ($missionPoints / $character->points_required) * 100
                ));

                return $character;
            });

            $dailyDates = DB::table('student_missions')
                ->where('student_id', $studentId)
                ->where('mission_key', 'daily_login')
                ->whereNotNull('completed_at')
                ->orderByDesc('mission_date')
                ->pluck('mission_date')
                ->map(fn ($date) => (string) $date)
                ->all();
            $streakDate = now('Asia/Manila')->startOfDay();
            foreach ($dailyDates as $date) {
                if ($date === $streakDate->toDateString()) {
                    $missionStreak++;
                    $streakDate->subDay();
                } else {
                    break;
                }
            }

            $loginMission = DB::table('student_missions')
                ->where('student_id', $studentId)
                ->where('mission_key', 'login_streak')
                ->where('mission_date', $today)
                ->first();
            $loginProgress = min(3, $missionStreak);
            if ($loginMission) {
                $now = now();
                DB::table('student_missions')
                    ->where('id', $loginMission->id)
                    ->update([
                        'progress' => $loginProgress,
                        'completed_at' => $loginProgress >= 3 ? ($loginMission->completed_at ?: $now) : null,
                        'updated_at' => $now,
                    ]);
            }
        }

        return view('student.dashboard', compact('scores', 'notes', 'notificationNotes', 'unreadNotes', 'multiplayerWins', 'multiplayerHistory', 'leaderboardClasses', 'quizbeeAttempts', 'quizbeeHistoryAvailable', 'activeSection', 'gradeSubjects', 'selectedGradeSubject', 'selectedGradeType', 'trendSubjects', 'selectedTrendSubject', 'scoreTrend', 'trendChartPoints', 'trendChange', 'studentProfile', 'missions', 'missionPoints', 'missionStreak', 'characterUnlocks'));
    }

    public function recordQuizbeeAnswer(Request $request)
    {
        if (session('user_role') !== 'student' || !session('user_id')) {
            return response()->json(['success' => false, 'message' => 'Please log in as a student.'], 403);
        }

        if (
            !Schema::hasTable('quizbee_attempt_questions')
            || !Schema::hasColumn('quizbee_attempt_questions', 'student_answer_key')
            || !Schema::hasColumn('quizbee_attempt_questions', 'student_answer_text')
            || !Schema::hasColumn('quizbee_attempt_questions', 'is_correct')
        ) {
            return response()->json(['success' => false, 'message' => 'Quizbee history is temporarily unavailable. Please try again later.'], 503);
        }

        $validated = $request->validate([
            'question_id' => 'required|integer|min:1',
            'selected_key' => 'required|string|in:A,B,C,D',
        ]);
        $quizbeeHistory = app(\App\Services\QuizbeeHistory::class);
        $attemptId = $quizbeeHistory->activeAttemptId('quizbee');

        if (!$attemptId) {
            return response()->json(['success' => false, 'message' => 'There is no active Quizbee session.'], 403);
        }

        $recorded = $quizbeeHistory->recordStudentAnswer(
            $attemptId,
            (int) $validated['question_id'],
            $validated['selected_key'],
        );

        if (!$recorded) {
            return response()->json(['success' => false, 'message' => 'This question was not part of your Quizbee session, or its answer was already recorded.'], 409);
        }

        return response()->json(['success' => true]);
    }

    public function recordAssessmentAnswer(Request $request)
    {
        if (session('user_role') !== 'student' || !session('user_id')) {
            return response()->json(['success' => false, 'message' => 'Please log in as a student.'], 403);
        }

        $questionId = $request->input('question_id', $request->input('questionId'));
        $selectedKey = $request->input(
            'selected_key',
            $request->input('selectedKey', $request->input('selected_choice'))
        );
        if (is_numeric($selectedKey)) {
            $selectedKey = ['A', 'B', 'C', 'D'][(int) $selectedKey] ?? null;
        } elseif (is_string($selectedKey) && strtolower(trim($selectedKey)) === 'null') {
            $selectedKey = null;
        } elseif (is_string($selectedKey)) {
            $selectedKey = strtoupper(trim($selectedKey));
        }
        if ($selectedKey === '' || $selectedKey === null) {
            $selectedKey = null;
        }

        $request->merge([
            'question_id' => $questionId,
            'selected_key' => $selectedKey,
        ]);

        Log::info('Assessment answer submission', [
            'student_id' => session('user_id'),
            'payload' => $request->except(['password', '_token']),
        ]);

        $validated = $request->validate([
            'question_id' => 'required|integer|min:1',
            'selected_key' => 'present|nullable|in:A,B,C,D',
        ]);
        $studentId = (int) session('user_id');
        $question = DB::table('questions')
            ->where('id', (int) $validated['question_id'])
            ->whereNull('archived_at')
            ->whereIn('type', ['quiz', 'exam'])
            ->first();
        if (!$question) {
            return response()->json(['success' => false, 'message' => 'Question is not part of this assessment.'], 404);
        }

        $classId = (int) $question->class_id;
        if ($classId <= 0) {
            $classId = (int) DB::table('class_students')
                ->join('classes', 'class_students.class_id', '=', 'classes.id')
                ->join('users as teachers', 'classes.teacher_id', '=', 'teachers.id')
                ->where('class_students.student_id', $studentId)
                ->whereRaw('LOWER(TRIM(teachers.subject)) = ?', [strtolower(trim((string) $question->subject))])
                ->orderBy('classes.id')
                ->value('classes.id');
        }
        if ($classId <= 0) {
            return response()->json(['success' => false, 'message' => 'You are not enrolled in this class.'], 403);
        }
        $studentSection = DB::table('users')
            ->where('id', $studentId)
            ->value('section');
        $isClassMember = $studentSection
            ? DB::table('classes')
                ->where('id', $classId)
                ->where('section', $studentSection)
                ->exists()
            : DB::table('class_students')
                ->where('class_id', $classId)
                ->where('student_id', $studentId)
                ->exists();
        if (!$isClassMember) {
            return response()->json(['success' => false, 'message' => 'You are not enrolled in this class.'], 403);
        }
        if (
            $question->type === 'exam'
            && (
                (int) $question->class_id !== $classId
                || !ExamAccess::allows(
                    session('exam_access'),
                    $classId,
                    (string) $question->subject,
                    (int) $question->quarter,
                    (int) $question->sequence_number
                )
            )
        ) {
            return response()->json(['success' => false, 'message' => 'Enter the access code for this exam first.'], 403);
        }

        $correctKey = QuestionAnswer::normalizeKey((string) $question->answer, [
            'A' => $question->choice_a,
            'B' => $question->choice_b,
            'C' => $question->choice_c,
            'D' => $question->choice_d,
        ]);
        if (!in_array($correctKey, ['A', 'B', 'C', 'D'], true)) {
            Log::warning('Assessment answer was not recorded because the question has an invalid answer key.', [
                'question_id' => $validated['question_id'],
            ]);

            return response()->json(['success' => false, 'message' => 'The question answer is not configured correctly.'], 422);
        }

        $selectedKey = $validated['selected_key'];
        $now = now();
        $inserted = DB::table('assessment_question_answers')->insertOrIgnore([
            'student_id' => $studentId,
            'class_id' => $classId,
            'question_id' => (int) $validated['question_id'],
            'type' => (string) $question->type,
            'quarter' => (int) $question->quarter,
            'sequence_number' => (int) $question->sequence_number,
            'selected_key' => $selectedKey,
            'is_correct' => $selectedKey === null ? null : $selectedKey === $correctKey,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return response()->json(['success' => true, 'first_take_recorded' => $inserted === 1]);
    }

    public function markNoteRead(int $noteId)
    {
        if (session('user_role') !== 'student' || !session('user_id')) {
            return response()->json(['success' => false, 'message' => 'Please log in as a student.'], 403);
        }

        $note = DB::table('student_notes')
            ->where('id', $noteId)
            ->where('student_id', session('user_id'))
            ->first(['id', 'read_at']);

        if (!$note) {
            return response()->json(['success' => false, 'message' => 'Message not found.'], 404);
        }

        if (!$note->read_at) {
            DB::table('student_notes')
                ->where('id', $note->id)
                ->where('student_id', session('user_id'))
                ->whereNull('read_at')
                ->update(['read_at' => now(), 'updated_at' => now()]);
        }

        $unreadCount = DB::table('student_notes')
            ->where('student_id', session('user_id'))
            ->whereNull('read_at')
            ->count();

        return response()->json(['success' => true, 'unread_count' => $unreadCount]);
    }

    public function markAllNotesRead()
    {
        if (session('user_role') !== 'student' || !session('user_id')) {
            return response()->json(['success' => false, 'message' => 'Please log in as a student.'], 403);
        }

        DB::table('student_notes')
            ->where('student_id', session('user_id'))
            ->whereNull('read_at')
            ->update(['read_at' => now(), 'updated_at' => now()]);

        return response()->json(['success' => true, 'unread_count' => 0]);
    }

    public function claimMission(string $missionKey)
    {
        if (session('user_role') !== 'student' || !session('user_id')) {
            return response()->json(['success' => false, 'message' => 'Please log in as a student.'], 403);
        }
        if (!Schema::hasTable('student_missions') || !in_array($missionKey, ['daily_login', 'login_streak', 'play_match', 'win_match', 'win_streak'], true)) {
            return response()->json(['success' => false, 'message' => 'This mission is unavailable.'], 404);
        }

        $studentId = (int) session('user_id');
        $today = now('Asia/Manila')->toDateString();
        $mission = DB::table('student_missions')
            ->where('student_id', $studentId)
            ->where('mission_key', $missionKey)
            ->where('mission_date', $today)
            ->first();

        if (!$mission || !$mission->completed_at || $mission->claimed_at) {
            return response()->json(['success' => false, 'message' => 'Mission is not available to claim.'], 409);
        }

        $claimed = DB::transaction(function () use ($mission, $studentId) {
            $now = now();
            $updated = DB::table('student_missions')
                ->where('id', $mission->id)
                ->whereNull('claimed_at')
                ->update(['claimed_at' => $now, 'updated_at' => $now]);

            if ($updated === 1) {
                DB::table('users')
                    ->where('id', $studentId)
                    ->update([
                        'mission_points' => DB::raw('COALESCE(mission_points, 0) + ' . (int) $mission->reward_points),
                        'updated_at' => $now,
                    ]);
                return true;
            }
            return false;
        });

        if (!$claimed) {
            return response()->json(['success' => false, 'message' => 'Mission reward was already claimed.'], 409);
        }

        $missionPoints = (int) DB::table('users')->where('id', $studentId)->value('mission_points');
        return response()->json([
            'success' => true,
            'mission_points' => $missionPoints,
            'message' => 'Mission reward claimed.',
        ]);
    }

    public function redeemExamCode(Request $request)
    {
        if (session('user_role') !== 'student' || !session('user_id')) {
            return response()->json(['success' => false, 'message' => 'Please log in as a student to access an exam.'], 403);
        }

        if ($request->has('subject')) {
            $request->merge([
                'subject' => strtolower(trim((string) $request->input('subject'))),
            ]);
        }
        $validated = $request->validate([
            'code' => 'required|string|regex:/^\d{8}$/',
            'subject' => 'sometimes|in:english,math,science',
            'quarter' => 'sometimes|integer|between:1,4',
            'sequence_number' => 'sometimes|integer|min:1',
        ]);
        $appKey = (string) config('app.key');
        if ($appKey === '') {
            Log::error('Exam code validation is unavailable because the application key is not configured.');
            return response()->json(['success' => false, 'message' => 'Exam access is temporarily unavailable. Please contact your teacher.'], 500);
        }

        $codeHash = hash_hmac('sha256', 'exam:' . $validated['code'], $appKey);
        $exam = DB::table('exam_access_codes')
            ->join('classes', 'exam_access_codes.class_id', '=', 'classes.id')
            ->where('exam_access_codes.code_hash', $codeHash)
            ->whereColumn('classes.teacher_id', 'exam_access_codes.teacher_id')
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('questions')
                    ->whereColumn('questions.class_id', 'exam_access_codes.class_id')
                    ->whereColumn('questions.subject', 'exam_access_codes.subject')
                    ->where('questions.type', 'exam')
                    ->whereColumn('questions.quarter', 'exam_access_codes.quarter')
                    ->whereColumn('questions.sequence_number', 'exam_access_codes.sequence_number')
                    ->whereNull('questions.archived_at');
            })
            ->first([
                'exam_access_codes.class_id',
                'exam_access_codes.subject',
                'exam_access_codes.quarter',
                'exam_access_codes.sequence_number',
            ]);

        if (!$exam) {
            return response()->json(['success' => false, 'message' => 'That exam code is invalid or the exam is unavailable.'], 422);
        }

        if (
            (isset($validated['subject']) && $validated['subject'] !== strtolower(trim((string) $exam->subject)))
            || (isset($validated['quarter']) && (int) $validated['quarter'] !== (int) $exam->quarter)
            || (isset($validated['sequence_number']) && (int) $validated['sequence_number'] !== (int) $exam->sequence_number)
        ) {
            return response()->json(['success' => false, 'message' => 'That exam code is invalid or the exam is unavailable.'], 422);
        }

        $studentSection = DB::table('users')
            ->where('id', session('user_id'))
            ->where('role', 'student')
            ->value('section');
        $isEnrolled = $studentSection
            ? DB::table('classes')
                ->where('id', $exam->class_id)
                ->where('section', $studentSection)
                ->exists()
            : DB::table('class_students')
                ->where('class_id', $exam->class_id)
                ->where('student_id', session('user_id'))
                ->exists();
        if (!$isEnrolled) {
            return response()->json(['success' => false, 'message' => 'That exam code is invalid or the exam is unavailable.'], 422);
        }

        session([
            'exam_access' => [
                'class_id' => (int) $exam->class_id,
                'subject' => strtolower(trim((string) $exam->subject)),
                'quarter' => (int) $exam->quarter,
                'sequence_number' => (int) $exam->sequence_number,
            ],
        ]);

        return response()->json([
            'success' => true,
            'redirect_url' => route('gameplay', ['uid' => session('user_id')]),
            'exam' => [
                'class_id' => (int) $exam->class_id,
                'subject' => strtolower(trim((string) $exam->subject)),
                'quarter' => (int) $exam->quarter,
                'sequence_number' => (int) $exam->sequence_number,
            ],
        ]);
    }

    public function redeemQuizBeeCode(Request $request)
    {
        if (session('user_role') !== 'student' || !session('user_id')) {
            return response()->json(['success' => false, 'message' => 'Please log in as a student to use QuizBee.'], 403);
        }

        if (!Schema::hasTable('quizbee_attempts') || !Schema::hasTable('quizbee_attempt_questions')) {
            Log::error('QuizBee access is unavailable because its history tables have not been migrated.');
            return response()->json([
                'success' => false,
                'message' => 'QuizBee is temporarily unavailable while the site is being updated. Please try again later.',
            ], 503);
        }

        $validated = $request->validate([
            'code' => 'required|string|regex:/^\d{6}$/',
        ]);

        $appKey = (string) config('app.key');
        if ($appKey === '') {
            Log::error('QuizBee code validation is unavailable because the application key is not configured.');
            return response()->json(['success' => false, 'message' => 'QuizBee access is temporarily unavailable. Please contact your teacher.'], 500);
        }

        $codeHash = hash_hmac('sha256', $validated['code'], $appKey);
        $now = now();

        $accessCode = DB::transaction(function () use ($codeHash, $now) {
            $accessCode = DB::table('quizbee_access_codes')
                ->where('code_hash', $codeHash)
                ->where('student_id', session('user_id'))
                ->whereNull('redeemed_at')
                ->where('expires_at', '>', $now)
                ->lockForUpdate()
                ->first();

            if (!$accessCode) {
                return null;
            }

            $updated = DB::table('quizbee_access_codes')
                ->where('id', $accessCode->id)
                ->whereNull('redeemed_at')
                ->where('expires_at', '>', $now)
                ->update(['redeemed_at' => $now, 'updated_at' => $now]);

            return $updated === 1 ? $accessCode : null;
        });

        if (!$accessCode) {
            return response()->json(['success' => false, 'message' => 'That code is invalid, expired, already used, or was issued to another student.'], 422);
        }

        $student = DB::table('users')
            ->where('id', session('user_id'))
            ->where('role', 'student')
            ->first(['id', 'first_name', 'last_name', 'email']);

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Your student account could not be verified. Please log in again.'], 403);
        }

        $attemptId = (string) Str::uuid();
        DB::table('quizbee_attempts')->insert([
            'id' => $attemptId,
            'student_id' => $student->id,
            'started_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        session([
            'quizbee_access_until' => $accessCode->expires_at,
            'quizbee_access_student_id' => $student->id,
            'quizbee_attempt_id' => $attemptId,
        ]);

        return response()->json([
            'success' => true,
            'redirect_url' => route('gameplay', [
                'mode' => 'quizbee',
                'uid' => $student->id,
                'email' => $student->email,
                'fn' => $student->first_name,
                'ln' => $student->last_name,
            ]),
        ]);
    }
}
