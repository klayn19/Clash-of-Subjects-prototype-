<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use App\Mail\QuizbeeSessionSummary;
use Tests\TestCase;

class StudentScoreDashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('lrn')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('role');
            $table->string('section')->nullable();
            $table->unsignedInteger('multiplayer_wins')->default(0);
            $table->timestamps();
        });

        Schema::create('multiplayer_match_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->string('result', 4);
            $table->timestamps();
        });

        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('section')->nullable();
            $table->unsignedBigInteger('teacher_id');
            $table->timestamps();
        });

        Schema::create('class_students', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('student_id');
            $table->timestamps();
        });

        Schema::create('student_scores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('class_id')->nullable();
            $table->string('subject');
            $table->string('type');
            $table->integer('quarter');
            $table->integer('sequence_number');
            $table->integer('correct');
            $table->integer('total');
            $table->decimal('percent', 5, 2);
            $table->timestamps();
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id')->nullable();
            $table->string('subject');
            $table->string('type');
            $table->integer('quarter');
            $table->integer('sequence_number');
            $table->text('question');
            $table->string('choice_a');
            $table->string('choice_b');
            $table->string('choice_c');
            $table->string('choice_d');
            $table->string('answer');
            $table->text('explanation')->nullable();
            $table->string('topic', 150)->nullable();
            $table->string('learning_competency', 500)->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });

        Schema::create('quizbee_attempts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedBigInteger('student_id');
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('email_sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('quizbee_attempt_questions', function (Blueprint $table) {
            $table->id();
            $table->uuid('attempt_id');
            $table->unsignedBigInteger('question_id');
            $table->string('subject', 100);
            $table->text('question');
            $table->string('correct_answer_key', 20);
            $table->text('correct_answer_text');
            $table->string('student_answer_key', 20)->nullable();
            $table->text('student_answer_text')->nullable();
            $table->boolean('is_correct')->nullable();
            $table->timestamp('answered_at')->nullable();
            $table->timestamps();
            $table->unique(['attempt_id', 'question_id']);
        });

        Schema::create('student_notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('teacher_id');
            $table->text('note');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('student_notes');
        Schema::dropIfExists('quizbee_attempt_questions');
        Schema::dropIfExists('quizbee_attempts');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('student_scores');
        Schema::dropIfExists('class_students');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_gameplay_quiz_and_exam_scores_are_saved_to_the_logged_in_students_dashboard(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Student',
            'last_name' => 'One',
            'email' => 'student@example.test',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $anotherStudentId = DB::table('users')->insertGetId([
            'first_name' => 'Student',
            'last_name' => 'Two',
            'email' => 'other@example.test',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
            'user_name' => 'Student One',
            'exam_access' => [
                'class_id' => 1,
                'subject' => 'science',
                'quarter' => 2,
                'sequence_number' => 1,
            ],
        ])->postJson('/api/save_score', [
            'subject' => 'math',
            'type' => 'quiz',
            'correct' => 8,
            'total' => 10,
        ])->assertOk()->assertJsonPath('success', true);

        $this->postJson('/api/save_score', [
            'subject' => 'math',
            'type' => 'quizbee',
            'quarter' => 4,
            'sequence_number' => 1,
            'correct' => 6,
            'total' => 10,
        ])->assertOk()->assertJsonPath('success', true);

        $this->postJson('/api/save_score', [
            'student_id' => $anotherStudentId,
            'class_id' => 1,
            'subject' => 'science',
            'type' => 'exam',
            'quarter' => 2,
            'sequence_number' => 1,
            'correct' => 9,
            'total' => 10,
        ])->assertOk()->assertJsonPath('success', true);

        $this->postJson('/api/save_score', [
            'subject' => 'math',
            'type' => 'assessment',
            'quarter' => 3,
            'sequence_number' => 1,
            'correct' => 7,
            'total' => 10,
        ])->assertOk()->assertJsonPath('success', true);

        $this->assertDatabaseHas('student_scores', [
            'student_id' => $studentId,
            'subject' => 'math',
            'type' => 'quiz',
            'quarter' => 1,
            'sequence_number' => 1,
            'percent' => 80,
        ]);
        $this->assertDatabaseHas('student_scores', [
            'student_id' => $studentId,
            'subject' => 'science',
            'type' => 'exam',
            'percent' => 90,
        ]);
        $this->assertDatabaseMissing('student_scores', [
            'student_id' => $studentId,
            'type' => 'quizbee',
        ]);
        $this->assertDatabaseMissing('student_scores', [
            'student_id' => $anotherStudentId,
        ]);
        DB::table('student_scores')->insert([
            'student_id' => $studentId,
            'subject' => 'math',
            'type' => 'quizbee',
            'quarter' => 3,
            'sequence_number' => 1,
            'correct' => 7,
            'total' => 10,
            'percent' => 70,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->get('/student/dashboard')
            ->assertOk()
            ->assertSee('/gameplay?uid=' . $studentId, false)
            ->assertSee('MATH')
            ->assertSee('QUIZ')
            ->assertSee('8/10')
            ->assertSee('SCIENCE')
            ->assertSee('EXAM')
            ->assertSee('9/10')
            ->assertDontSee('7/10')
            ->assertDontSee('70%');
    }

    public function test_exam_scores_cannot_be_submitted_without_redeeming_an_exam_code(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Locked',
            'last_name' => 'Student',
            'email' => 'locked.exam@example.test',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->postJson('/api/save_score', [
            'class_id' => 1,
            'subject' => 'math',
            'type' => 'exam',
            'quarter' => 1,
            'sequence_number' => 1,
            'correct' => 8,
            'total' => 10,
        ])->assertForbidden();

        $this->assertDatabaseCount('student_scores', 0);
    }

    public function test_student_account_menu_displays_the_logged_in_students_section_and_lrn(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'lrn' => '001234567890',
            'first_name' => 'Profile',
            'last_name' => 'Student',
            'email' => 'profile.student@example.test',
            'role' => 'student',
            'section' => 'Grade 7 - Rizal',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
            'user_name' => 'Profile Student',
        ])->get('/student/dashboard')
            ->assertOk()
            ->assertSee('id="examAccessDialog"', false)
            ->assertSee('ENTER EXAM CODE')
            ->assertSee('>Section</span>', false)
            ->assertSee('>Grade 7 - Rizal</strong>', false)
            ->assertSee('>LRN</span>', false)
            ->assertSee('>001234567890</strong>', false);
    }

    public function test_dashboard_paginates_grades_and_teacher_messages_independently(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Student',
            'last_name' => 'One',
            'email' => 'student@example.test',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $teacherId = DB::table('users')->insertGetId([
            'first_name' => 'Teacher',
            'last_name' => 'One',
            'email' => 'teacher@example.test',
            'role' => 'teacher',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        for ($sequence = 1; $sequence <= 16; $sequence++) {
            DB::table('student_scores')->insert([
                'student_id' => $studentId,
                'subject' => 'math',
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => $sequence,
                'correct' => 8,
                'total' => 10,
                'percent' => 80,
                'created_at' => now()->subMinutes($sequence),
                'updated_at' => now()->subMinutes($sequence),
            ]);
        }

        for ($message = 1; $message <= 11; $message++) {
            DB::table('student_notes')->insert([
                'student_id' => $studentId,
                'teacher_id' => $teacherId,
                'note' => 'Teacher message ' . $message,
                'created_at' => now()->subMinutes($message),
                'updated_at' => now()->subMinutes($message),
            ]);
        }

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
            'user_name' => 'Student One',
        ])->get('/student/dashboard?grades_page=1')
            ->assertOk()
            ->assertSee('Showing 1–15 of 16 grades')
            ->assertSee('Page 1 of 2')
            ->assertSee('Q1 / #1</td>', false)
            ->assertDontSee('Q1 / #16</td>', false);

        $this->get('/student/dashboard?grades_page=2&notes_page=2&section=notes')
            ->assertOk()
            ->assertSee('Q1 / #16</td>', false)
            ->assertSee('Showing 11–11 of 11 messages')
            ->assertSee('Teacher message 11</div>', false)
            ->assertDontSee('Teacher message 8')
            ->assertSee('<section id="section-notes" class="section active">', false);
    }

    public function test_dashboard_shows_quiz_and_exam_score_improvement_for_the_selected_subject(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Student',
            'last_name' => 'Progress',
            'email' => 'student.progress@example.test',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ([
            ['math', 'quiz', 40, now()->subDays(2)],
            ['math', 'exam', 65, now()->subDay()],
            ['english', 'quiz', 95, now()],
            ['math', 'grade', 100, now()],
        ] as [$subject, $type, $percent, $createdAt]) {
            DB::table('student_scores')->insert([
                'student_id' => $studentId,
                'subject' => $subject,
                'type' => $type,
                'quarter' => 1,
                'sequence_number' => 1,
                'correct' => $percent,
                'total' => 100,
                'percent' => $percent,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
            'user_name' => 'Student Progress',
        ])->get('/student/dashboard?trend_subject=math')
            ->assertOk()
            ->assertSee('MATH quiz and exam score trend')
            ->assertSee('Improved by 25.00 percentage points')
            ->assertSee('QUIZ ·', false)
            ->assertSee('EXAM ·', false)
            ->assertDontSee('ENGLISH quiz and exam score trend')
            ->assertSee('<polyline class="score-trend-line"', false);

        $this->get('/student/dashboard?trend_subject=english')
            ->assertOk()
            ->assertSee('Need another result to show your progress')
            ->assertSee('ENGLISH quiz and exam score trend')
            ->assertDontSee('Improved by');
    }

    public function test_student_can_filter_grades_by_subject_and_type_while_paging(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Student',
            'last_name' => 'Filter',
            'email' => 'student.filter@example.test',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        for ($sequence = 1; $sequence <= 16; $sequence++) {
            DB::table('student_scores')->insert([
                'student_id' => $studentId,
                'subject' => 'math',
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => $sequence,
                'correct' => 8,
                'total' => 10,
                'percent' => 80,
                'created_at' => now()->subMinutes($sequence),
                'updated_at' => now()->subMinutes($sequence),
            ]);
        }

        foreach ([['math', 'exam', 99], ['english', 'quiz', 100]] as [$subject, $type, $sequence]) {
            DB::table('student_scores')->insert([
                'student_id' => $studentId,
                'subject' => $subject,
                'type' => $type,
                'quarter' => 1,
                'sequence_number' => $sequence,
                'correct' => 9,
                'total' => 10,
                'percent' => 90,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
            'user_name' => 'Student Filter',
        ])->get('/student/dashboard?subject=math&type=quiz&grades_page=2')
            ->assertOk()
            ->assertSee('Showing 16–16 of 16 grades')
            ->assertSee('Q1 / #16</td>', false)
            ->assertDontSee('Q1 / #99</td>', false)
            ->assertDontSee('ENGLISH</td>', false)
            ->assertSee('subject=math&amp;type=quiz', false)
            ->assertSee('<option value="math" selected>MATH</option>', false)
            ->assertSee('<option value="quiz" selected>QUIZ</option>', false);
    }

    public function test_high_score_endpoint_accepts_student_id_for_stateless_gameplay_requests(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'High',
            'last_name' => 'Scorer',
            'email' => 'high.scorer@example.test',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('student_scores')->insert([
            'student_id' => $studentId,
            'subject' => 'english',
            'type' => 'quiz',
            'quarter' => 1,
            'sequence_number' => 1,
            'correct' => 8,
            'total' => 10,
            'percent' => 80,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->getJson('/api/student_high_score?student_id=' . $studentId . '&subject=english')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('highest_correct', 8)
            ->assertJsonPath('highest_percent', 80)
            ->assertJsonPath('total_attempts', 1);
    }

    public function test_quizbee_answers_are_saved_to_history_and_emailed_without_becoming_a_grade(): void
    {
        Mail::fake();

        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Bee',
            'last_name' => 'Student',
            'email' => 'bee@example.test',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $questionId = DB::table('questions')->insertGetId([
            'subject' => 'math',
            'type' => 'quizbee',
            'quarter' => 1,
            'sequence_number' => 1,
            'question' => 'What is 2 + 2?',
            'choice_a' => '3',
            'choice_b' => '4',
            'choice_c' => '5',
            'choice_d' => '6',
            'answer' => 'B',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $attemptId = (string) \Illuminate\Support\Str::uuid();
        DB::table('quizbee_attempts')->insert([
            'id' => $attemptId,
            'student_id' => $studentId,
            'started_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
            'quizbee_access_student_id' => $studentId,
            'quizbee_access_until' => now()->addMinutes(30),
            'quizbee_attempt_id' => $attemptId,
        ]);

        $this->getJson('/api/get_question?subject=math&type=assessment&mode=quizbee&quarter=1&sequence_number=1')
            ->assertOk()
            ->assertJsonPath('id', $questionId);

        $this->postJson('/api/quizbee/record-answer', [
            'question_id' => $questionId,
            'selected_key' => 'A',
        ])->assertOk()->assertJsonPath('success', true);

        $this->postJson('/api/save_score', [
            'subject' => 'math',
            'type' => 'assessment',
            'correct' => 1,
            'total' => 1,
        ])->assertOk()->assertJsonPath('success', true);

        $this->assertDatabaseHas('quizbee_attempt_questions', [
            'attempt_id' => $attemptId,
            'question_id' => $questionId,
            'correct_answer_key' => 'B',
            'correct_answer_text' => '4',
            'student_answer_key' => 'A',
            'student_answer_text' => '3',
            'is_correct' => false,
        ]);
        $this->assertNotNull(DB::table('quizbee_attempt_questions')
            ->where('attempt_id', $attemptId)
            ->where('question_id', $questionId)
            ->value('answered_at'));
        $this->assertDatabaseHas('quizbee_attempts', [
            'id' => $attemptId,
        ]);
        $this->assertNotNull(DB::table('quizbee_attempts')->where('id', $attemptId)->value('email_sent_at'));
        $this->assertDatabaseMissing('student_scores', [
            'student_id' => $studentId,
            'type' => 'quizbee',
        ]);
        Mail::assertSent(QuizbeeSessionSummary::class, function (QuizbeeSessionSummary $mail): bool {
            return $mail->studentName === 'Bee Student'
                && count($mail->answers) === 1
                && $mail->answers[0]->question === 'What is 2 + 2?'
                && $mail->answers[0]->student_answer_text === '3'
                && !(bool) $mail->answers[0]->is_correct
                && $mail->answers[0]->correct_answer_text === '4';
        });

        $this->get('/student/dashboard')
            ->assertOk()
            ->assertSee('QUIZBEE HISTORY')
            ->assertSee('What is 2 + 2?')
            ->assertSee('Your answer (incorrect) (A):')
            ->assertSee('3')
            ->assertSee('Correct answer (B):')
            ->assertSee('4');
    }

    public function test_student_dashboard_remains_available_before_quizbee_history_migration(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Pending',
            'last_name' => 'Migration',
            'email' => 'pending@example.test',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Schema::dropIfExists('quizbee_attempt_questions');
        Schema::dropIfExists('quizbee_attempts');

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->get('/student/dashboard')
            ->assertOk()
            ->assertSee('Quizbee history is temporarily unavailable');
    }

    public function test_multiplayer_wins_increment_for_the_logged_in_student_and_return_badge_tier(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Winner',
            'last_name' => 'Student',
            'email' => 'winner@example.test',
            'role' => 'student',
            'multiplayer_wins' => 9,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->postJson('/api/multiplayer/victory')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('wins', 10)
            ->assertJsonPath('tier', 'bronze');

        $this->assertDatabaseHas('users', [
            'id' => $studentId,
            'multiplayer_wins' => 10,
        ]);

        for ($wins = 11; $wins <= 15; $wins++) {
            $this->postJson('/api/multiplayer/victory')
                ->assertOk()
                ->assertJsonPath('wins', $wins)
                ->assertJsonPath('tier', $wins >= 15 ? 'silver' : 'bronze');
        }

        for ($wins = 16; $wins <= 20; $wins++) {
            $this->postJson('/api/multiplayer/victory')
                ->assertOk()
                ->assertJsonPath('wins', $wins)
                ->assertJsonPath('tier', $wins >= 20 ? 'gold' : 'silver');
        }

        $this->assertDatabaseCount('multiplayer_match_history', 11);
        $this->assertDatabaseHas('multiplayer_match_history', [
            'student_id' => $studentId,
            'result' => 'win',
        ]);
    }

    public function test_multiplayer_victory_requires_a_student_session(): void
    {
        $this->postJson('/api/multiplayer/victory')
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    public function test_multiplayer_loss_deducts_one_point_without_going_below_zero_and_is_saved_to_history(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Losing',
            'last_name' => 'Student',
            'email' => 'losing@example.test',
            'role' => 'student',
            'multiplayer_wins' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->postJson('/api/multiplayer/loss')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('wins', 0)
            ->assertJsonPath('points', 0);

        $this->postJson('/api/multiplayer/loss')
            ->assertOk()
            ->assertJsonPath('wins', 0);

        $this->assertDatabaseHas('users', [
            'id' => $studentId,
            'multiplayer_wins' => 0,
        ]);
        $this->assertDatabaseCount('multiplayer_match_history', 2);
        $this->assertDatabaseHas('multiplayer_match_history', [
            'student_id' => $studentId,
            'result' => 'loss',
        ]);
    }

    public function test_dashboard_shows_recent_multiplayer_results_and_no_subject_personal_best_panel(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'History',
            'last_name' => 'Student',
            'email' => 'history@example.test',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('multiplayer_match_history')->insert([
            [
                'student_id' => $studentId,
                'result' => 'win',
                'created_at' => now()->subMinute(),
                'updated_at' => now()->subMinute(),
            ],
            [
                'student_id' => $studentId,
                'result' => 'loss',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->get('/student/dashboard')
            ->assertOk()
            ->assertSee('Your match history')
            ->assertSee('2 TOTAL MATCHES')
            ->assertSee('VICTORY')
            ->assertSee('DEFEAT')
            ->assertSee('MATCH 02')
            ->assertSee('MATCH 01')
            ->assertSeeInOrder(['GAME MODES', 'MULTIPLAYER REWARD', 'MY GRADES'])
            ->assertDontSee('SUBJECT PERSONAL BESTS');
    }

    public function test_dashboard_displays_multiplayer_match_dates_in_philippine_time(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Timezone',
            'last_name' => 'Student',
            'email' => 'timezone@example.test',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('multiplayer_match_history')->insert([
            'student_id' => $studentId,
            'result' => 'win',
            'created_at' => '2026-11-27 16:00:00',
            'updated_at' => '2026-11-27 16:00:00',
        ]);

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->get('/student/dashboard')
            ->assertOk()
            ->assertSee('Nov 28, 2026')
            ->assertSee('12:00 AM')
            ->assertSee('2026-11-28T00:00:00+08:00');
    }

    public function test_dashboard_paginates_multiplayer_history_five_matches_at_a_time(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Paged',
            'last_name' => 'Student',
            'email' => 'paged@example.test',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        foreach (range(1, 7) as $match) {
            DB::table('multiplayer_match_history')->insert([
                'student_id' => $studentId,
                'result' => $match % 2 === 0 ? 'win' : 'loss',
                'created_at' => now()->subMinutes($match),
                'updated_at' => now()->subMinutes($match),
            ]);
        }

        $pageOne = $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->get('/student/dashboard')
            ->assertOk();
        $pageOne
            ->assertSee('Showing 1–5 of 7 matches')
            ->assertSee('Page 1 of 2')
            ->assertSee('MATCH 07')
            ->assertSee('MATCH 03')
            ->assertDontSee('MATCH 02')
            ->assertSee('matches_page=2');
        $this->assertSame(5, substr_count($pageOne->getContent(), '<li class="multiplayer-history-entry '));

        $pageTwo = $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->get('/student/dashboard?matches_page=2')
            ->assertOk();
        $pageTwo
            ->assertSee('Showing 6–7 of 7 matches')
            ->assertSee('Page 2 of 2')
            ->assertSee('MATCH 02')
            ->assertSee('MATCH 01')
            ->assertDontSee('MATCH 03')
            ->assertSee('matches_page=1');
        $this->assertSame(2, substr_count($pageTwo->getContent(), '<li class="multiplayer-history-entry '));
    }

    public function test_dashboard_explains_when_trophy_points_have_no_match_details(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Legacy',
            'last_name' => 'Student',
            'email' => 'legacy@example.test',
            'role' => 'student',
            'multiplayer_wins' => 4,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->get('/student/dashboard')
            ->assertOk()
            ->assertSee('Your trophy points were saved without individual match details');
    }

    public function test_dashboard_displays_the_multiplayer_trophy_tier_from_saved_wins(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Badge',
            'last_name' => 'Student',
            'email' => 'badge@example.test',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
            'user_name' => 'Badge',
        ]);

        foreach ([0 => 'unranked', 10 => 'bronze', 15 => 'silver', 20 => 'gold'] as $wins => $tier) {
            DB::table('users')->where('id', $studentId)->update(['multiplayer_wins' => $wins]);
            $this->get('/student/dashboard')
                ->assertOk()
                ->assertSee('reward-card tier-' . $tier, false);
        }
    }
}
