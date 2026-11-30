<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use App\Mail\TeacherWelcome;
use Tests\TestCase;

class TeacherSectionClassTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('lrn')->nullable()->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->integer('age')->nullable();
            $table->string('email')->unique();
            $table->string('parent_email')->nullable();
            $table->string('password');
            $table->string('role');
            $table->string('section')->nullable();
            $table->string('subject')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });

        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('enrollment_code', 6)->nullable()->unique();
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

        Schema::create('student_rosters', function (Blueprint $table) {
            $table->id();
            $table->string('lrn', 12)->unique();
            $table->unsignedBigInteger('section_id');
            $table->timestamps();
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id')->nullable();
            $table->string('subject');
            $table->string('type');
            $table->integer('quarter')->default(1);
            $table->integer('sequence_number')->default(1);
            $table->text('question');
            $table->string('choice_a');
            $table->string('choice_b');
            $table->string('choice_c');
            $table->string('choice_d');
            $table->string('answer');
            $table->string('topic', 150)->nullable();
            $table->string('learning_competency', 500)->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
        });

        Schema::create('assessment_timer_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id');
            $table->string('subject', 100);
            $table->string('type', 10);
            $table->unsignedTinyInteger('quarter');
            $table->unsignedInteger('sequence_number');
            $table->unsignedSmallInteger('time_limit_minutes');
            $table->timestamps();
            $table->unique(['class_id', 'subject', 'type', 'quarter', 'sequence_number']);
        });

        Schema::create('exam_access_codes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('teacher_id');
            $table->unsignedBigInteger('class_id');
            $table->string('subject', 100);
            $table->unsignedTinyInteger('quarter');
            $table->unsignedInteger('sequence_number');
            $table->char('code_hash', 64)->unique();
            $table->text('code_encrypted');
            $table->timestamps();
            $table->unique(['class_id', 'subject', 'quarter', 'sequence_number']);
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
        });
        Schema::create('assessment_question_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('question_id');
            $table->string('type', 10);
            $table->unsignedTinyInteger('quarter');
            $table->unsignedInteger('sequence_number');
            $table->string('selected_key', 1)->nullable();
            $table->boolean('is_correct')->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'question_id']);
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('quizbee_attempt_questions');
        Schema::dropIfExists('quizbee_attempts');
        Schema::dropIfExists('assessment_question_answers');
        Schema::dropIfExists('exam_access_codes');
        Schema::dropIfExists('assessment_timer_settings');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('class_students');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('student_rosters');
        Schema::dropIfExists('sections');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_admin_assigns_multiple_sections_and_matching_students_are_added_automatically(): void
    {
        $sectionIds = [];
        foreach (['Grade 7 - Rizal', 'Grade 8 - Bonifacio'] as $sectionName) {
            $sectionIds[] = DB::table('sections')->insertGetId([
                'name' => $sectionName,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $teacherId = $this->createUser('teacher', null, 'teacher@example.test');
        $studentId = $this->createUser('student', 'Grade 7 - Rizal', 'student@example.test');
        $secondStudentId = $this->createUser('student', 'Grade 8 - Bonifacio', 'second@example.test');
        $otherStudentId = $this->createUser('student', 'Grade 9 - Jacinto', 'other@example.test');

        $response = $this->withSession([
            'user_id' => 999,
            'user_role' => 'admin',
        ])->postJson('/backend/admin/assign_teacher_section', [
            'teacher_id' => $teacherId,
            'section_ids' => $sectionIds,
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Selected sections assigned to teacher.');

        $classIds = $response->json('class_ids');
        $this->assertCount(2, $classIds);
        $firstClassId = DB::table('classes')->where('teacher_id', $teacherId)->where('section', 'Grade 7 - Rizal')->value('id');
        $secondClassId = DB::table('classes')->where('teacher_id', $teacherId)->where('section', 'Grade 8 - Bonifacio')->value('id');
        $this->assertDatabaseHas('classes', [
            'id' => $firstClassId,
            'name' => 'Grade 7 - Rizal',
            'section' => 'Grade 7 - Rizal',
            'teacher_id' => $teacherId,
        ]);
        $this->assertDatabaseHas('classes', [
            'id' => $secondClassId,
            'name' => 'Grade 8 - Bonifacio',
            'section' => 'Grade 8 - Bonifacio',
            'teacher_id' => $teacherId,
        ]);
        $this->assertDatabaseHas('class_students', ['class_id' => $firstClassId, 'student_id' => $studentId]);
        $this->assertDatabaseHas('class_students', ['class_id' => $secondClassId, 'student_id' => $secondStudentId]);
        $this->assertDatabaseMissing('class_students', [
            'class_id' => $firstClassId,
            'student_id' => $otherStudentId,
        ]);

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->get('/teacher/dashboard')
            ->assertOk()
            ->assertSee('Grade 7 - Rizal')
            ->assertSee('Grade 8 - Bonifacio')
            ->assertSee('1 student(s)')
            ->assertSee('id="examQuarter"', false)
            ->assertSee('id="examNumber"', false)
            ->assertSee('id="examCodeButton"', false)
            ->assertSee('id="modalExamCode"', false)
            ->assertSee('id="quizQuarter"', false)
            ->assertSee('id="quizNumber"', false)
            ->assertSee('id="submissionsTypeFilter"', false)
            ->assertSee('<option value="quiz">Quiz</option>', false)
            ->assertSee('<option value="exam">Exam</option>', false)
            ->assertSee('id="appDialogOverlay"', false)
            ->assertDontSee('confirm(', false)
            ->assertDontSee('alert(', false);

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->postJson('/backend/admin/assign_teacher_section', [
            'teacher_id' => $teacherId,
            'section_ids' => $sectionIds,
        ])->assertForbidden();

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->postJson('/backend/save_class.php', ['section_id' => $sectionIds[0]])
            ->assertNotFound();
    }

    public function test_new_student_registration_automatically_adds_student_to_existing_section_class(): void
    {
        $sectionName = 'Grade 8 - Bonifacio';
        DB::table('sections')->insertGetId([
            'name' => $sectionName,
            'enrollment_code' => '123456',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $teacherId = $this->createUser('teacher', null, 'teacher2@example.test');
        $classId = DB::table('classes')->insertGetId([
            'name' => $sectionName,
            'section' => $sectionName,
            'teacher_id' => $teacherId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->post('/register', [
            'lrn' => '123456789012',
            'section_code' => '123456',
            'first_name' => 'New',
            'last_name' => 'Student',
            'age' => 13,
            'email' => 'new.student@example.test',
            'parent_email' => 'guardian@example.test',
            'password' => 'CosPass1!',
            'confirm_password' => 'CosPass1!',
        ])->assertRedirect('/');

        $studentId = DB::table('users')->where('email', 'new.student@example.test')->value('id');
        $this->assertDatabaseHas('users', [
            'id' => $studentId,
            'parent_email' => 'guardian@example.test',
        ]);
        $this->assertDatabaseHas('class_students', [
            'class_id' => $classId,
            'student_id' => $studentId,
        ]);
    }

    public function test_admin_section_assignment_moves_student_to_their_section_class(): void
    {
        $oldSection = 'Grade 7 - Rizal';
        $newSection = 'Grade 8 - Bonifacio';
        foreach ([$oldSection, $newSection] as $sectionName) {
            DB::table('sections')->insert([
                'name' => $sectionName,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $adminId = $this->createUser('admin', null, 'admin@example.test');
        $teacherId = $this->createUser('teacher', null, 'teacher4@example.test');
        $studentId = $this->createUser('student', $oldSection, 'section.change@example.test');
        $oldClassId = $this->createClass($teacherId, $oldSection);
        $newClassId = $this->createClass($teacherId, $newSection);

        DB::table('class_students')->insert([
            'class_id' => $oldClassId,
            'student_id' => $studentId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $adminId,
            'user_role' => 'admin',
        ])->postJson('/backend/admin/update_student', [
            'student_id' => $studentId,
            'lrn' => null,
            'section' => $newSection,
            'parent_email' => 'guardian.updated@example.test',
        ])->assertOk()->assertJsonPath('success', true);

        $this->assertDatabaseHas('users', [
            'id' => $studentId,
            'parent_email' => 'guardian.updated@example.test',
        ]);
        $this->assertDatabaseMissing('class_students', [
            'class_id' => $oldClassId,
            'student_id' => $studentId,
        ]);
        $this->assertDatabaseHas('class_students', [
            'class_id' => $newClassId,
            'student_id' => $studentId,
        ]);
    }

    public function test_admin_registers_teacher_with_subject_and_teacher_dashboard_displays_it(): void
    {
        Mail::fake();
        $sectionId = DB::table('sections')->insertGetId([
            'name' => 'Grade 7 - Rizal',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession(['user_role' => 'admin'])
            ->post('/backend/admin/register_teacher', [
                'first_name' => 'Sam',
                'last_name' => 'Teacher',
                'email' => 'sam.teacher@example.test',
                'subject' => 'science',
                'section_ids' => [$sectionId],
                'password' => 'CosPass1!',
                'confirm_password' => 'CosPass1!',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Teacher account created successfully!');

        $teacherId = (int) DB::table('users')
            ->where('email', 'sam.teacher@example.test')
            ->value('id');
        $this->assertDatabaseHas('users', [
            'id' => $teacherId,
            'subject' => 'science',
        ]);
        $this->assertDatabaseHas('classes', [
            'teacher_id' => $teacherId,
            'section' => 'Grade 7 - Rizal',
        ]);
        Mail::assertSent(TeacherWelcome::class, function (TeacherWelcome $mail): bool {
            return $mail->hasTo('sam.teacher@example.test')
                && $mail->teacherName === 'Sam Teacher'
                && $mail->subjectName === 'Science';
        });

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
            'user_name' => 'Sam',
        ])->get('/teacher/dashboard')
            ->assertOk()
            ->assertSee('SUBJECT: SCIENCE')
            ->assertSee('id="assessmentSubject"', false)
            ->assertSee('<option value="science">Science</option>', false)
            ->assertDontSee('<option value="english">English</option>', false)
            ->assertSee('data-teacher-subject="science"', false)
            ->assertSee('id="submissionsPagination"', false)
            ->assertSee('id="noteSection"', false)
            ->assertSee('id="noteStudentSearch"', false)
            ->assertSee('id="classStudentSearch"', false);
    }

    public function test_teacher_can_review_their_quiz_exam_and_quizbee_questions_only(): void
    {
        $teacherId = $this->createUser('teacher', null, 'reviewer@example.test');
        $otherTeacherId = $this->createUser('teacher', null, 'other.reviewer@example.test');
        DB::table('users')->where('id', $teacherId)->update(['subject' => 'math']);
        DB::table('users')->where('id', $otherTeacherId)->update(['subject' => 'science']);
        $classId = $this->createClass($teacherId, 'Grade 7 - Rizal');
        $otherClassId = $this->createClass($otherTeacherId, 'Grade 8 - Bonifacio');

        foreach (['quiz', 'exam', 'quizbee', 'assessment'] as $type) {
            DB::table('questions')->insert([
                'class_id' => $classId,
                'subject' => 'math',
                'type' => $type,
                'quarter' => 2,
                'sequence_number' => 3,
                'question' => 'My submitted ' . $type . ' question',
                'choice_a' => 'Wrong option',
                'choice_b' => 'Correct option',
                'choice_c' => 'Another option',
                'choice_d' => 'Last option',
                'answer' => 'B',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        DB::table('questions')->insert([
            'class_id' => $classId,
            'subject' => 'science',
            'type' => 'quiz',
            'quarter' => 1,
            'sequence_number' => 1,
            'question' => 'My other-subject question',
            'choice_a' => 'A',
            'choice_b' => 'B',
            'choice_c' => 'C',
            'choice_d' => 'D',
            'answer' => 'A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('questions')->insert([
            'class_id' => $otherClassId,
            'subject' => 'science',
            'type' => 'quiz',
            'quarter' => 1,
            'sequence_number' => 1,
            'question' => 'Other teacher private question',
            'choice_a' => 'A',
            'choice_b' => 'B',
            'choice_c' => 'C',
            'choice_d' => 'D',
            'answer' => 'A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->get('/teacher/dashboard')
            ->assertOk()
            ->assertSee('MY SUBMITTED QUESTIONS')
            ->assertSee('QUESTION TYPE')
            ->assertSee('id="reviewQuestionSection"', false)
            ->assertSee('id="reviewQuestionQuarter"', false)
            ->assertSee('id="reviewQuestionNumber"', false)
            ->assertSee('QUIZ/EXAM NUMBER')
            ->assertSee('<option value="Grade 7 - Rizal">Grade 7 - Rizal</option>', false)
            ->assertSee('<option value="1">Quarter 1</option>', false)
            ->assertSee('id="submittedQuestionSets"', false)
            ->assertSee('data-question-type="quizbee"', false)
            ->assertSee('My submitted quiz question')
            ->assertSee('My submitted exam question')
            ->assertSee('My submitted quizbee question')
            ->assertSee('My submitted assessment question')
            ->assertSee('Correct answer')
            ->assertSee('EDIT QUESTION')
            ->assertDontSee('LEARNING COMPETENCY')
            ->assertDontSee('Curriculum competency')
            ->assertDontSee('My other-subject question')
            ->assertDontSee('Other teacher private question');
    }

    public function test_teacher_question_review_displays_exam_codes_on_active_exam_cards(): void
    {
        $teacherId = $this->createUser('teacher', null, 'exam.code.card@example.test');
        DB::table('users')->where('id', $teacherId)->update(['subject' => 'english']);
        $classId = $this->createClass($teacherId, 'Grade 7 - Rizal');

        foreach ([2, 3] as $sequenceNumber) {
            DB::table('questions')->insert([
                'class_id' => $classId,
                'subject' => 'english',
                'type' => 'exam',
                'quarter' => 2,
                'sequence_number' => $sequenceNumber,
                'question' => 'Exam question ' . $sequenceNumber,
                'choice_a' => 'A',
                'choice_b' => 'B',
                'choice_c' => 'C',
                'choice_d' => 'D',
                'answer' => 'A',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('exam_access_codes')->insert([
            'teacher_id' => $teacherId,
            'class_id' => $classId,
            'subject' => 'english',
            'quarter' => 2,
            'sequence_number' => 2,
            'code_hash' => str_repeat('a', 64),
            'code_encrypted' => Crypt::encryptString('87654321'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->get('/teacher/dashboard')
            ->assertOk()
            ->assertSee('EXAM CODE')
            ->assertSee('87654321')
            ->assertSee('data-sequence-number="3"', false)
            ->assertSee('SHOW CODE');
    }

    public function test_teacher_question_review_shows_latest_quizbee_answer_counts_per_student(): void
    {
        $teacherId = $this->createUser('teacher', null, 'answer.counts@example.test');
        DB::table('users')->where('id', $teacherId)->update(['subject' => 'math']);
        $classId = $this->createClass($teacherId, 'Grade 7 - Rizal');
        $correctStudentId = $this->createUser('student', 'Grade 7 - Rizal', 'correct.student@example.test');
        $incorrectStudentId = $this->createUser('student', 'Grade 7 - Rizal', 'incorrect.student@example.test');
        $questionId = DB::table('questions')->insertGetId([
            'class_id' => $classId,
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

        foreach ([
            [$correctStudentId, false],
            [$correctStudentId, true],
            [$incorrectStudentId, false],
        ] as [$studentId, $isCorrect]) {
            $attemptId = (string) \Illuminate\Support\Str::uuid();
            DB::table('quizbee_attempts')->insert([
                'id' => $attemptId,
                'student_id' => $studentId,
                'started_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('quizbee_attempt_questions')->insert([
                'attempt_id' => $attemptId,
                'question_id' => $questionId,
                'subject' => 'math',
                'question' => 'What is 2 + 2?',
                'correct_answer_key' => 'B',
                'correct_answer_text' => '4',
                'student_answer_key' => $isCorrect ? 'B' : 'A',
                'student_answer_text' => $isCorrect ? '4' : '3',
                'is_correct' => $isCorrect,
                'answered_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->get('/teacher/dashboard')
            ->assertOk()
            ->assertSee('data-correct-students="1"', false)
            ->assertSee('data-incorrect-students="1"', false)
            ->assertSee('data-answered-students="2"', false);
    }

    public function test_teacher_question_review_shows_first_take_regular_answer_counts(): void
    {
        $teacherId = $this->createUser('teacher', null, 'first.take.teacher@example.test');
        DB::table('users')->where('id', $teacherId)->update(['subject' => 'math']);
        $classId = $this->createClass($teacherId, 'Grade 7 - Rizal');
        $correctStudentId = $this->createUser('student', 'Grade 7 - Rizal', 'first.correct@example.test');
        $wrongStudentId = $this->createUser('student', 'Grade 7 - Rizal', 'first.wrong@example.test');
        $unansweredStudentId = $this->createUser('student', 'Grade 7 - Rizal', 'first.unanswered@example.test');
        $questionId = DB::table('questions')->insertGetId([
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'quiz',
            'quarter' => 1,
            'sequence_number' => 1,
            'question' => 'First-take question?',
            'choice_a' => 'Wrong option',
            'choice_b' => 'Correct option',
            'choice_c' => 'Another option',
            'choice_d' => 'Last option',
            'answer' => 'B',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ([
            [$correctStudentId, 'B', true],
            [$wrongStudentId, 'A', false],
            [$unansweredStudentId, null, null],
        ] as [$studentId, $selectedKey, $isCorrect]) {
            DB::table('assessment_question_answers')->insert([
                'student_id' => $studentId,
                'class_id' => $classId,
                'question_id' => $questionId,
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => 1,
                'selected_key' => $selectedKey,
                'is_correct' => $isCorrect,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('class_students')->insert([
            [
                'class_id' => $classId,
                'student_id' => $correctStudentId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'class_id' => $classId,
                'student_id' => $wrongStudentId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'class_id' => $classId,
                'student_id' => $unansweredStudentId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->get('/teacher/dashboard')
            ->assertOk()
            ->assertSee('data-correct-students="1"', false)
            ->assertSee('data-incorrect-students="1"', false)
            ->assertSee('data-answered-students="2"', false)
            ->assertSee('data-unanswered-students="1"', false)
            ->assertSee('WRONG')
            ->assertSee('FIRST TAKE ONLY');
    }

    public function test_teacher_question_review_shows_first_take_counts_separately_for_matching_sections(): void
    {
        $teacherId = $this->createUser('teacher', null, 'section.counts.teacher@example.test');
        DB::table('users')->where('id', $teacherId)->update(['subject' => 'math']);
        $firstSection = 'Grade 7 - Rizal';
        $secondSection = 'Grade 8 - Bonifacio';
        $firstClassId = $this->createClass($teacherId, $firstSection);
        $secondClassId = $this->createClass($teacherId, $secondSection);
        $students = [
            [$this->createUser('student', $firstSection, 'section.one.correct@example.test'), $firstClassId, true],
            [$this->createUser('student', $firstSection, 'section.one.wrong@example.test'), $firstClassId, false],
            [$this->createUser('student', $secondSection, 'section.two.correct.one@example.test'), $secondClassId, true],
            [$this->createUser('student', $secondSection, 'section.two.correct.two@example.test'), $secondClassId, true],
            [$this->createUser('student', $secondSection, 'section.two.unanswered@example.test'), $secondClassId, null],
        ];
        $questionIds = [];

        foreach ([
            [$firstClassId, $firstSection],
            [$secondClassId, $secondSection],
        ] as [$classId, $section]) {
            $questionIds[$section] = DB::table('questions')->insertGetId([
                'class_id' => $classId,
                'subject' => 'math',
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => 1,
                'question' => 'Which number is even?',
                'choice_a' => '3',
                'choice_b' => '4',
                'choice_c' => '5',
                'choice_d' => '7',
                'answer' => 'B',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($students as [$studentId, $classId, $isCorrect]) {
            $questionId = $classId === $firstClassId
                ? $questionIds[$firstSection]
                : $questionIds[$secondSection];
            DB::table('assessment_question_answers')->insert([
                'student_id' => $studentId,
                'class_id' => $classId,
                'question_id' => $questionId,
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => 1,
                'selected_key' => $isCorrect === null ? null : ($isCorrect ? 'B' : 'A'),
                'is_correct' => $isCorrect,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('class_students')->insert([
                'class_id' => $classId,
                'student_id' => $studentId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $response = $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->get('/teacher/dashboard');

        $response->assertOk();
        preg_match_all(
            '/data-section-answer-overview="([^"]+)"\s+data-correct-students="(\d+)"\s+data-incorrect-students="(\d+)"\s+data-answered-students="(\d+)"\s+data-unanswered-students="(\d+)"/',
            $response->getContent(),
            $sectionStats,
            PREG_SET_ORDER
        );
        $this->assertEqualsCanonicalizing(
            [
                [$firstSection, '1', '1', '2', '0'],
                [$secondSection, '2', '0', '2', '1'],
            ],
            array_map(
                static fn ($match) => array_slice($match, 1),
                $sectionStats
            )
        );
    }

    public function test_student_answer_is_recorded_once_for_the_first_assessment_take(): void
    {
        $teacherId = $this->createUser('teacher', null, 'answer.api.teacher@example.test');
        $classId = $this->createClass($teacherId, 'Grade 7 - Rizal');
        $studentId = $this->createUser('student', 'Grade 7 - Rizal', 'answer.api.student@example.test');
        $questionId = DB::table('questions')->insertGetId([
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'quiz',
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
        DB::table('class_students')->insert([
            'class_id' => $classId,
            'student_id' => $studentId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $payload = [
            'question_id' => $questionId,
        ];
        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->postJson('/api/assessment/record-answer', $payload + ['selected_key' => 'A'])
            ->assertOk()
            ->assertJsonPath('first_take_recorded', true);

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->postJson('/api/assessment/record-answer', $payload + ['selected_key' => 'B'])
            ->assertOk()
            ->assertJsonPath('first_take_recorded', false);

        $this->assertDatabaseCount('assessment_question_answers', 1);
        $this->assertDatabaseHas('assessment_question_answers', [
            'student_id' => $studentId,
            'question_id' => $questionId,
            'selected_key' => 'A',
            'is_correct' => false,
        ]);
    }

    public function test_student_answer_endpoint_accepts_unity_camel_case_payload(): void
    {
        $teacherId = $this->createUser('teacher', null, 'answer.camel.teacher@example.test');
        $classId = $this->createClass($teacherId, 'Grade 7 - Rizal');
        $studentId = $this->createUser('student', 'Grade 7 - Rizal', 'answer.camel@example.test');
        $questionId = DB::table('questions')->insertGetId([
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'quiz',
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
        DB::table('class_students')->insert([
            'class_id' => $classId,
            'student_id' => $studentId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->postJson('/api/assessment/record-answer', [
            'questionId' => $questionId,
            'selectedKey' => 'B',
        ])->assertOk()->assertJsonPath('first_take_recorded', true);

        $this->assertDatabaseHas('assessment_question_answers', [
            'student_id' => $studentId,
            'question_id' => $questionId,
            'selected_key' => 'B',
            'is_correct' => true,
        ]);
    }

    public function test_student_cannot_record_an_answer_for_a_class_they_are_not_enrolled_in(): void
    {
        $teacherId = $this->createUser('teacher', null, 'answer.unauthorized.teacher@example.test');
        $classId = $this->createClass($teacherId, 'Grade 7 - Rizal');
        $studentId = $this->createUser('student', 'Grade 7 - Rizal', 'answer.unauthorized.student@example.test');
        $questionId = DB::table('questions')->insertGetId([
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'exam',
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

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->postJson('/api/assessment/record-answer', [
            'question_id' => $questionId,
            'class_id' => $classId,
            'type' => 'exam',
            'quarter' => 1,
            'sequence_number' => 1,
            'selected_key' => 'A',
        ])->assertForbidden();

        $this->assertDatabaseCount('assessment_question_answers', 0);
    }

    public function test_timeout_is_recorded_as_unanswered_and_cannot_be_replaced_on_a_later_take(): void
    {
        $teacherId = $this->createUser('teacher', null, 'answer.timeout.teacher@example.test');
        $classId = $this->createClass($teacherId, 'Grade 7 - Rizal');
        $studentId = $this->createUser('student', 'Grade 7 - Rizal', 'answer.timeout.student@example.test');
        $questionId = DB::table('questions')->insertGetId([
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'exam',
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
        DB::table('class_students')->insert([
            'class_id' => $classId,
            'student_id' => $studentId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $payload = [
            'question_id' => $questionId,
            'class_id' => $classId,
            'type' => 'exam',
            'quarter' => 1,
            'sequence_number' => 1,
        ];
        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
        ])->postJson('/api/assessment/record-answer', $payload + ['selected_key' => 'A'])
            ->assertForbidden();

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
            'exam_access' => [
                'class_id' => $classId,
                'subject' => 'math',
                'quarter' => 1,
                'sequence_number' => 1,
            ],
        ])->postJson('/api/assessment/record-answer', $payload + ['selected_key' => ''])
            ->assertOk()
            ->assertJsonPath('first_take_recorded', true);

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
            'exam_access' => [
                'class_id' => $classId,
                'subject' => 'math',
                'quarter' => 1,
                'sequence_number' => 1,
            ],
        ])->postJson('/api/assessment/record-answer', $payload + ['selected_key' => 'B'])
            ->assertOk()
            ->assertJsonPath('first_take_recorded', false);

        $this->assertDatabaseHas('assessment_question_answers', [
            'student_id' => $studentId,
            'question_id' => $questionId,
            'selected_key' => null,
            'is_correct' => null,
        ]);
    }

    public function test_teacher_can_archive_a_question_from_their_submitted_questions(): void
    {
        $teacherId = $this->createUser('teacher', null, 'question.deleter@example.test');
        DB::table('users')->where('id', $teacherId)->update(['subject' => 'math']);
        $classId = $this->createClass($teacherId, 'Grade 7 - Rizal');
        $questionId = DB::table('questions')->insertGetId([
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'quiz',
            'quarter' => 1,
            'sequence_number' => 1,
            'question' => 'Question to delete?',
            'choice_a' => 'A',
            'choice_b' => 'B',
            'choice_c' => 'C',
            'choice_d' => 'D',
            'answer' => 'A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->postJson('/backend/archive_question.php', ['question_id' => $questionId])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('archived', true);

        $this->assertDatabaseHas('questions', ['id' => $questionId]);
        $this->assertTrue(DB::table('questions')->where('id', $questionId)->whereNotNull('archived_at')->exists());
    }

    public function test_teacher_cannot_delete_another_teachers_question(): void
    {
        $teacherId = $this->createUser('teacher', null, 'question.owner@example.test');
        $otherTeacherId = $this->createUser('teacher', null, 'question.nonowner@example.test');
        DB::table('users')->where('id', $teacherId)->update(['subject' => 'math']);
        DB::table('users')->where('id', $otherTeacherId)->update(['subject' => 'math']);
        $classId = $this->createClass($otherTeacherId, 'Grade 8 - Bonifacio');
        $questionId = DB::table('questions')->insertGetId([
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'quiz',
            'quarter' => 1,
            'sequence_number' => 1,
            'question' => 'Another teacher question?',
            'choice_a' => 'A',
            'choice_b' => 'B',
            'choice_c' => 'C',
            'choice_d' => 'D',
            'answer' => 'A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->postJson('/backend/delete_question.php', ['question_id' => $questionId])
            ->assertNotFound()
            ->assertJsonPath('success', false);

        $this->assertDatabaseHas('questions', ['id' => $questionId]);
    }

    public function test_teacher_can_archive_an_entire_submitted_question_set(): void
    {
        $teacherId = $this->createUser('teacher', null, 'question.set.deleter@example.test');
        DB::table('users')->where('id', $teacherId)->update(['subject' => 'math']);
        $classId = $this->createClass($teacherId, 'Grade 7 - Rizal');
        foreach (['quizbee', 'assessment'] as $type) {
            DB::table('questions')->insert([
                'class_id' => $classId,
                'subject' => 'math',
                'type' => $type,
                'quarter' => 2,
                'sequence_number' => 3,
                'question' => 'Question from ' . $type,
                'choice_a' => 'A',
                'choice_b' => 'B',
                'choice_c' => 'C',
                'choice_d' => 'D',
                'answer' => 'A',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        DB::table('questions')->insert([
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'quizbee',
            'quarter' => 2,
            'sequence_number' => 4,
            'question' => 'Question from another set',
            'choice_a' => 'A',
            'choice_b' => 'B',
            'choice_c' => 'C',
            'choice_d' => 'D',
            'answer' => 'A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->postJson('/backend/archive_question_set.php', [
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'quizbee',
            'quarter' => 2,
            'sequence_number' => 3,
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('archived', true)
            ->assertJsonPath('updated', 2);

        $this->assertSame(
            2,
            DB::table('questions')->where('sequence_number', 3)->whereNotNull('archived_at')->count()
        );
        $this->assertDatabaseHas('questions', ['sequence_number' => 4]);
    }

    public function test_teacher_cannot_delete_another_teachers_question_set(): void
    {
        $teacherId = $this->createUser('teacher', null, 'question.set.nonowner@example.test');
        $otherTeacherId = $this->createUser('teacher', null, 'question.set.owner@example.test');
        DB::table('users')->where('id', $teacherId)->update(['subject' => 'science']);
        $classId = $this->createClass($otherTeacherId, 'Grade 8 - Bonifacio');
        DB::table('questions')->insert([
            'class_id' => $classId,
            'subject' => 'science',
            'type' => 'exam',
            'quarter' => 1,
            'sequence_number' => 1,
            'question' => 'Private set question?',
            'choice_a' => 'A',
            'choice_b' => 'B',
            'choice_c' => 'C',
            'choice_d' => 'D',
            'answer' => 'A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->postJson('/backend/delete_question_set.php', [
            'class_id' => $classId,
            'subject' => 'science',
            'type' => 'exam',
            'quarter' => 1,
            'sequence_number' => 1,
        ])->assertNotFound()
            ->assertJsonPath('success', false);

        $this->assertDatabaseHas('questions', ['question' => 'Private set question?']);
    }

    public function test_teacher_can_save_and_load_a_timer_for_the_selected_assessment(): void
    {
        $teacherId = $this->createUser('teacher', null, 'timer.teacher@example.test');
        DB::table('users')->where('id', $teacherId)->update(['subject' => 'math']);
        $classId = $this->createClass($teacherId, 'Grade 7 - Rizal');
        $otherTeacherId = $this->createUser('teacher', null, 'other.timer.teacher@example.test');
        $otherClassId = $this->createClass($otherTeacherId, 'Grade 8 - Bonifacio');

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->postJson('/backend/save_assessment_timer', [
            'class_ids' => [$classId],
            'subject' => 'math',
            'type' => 'exam',
            'quarter' => 2,
            'sequence_number' => 3,
            'time_limit_minutes' => 10,
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('time_limit_minutes', 10);

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->getJson('/backend/get_assessment_timer?class_ids%5B%5D=' . $classId . '&subject=math&type=exam&quarter=2&sequence_number=3')
            ->assertOk()
            ->assertJsonPath('time_limit_minutes', 10)
            ->assertJsonPath('mixed', false);

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->getJson('/backend/get_assessment_timer?class_ids%5B%5D=' . $classId . '&subject=math&type=exam&quarter=1&sequence_number=3')
            ->assertOk()
            ->assertJsonPath('time_limit_minutes', null)
            ->assertJsonPath('mixed', false);

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->postJson('/backend/save_assessment_timer', [
            'class_ids' => [$classId],
            'subject' => 'math',
            'type' => 'exam',
            'quarter' => 2,
            'sequence_number' => 3,
            'time_limit_minutes' => 15,
        ])->assertOk()
            ->assertJsonPath('time_limit_minutes', 15);

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->postJson('/backend/save_assessment_timer', [
            'class_ids' => [$classId],
            'subject' => 'math',
            'type' => 'exam',
            'quarter' => 2,
            'sequence_number' => 3,
            'time_limit_minutes' => 61,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('time_limit_minutes');

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->postJson('/backend/save_assessment_timer', [
            'class_ids' => [$otherClassId],
            'subject' => 'math',
            'type' => 'exam',
            'quarter' => 2,
            'sequence_number' => 3,
            'time_limit_minutes' => 15,
        ])->assertNotFound();

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->postJson('/backend/save_assessment_timer', [
            'class_ids' => [$classId],
            'subject' => 'science',
            'type' => 'exam',
            'quarter' => 2,
            'sequence_number' => 3,
            'time_limit_minutes' => 15,
        ])->assertForbidden();

        $this->withSession([
            'user_id' => $teacherId,
            'user_role' => 'teacher',
        ])->postJson('/backend/save_assessment_timer', [
            'class_ids' => [$classId],
            'subject' => 'math',
            'type' => 'exam',
            'quarter' => 2,
            'sequence_number' => 3,
            'time_limit_minutes' => 0,
        ])->assertOk()
            ->assertJsonPath('time_limit_minutes', 0);

        $this->assertDatabaseMissing('assessment_timer_settings', [
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'exam',
            'quarter' => 2,
            'sequence_number' => 3,
        ]);

    }

    public function test_student_question_response_includes_the_saved_per_question_timer(): void
    {
        $teacherId = $this->createUser('teacher', null, 'timer.question.teacher@example.test');
        DB::table('users')->where('id', $teacherId)->update(['subject' => 'math']);
        $classId = $this->createClass($teacherId, 'Grade 7 - Rizal');
        $studentId = $this->createUser('student', 'Grade 7 - Rizal', 'timer.student@example.test');
        DB::table('class_students')->insert([
            'class_id' => $classId,
            'student_id' => $studentId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('questions')->insert([
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'exam',
            'quarter' => 2,
            'sequence_number' => 3,
            'question' => 'What is 2 + 2?',
            'choice_a' => '3',
            'choice_b' => '4',
            'choice_c' => '5',
            'choice_d' => '6',
            'answer' => 'B',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('assessment_timer_settings')->insert([
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'exam',
            'quarter' => 2,
            'sequence_number' => 3,
            'time_limit_minutes' => 10,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
            'exam_access' => [
                'class_id' => $classId,
                'subject' => 'math',
                'quarter' => 2,
                'sequence_number' => 3,
            ],
        ])->getJson('/api/get_question?class_id=' . $classId . '&subject=math&type=exam&quarter=2&sequence_number=3')
            ->assertOk()
            ->assertJsonPath('time_limit_seconds', 600);
    }

    public function test_registration_rejects_names_with_digits_and_weak_passwords(): void
    {
        DB::table('sections')->insert([
            'name' => 'Grade 7 - Rizal',
            'enrollment_code' => '123456',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->post('/register', [
            'lrn' => '123456789012',
            'section_code' => '123456',
            'first_name' => 'Stu2dent',
            'last_name' => 'Learner',
            'age' => 13,
            'email' => 'digit.name@example.test',
            'password' => 'CosPass1!',
            'confirm_password' => 'CosPass1!',
        ])->assertSessionHasErrors('first_name');

        $this->post('/register', [
            'lrn' => '123456789013',
            'section_code' => '123456',
            'first_name' => 'Student',
            'last_name' => 'Learner',
            'age' => 13,
            'email' => 'weak.password@example.test',
            'password' => 'student1!',
            'confirm_password' => 'student1!',
        ])->assertSessionHasErrors('password');

        $this->withSession(['user_role' => 'admin'])
            ->post('/backend/admin/register_teacher', [
                'first_name' => 'Teach3r',
                'last_name' => 'Instructor',
                'email' => 'digit.teacher@example.test',
                'subject' => 'science',
                'password' => 'CosPass1!',
                'confirm_password' => 'CosPass1!',
            ])->assertSessionHasErrors('first_name');

        $this->withSession(['user_role' => 'admin'])
            ->post('/backend/admin/register_teacher', [
                'first_name' => 'Teacher',
                'last_name' => 'Instructor',
                'email' => 'weak.teacher@example.test',
                'subject' => 'science',
                'password' => 'student1!',
                'confirm_password' => 'student1!',
            ])->assertSessionHasErrors('password');
    }

    private function createUser(string $role, ?string $section, string $email): int
    {
        return DB::table('users')->insertGetId([
            'first_name' => ucfirst($role),
            'last_name' => 'Test',
            'email' => $email,
            'password' => 'unused',
            'role' => $role,
            'section' => $section,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createClass(int $teacherId, string $section): int
    {
        return DB::table('classes')->insertGetId([
            'name' => $section,
            'section' => $section,
            'teacher_id' => $teacherId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
