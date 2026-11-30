<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AdminTeacherController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\StudentController;

// ─── AUTH ──────────────────────────────────────────────────────────
Route::get('/',      [AuthController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'index'])->name('login.page');

Route::post('/login',           [AuthController::class, 'login'])->name('login');
Route::post('/register',        [AuthController::class, 'register'])->name('register');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgotPassword');
Route::post('/reset-password',  [AuthController::class, 'resetPassword'])->name('resetPassword');
Route::get('/logout',           [AuthController::class, 'logout'])->name('logout');

// ─── GAMEPLAY ──────────────────────────────────────────────────────
Route::get('/gameplay', function (\Illuminate\Http\Request $request) {
    if (!session('user_id')) return redirect('/');

    $isQuizbee = $request->query('mode') === 'quizbee';

    if ($isQuizbee) {
        $accessExpiresAt = session('quizbee_access_until');
        if (
            session('user_role') !== 'student'
            || session('quizbee_access_student_id') != session('user_id')
            || !$accessExpiresAt
            || now()->gte(\Illuminate\Support\Carbon::parse($accessExpiresAt))
        ) {
            return redirect()->route('student.dashboard');
        }
    }

    return view('gameplay', [
        'unityBuildDirectory' => $isQuizbee ? 'unitygameQuizbee' : 'unitygame',
        'unityBuildName' => $isQuizbee ? 'unitygameQuizbee' : 'unityFinal',
        'missionPoints' => session('user_role') === 'student' && Schema::hasColumn('users', 'mission_points')
            ? (int) DB::table('users')->where('id', session('user_id'))->value('mission_points')
            : 0,
    ]);
})->name('gameplay');

// ─── STUDENT DASHBOARD ─────────────────────────────────────────────
Route::get('/student/dashboard', [\App\Http\Controllers\StudentController::class, 'index'])->name('student.dashboard');
Route::post('/student/notes/{noteId}/read', [\App\Http\Controllers\StudentController::class, 'markNoteRead'])
    ->whereNumber('noteId')
    ->name('student.notes.read');
Route::post('/student/notes/read-all', [\App\Http\Controllers\StudentController::class, 'markAllNotesRead'])
    ->name('student.notes.read-all');
Route::post('/student/missions/{missionKey}/claim', [\App\Http\Controllers\StudentController::class, 'claimMission'])
    ->whereIn('missionKey', ['daily_login', 'login_streak', 'play_match', 'win_match', 'win_streak'])
    ->name('student.missions.claim');
Route::post('/backend/redeem_quizbee_code.php', [\App\Http\Controllers\StudentController::class, 'redeemQuizBeeCode'])
    ->middleware('throttle:5,1')
    ->name('student.quizbee.redeem');
Route::get('/student/general-knowledge', [\App\Http\Controllers\GeneralKnowledgeController::class, 'index'])->name('general.knowledge.play');

// ─── ADMIN DASHBOARD ───────────────────────────────────────────────
Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

// ─── ADMIN AJAX ENDPOINTS ──────────────────────────────────────────
Route::get('/backend/admin/get_student_grades/{id}', [AdminController::class, 'getStudentGrades']);
Route::post('/backend/admin/update_student',         [AdminController::class, 'updateStudent']);
Route::post('/backend/admin/delete_student',         [AdminController::class, 'deleteStudent'])->name('admin.delete_student');
Route::post('/backend/admin/delete_teacher',         [AdminTeacherController::class, 'delete'])->name('admin.delete_teacher');
Route::post('/backend/admin/register_teacher',       [AdminController::class, 'registerTeacher'])->name('admin.register_teacher');
Route::post('/backend/admin/assign_teacher_section', [AdminController::class, 'assignSectionToTeacher'])->name('admin.assign_teacher_section');
Route::post('/backend/admin/add_section',            [AdminController::class, 'addSection'])->name('admin.add_section');
Route::post('/backend/admin/update_section',         [AdminController::class, 'updateSection'])->name('admin.update_section');
Route::post('/backend/admin/delete_section',         [AdminController::class, 'deleteSection'])->name('admin.delete_section');

// ─── TEACHER DASHBOARD ─────────────────────────────────────────────
Route::get('/teacher/dashboard', [TeacherController::class, 'index'])->name('teacher.dashboard');
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard.index');

// ─── TEACHER AJAX ENDPOINTS ────────────────────────────────────────
Route::post('/backend/delete_class.php',       [TeacherController::class, 'deleteClass']);
Route::post('/backend/delete_question.php',    [TeacherController::class, 'deleteSubmittedQuestion']);
Route::post('/backend/delete_question_set.php', [TeacherController::class, 'deleteSubmittedQuestionSet']);
Route::post('/backend/archive_question.php', [TeacherController::class, 'deleteSubmittedQuestion']);
Route::post('/backend/archive_question_set.php', [TeacherController::class, 'deleteSubmittedQuestionSet']);
Route::post('/backend/restore_question.php', [TeacherController::class, 'restoreSubmittedQuestion']);
Route::post('/backend/restore_question_set.php', [TeacherController::class, 'restoreSubmittedQuestionSet']);
Route::post('/backend/update_question_tags.php', [TeacherController::class, 'updateQuestionTags']);
Route::post('/backend/update_submitted_question.php', [TeacherController::class, 'updateSubmittedQuestion']);
Route::post('/backend/save_questions.php',     [TeacherController::class, 'saveQuestions']);
Route::post('/backend/get_exam_codes', [TeacherController::class, 'getExamCodes'])->name('teacher.exam-codes');
Route::get('/backend/get_assessment_timer', [TeacherController::class, 'getAssessmentTimer']);
Route::post('/backend/save_assessment_timer', [TeacherController::class, 'saveAssessmentTimer']);
Route::post('/backend/bulk_upload_questions.php', [TeacherController::class, 'bulkUploadQuestions'])
    ->middleware('throttle:10,1')
    ->name('teacher.questions.bulk-upload');
Route::post('/backend/save_student_note.php',  [TeacherController::class, 'saveStudentNote']);
Route::post('/backend/issue_quizbee_code.php', [TeacherController::class, 'issueQuizBeeCode']);
Route::get('/backend/game_csrf_token', function () {
    if (session('user_role') !== 'student' || !session('user_id')) {
        return response()->json(['success' => false, 'message' => 'Please log in as a student to access an exam.'], 403);
    }

    return response()->json([
        'success' => true,
        'token' => csrf_token(),
    ]);
})->middleware('throttle:60,1')->name('gameplay.csrf-token');
Route::post('/backend/redeem_exam_code', [\App\Http\Controllers\StudentController::class, 'redeemExamCode'])
    ->middleware('throttle:30,1')
    ->name('student.exam-code.redeem');
Route::get('/backend/get_students.php',        [TeacherController::class, 'getStudents']);
Route::get('/backend/get_student_scores.php',  [TeacherController::class, 'getStudentScores']);
Route::post('/backend/save_manual_grade.php', [TeacherController::class, 'saveManualGrade']);
Route::get('/backend/get_student_analytics.php',  [TeacherController::class, 'getStudentAnalytics']);
Route::get('/backend/get_class_students.php',  [TeacherController::class, 'getClassStudents']);
Route::post('/backend/email_parent_low_grade.php', [TeacherController::class, 'emailParentLowGrade'])
    ->middleware('throttle:10,1')
    ->name('teacher.parent-low-grade.email');

// ─── UNITY GAME API ────────────────────────────────────────────────
// Called by Unity's QuizManager to fetch a question from the DB.
// GET /api/get_question?class_id=3&subject=english&type=quiz&quarter=1&answered=1,2,5
Route::any('/api/get_question', [TeacherController::class, 'getQuestion'])->name('api.getQuestion');
Route::any('/backend/get_question.php', [TeacherController::class, 'getQuestion']);
Route::post('/api/assessment/record-answer', [StudentController::class, 'recordAssessmentAnswer'])
    ->name('api.assessment.record-answer');
Route::post('/assessment/record-answer', [StudentController::class, 'recordAssessmentAnswer'])
    ->name('assessment.record-answer');
Route::post('/api/quizbee/record-answer', [StudentController::class, 'recordQuizbeeAnswer'])
    ->name('api.quizbee.record-answer');
Route::get('/backend/get_quiz_numbers.php', [TeacherController::class, 'getQuizNumbers'])
    ->name('api.getQuizNumbers');

// Unity mixed-game question pool: random Quiz/Exam questions across the student's subjects.
// The answered parameter contains question IDs already used in the current game.
Route::any('/backend/generate_ai_question.php', [\App\Http\Controllers\GeneralKnowledgeController::class, 'generateAiQuestion']);
Route::any('/api/generate_ai_question',         [\App\Http\Controllers\GeneralKnowledgeController::class, 'generateAiQuestion']);
