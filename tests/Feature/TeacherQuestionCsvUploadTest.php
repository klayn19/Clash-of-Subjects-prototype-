<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TeacherQuestionCsvUploadTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role');
            $table->string('section')->nullable();
            $table->string('subject')->nullable();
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
            $table->string('topic', 150)->nullable();
            $table->string('learning_competency', 500)->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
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
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('assessment_timer_settings');
        Schema::dropIfExists('exam_access_codes');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('class_students');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_teacher_can_append_csv_questions_to_each_supported_type(): void
    {
        [$teacherId, $classId] = $this->createTeacherClass();
        DB::table('questions')->insert($this->questionRow($classId, 'Existing question?'));

        foreach (['assessment', 'quizbee', 'exam', 'quiz'] as $type) {
            $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
                ->post('/backend/bulk_upload_questions.php', [
                    'class_id' => $classId,
                    'subject' => 'math',
                    'type' => $type,
                    'quarter' => 2,
                    'sequence_number' => 1,
                    'confirm_duplicates' => $type === 'quizbee',
                    'questions_file' => UploadedFile::fake()->createWithContent(
                        'questions.csv',
                        "question,choice_a,choice_b,choice_c,choice_d,answer\n\"What is 2 + 2?\",3,4,5,6,B\n\"Which value has a comma, too?\",one,two,three,four,D\n"
                    ),
                ], ['Accept' => 'application/json'])
                ->assertOk()
                ->assertJsonPath('success', true)
                ->assertJsonPath('inserted', 2);
        }

        $this->assertDatabaseCount('questions', 9);
        $this->assertSame(4, DB::table('questions')->where('type', 'quizbee')->count());
        $this->assertDatabaseHas('questions', [
            'question' => 'Existing question?',
            'type' => 'quiz',
        ]);
        $this->assertDatabaseHas('questions', [
            'question' => 'Which value has a comma, too?',
            'type' => 'quizbee',
            'answer' => 'D',
        ]);
        $this->assertDatabaseHas('questions', [
            'question' => 'What is 2 + 2?',
            'type' => 'exam',
            'choice_b' => '4',
            'answer' => 'B',
        ]);

        $response = $this->get('/api/get_question?class_id=' . $classId . '&subject=math&type=assessment&quarter=2&sequence_number=1')
            ->assertOk();
        $this->assertContains($response->json('question'), [
            'What is 2 + 2?',
            'Which value has a comma, too?',
        ]);
    }

    public function test_csv_upload_can_append_questions_to_multiple_selected_classes(): void
    {
        [$teacherId, $firstClassId] = $this->createTeacherClass();
        $secondClassId = DB::table('classes')->insertGetId([
            'name' => 'Grade 8',
            'section' => 'Grade 8',
            'teacher_id' => $teacherId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->post('/backend/bulk_upload_questions.php', [
                'class_ids' => [$firstClassId, $secondClassId],
                'subject' => 'math',
                'type' => 'quiz',
                'quarter' => 3,
                'sequence_number' => 2,
                'questions_file' => UploadedFile::fake()->createWithContent(
                    'questions.csv',
                    "question,choice_a,choice_b,choice_c,choice_d,answer\nShared CSV question?,A,B,C,D,A\n"
                ),
            ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('inserted', 2);

        $this->assertDatabaseHas('questions', ['class_id' => $firstClassId, 'question' => 'Shared CSV question?']);
        $this->assertDatabaseHas('questions', ['class_id' => $secondClassId, 'question' => 'Shared CSV question?']);
    }

    public function test_each_csv_exam_upload_gets_a_new_exam_number_and_access_code(): void
    {
        [$teacherId, $classId] = $this->createTeacherClass();

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/save_questions.php', [
                'class_id' => $classId,
                'subject' => 'math',
                'type' => 'exam',
                'quarter' => 2,
                'sequence_number' => 1,
                'questions' => [[
                    'question' => 'First exam question?',
                    'choice_a' => 'A',
                    'choice_b' => 'B',
                    'choice_c' => 'C',
                    'choice_d' => 'D',
                    'answer' => 'A',
                ]],
            ])
            ->assertOk()
            ->assertJsonPath('sequence_number', null);

        $response = $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/save_questions.php', [
                'class_id' => $classId,
                'subject' => 'math',
                'type' => 'exam',
                'quarter' => 2,
                'sequence_number' => 1,
                'append' => true,
                'questions' => [[
                    'question' => 'Second exam question?',
                    'choice_a' => 'A',
                    'choice_b' => 'B',
                    'choice_c' => 'C',
                    'choice_d' => 'D',
                    'answer' => 'A',
                ]],
            ])
            ->assertOk()
            ->assertJsonPath('sequence_number', 2)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('questions', [
            'class_id' => $classId,
            'question' => 'First exam question?',
            'sequence_number' => 1,
        ]);
        $this->assertDatabaseHas('questions', [
            'class_id' => $classId,
            'question' => 'Second exam question?',
            'sequence_number' => 2,
        ]);

        $firstCode = $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/get_exam_codes', [
                'class_ids' => [$classId],
                'subject' => 'math',
                'quarter' => 2,
                'sequence_number' => 1,
            ])
            ->assertOk()
            ->json('codes.0.code');
        $secondCode = $response->json('exam_codes.0.code');

        $bulkResponse = $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->post('/backend/bulk_upload_questions.php', [
                'class_id' => $classId,
                'subject' => 'math',
                'type' => 'exam',
                'quarter' => 2,
                'sequence_number' => 1,
                'questions_file' => UploadedFile::fake()->createWithContent(
                    'exam.csv',
                    "question,choice_a,choice_b,choice_c,choice_d,answer\nThird exam question?,A,B,C,D,A\n"
                ),
            ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('sequence_number', 3);
        $thirdCode = $bulkResponse->json('exam_codes.0.code');

        $this->assertMatchesRegularExpression('/^\d{8}$/', $firstCode);
        $this->assertMatchesRegularExpression('/^\d{8}$/', $secondCode);
        $this->assertMatchesRegularExpression('/^\d{8}$/', $thirdCode);
        $this->assertNotSame($firstCode, $secondCode);
        $this->assertNotSame($secondCode, $thirdCode);
        $this->assertDatabaseHas('questions', [
            'class_id' => $classId,
            'question' => 'Third exam question?',
            'sequence_number' => 3,
        ]);
        $this->assertDatabaseCount('exam_access_codes', 3);
    }

    public function test_csv_import_warns_about_exact_and_near_duplicates_and_saves_curriculum_tags_after_confirmation(): void
    {
        [$teacherId, $classId] = $this->createTeacherClass();
        DB::table('questions')->insert($this->questionRow(
            $classId,
            'Which planet has the largest diameter in the Solar System?'
        ));
        $csv = implode("\n", [
            'question,choice_a,choice_b,choice_c,choice_d,answer,topic,learning_competency',
            '"WHICH planet has the largest diameter in the Solar System.","A","B","C","D","A","Space","Identify the largest planet."',
            '"Which planet has the largest diameter in our Solar System?","A","B","C","D","A","Space","Compare planet sizes."',
        ]);
        $payload = [
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'quiz',
            'quarter' => 2,
            'sequence_number' => 1,
            'questions_file' => UploadedFile::fake()->createWithContent('questions.csv', $csv),
        ];

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->post('/backend/bulk_upload_questions.php', $payload, ['Accept' => 'application/json'])
            ->assertStatus(409)
            ->assertJsonPath('duplicate_count', 2)
            ->assertJsonFragment(['kind' => 'exact'])
            ->assertJsonFragment(['kind' => 'near']);

        $this->assertDatabaseCount('questions', 1);

        $payload['confirm_duplicates'] = true;
        $payload['questions_file'] = UploadedFile::fake()->createWithContent('questions.csv', $csv);
        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->post('/backend/bulk_upload_questions.php', $payload, ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('inserted', 2);

        $this->assertDatabaseHas('questions', [
            'question' => 'WHICH planet has the largest diameter in the Solar System.',
            'topic' => 'Space',
            'learning_competency' => 'Identify the largest planet.',
        ]);
    }

    public function test_archived_questions_are_not_served_and_can_be_restored(): void
    {
        [$teacherId, $classId] = $this->createTeacherClass();
        $questionId = DB::table('questions')->insertGetId(
            $this->questionRow($classId, 'Archived question?')
        );

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/archive_question.php', ['question_id' => $questionId])
            ->assertOk()
            ->assertJsonPath('archived', true);
        $this->assertNotNull(DB::table('questions')->where('id', $questionId)->value('archived_at'));

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->getJson('/api/get_question?class_id=' . $classId . '&subject=math&type=quiz&quarter=2&sequence_number=1')
            ->assertJsonPath('completed', true);

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/restore_question.php', ['question_id' => $questionId])
            ->assertOk()
            ->assertJsonPath('archived', false);
        $this->assertNull(DB::table('questions')->where('id', $questionId)->value('archived_at'));

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/update_question_tags.php', [
                'question_id' => $questionId,
                'topic' => 'Algebra',
                'learning_competency' => 'Solve a one-step equation.',
            ])
            ->assertOk()
            ->assertJsonPath('success', true);
        $this->assertDatabaseHas('questions', [
            'id' => $questionId,
            'topic' => 'Algebra',
            'learning_competency' => 'Solve a one-step equation.',
        ]);

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->getJson('/api/get_question?class_id=' . $classId . '&subject=math&type=quiz&quarter=2&sequence_number=1')
            ->assertJsonPath('question', 'Archived question?');
    }

    public function test_teacher_can_edit_a_submitted_question(): void
    {
        [$teacherId, $classId] = $this->createTeacherClass();
        $question = $this->questionRow($classId, 'Original question?');
        $question['learning_competency'] = 'Legacy competency value';
        $questionId = DB::table('questions')->insertGetId($question);

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/update_submitted_question.php', [
                'question_id' => $questionId,
                'question' => 'Updated question?',
                'choice_a' => 'First choice',
                'choice_b' => 'Second choice',
                'choice_c' => 'Third choice',
                'choice_d' => 'Fourth choice',
                'answer' => 'C',
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/update_question_tags.php', [
                'question_id' => $questionId,
                'topic' => 'Fractions',
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('questions', [
            'id' => $questionId,
            'class_id' => $classId,
            'question' => 'Updated question?',
            'choice_a' => 'First choice',
            'choice_c' => 'Third choice',
            'answer' => 'C',
            'topic' => 'Fractions',
            'learning_competency' => 'Legacy competency value',
        ]);
    }

    public function test_teacher_cannot_edit_another_teachers_question(): void
    {
        [$teacherId] = $this->createTeacherClass();
        $otherTeacherId = DB::table('users')->insertGetId([
            'first_name' => 'Other',
            'last_name' => 'Teacher',
            'email' => 'other.teacher@example.test',
            'password' => 'unused',
            'role' => 'teacher',
            'subject' => 'math',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $otherClassId = DB::table('classes')->insertGetId([
            'name' => 'Grade 8',
            'section' => 'Grade 8',
            'teacher_id' => $otherTeacherId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $questionId = DB::table('questions')->insertGetId(
            $this->questionRow($otherClassId, 'Other teacher question?')
        );

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/update_submitted_question.php', [
                'question_id' => $questionId,
                'question' => 'Tampered question?',
                'choice_a' => 'A',
                'choice_b' => 'B',
                'choice_c' => 'C',
                'choice_d' => 'D',
                'answer' => 'A',
            ])
            ->assertNotFound()
            ->assertJsonPath('success', false);

        $this->assertDatabaseHas('questions', [
            'id' => $questionId,
            'question' => 'Other teacher question?',
        ]);
    }

    public function test_question_sets_can_be_archived_and_restored(): void
    {
        [$teacherId, $classId] = $this->createTeacherClass();
        DB::table('questions')->insert([
            $this->questionRow($classId, 'Set question one?'),
            $this->questionRow($classId, 'Set question two?'),
        ]);
        $set = [
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'quiz',
            'quarter' => 2,
            'sequence_number' => 1,
        ];

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/archive_question_set.php', $set)
            ->assertOk()
            ->assertJsonPath('archived', true)
            ->assertJsonPath('updated', 2);
        $this->assertSame(2, DB::table('questions')->whereNotNull('archived_at')->count());
        $this->getJson('/backend/get_quiz_numbers.php?class_id=' . $classId . '&subject=math&type=quiz&quarter=2')
            ->assertExactJson(['quiz_numbers' => []]);

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/restore_question_set.php', $set)
            ->assertOk()
            ->assertJsonPath('archived', false)
            ->assertJsonPath('updated', 2);
        $this->assertSame(0, DB::table('questions')->whereNotNull('archived_at')->count());
        $this->getJson('/backend/get_quiz_numbers.php?class_id=' . $classId . '&subject=math&type=quiz&quarter=2')
            ->assertExactJson(['quiz_numbers' => [1]]);
    }

    public function test_student_without_explicit_class_id_can_fetch_questions_from_any_linked_class(): void
    {
        [$teacherId, $firstClassId] = $this->createTeacherClass();
        $secondClassId = DB::table('classes')->insertGetId([
            'name' => 'Grade 7 English',
            'section' => 'Grade 7',
            'teacher_id' => $teacherId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Test',
            'last_name' => 'Student',
            'email' => 'student@example.test',
            'password' => 'unused',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('class_students')->insert([
            ['class_id' => $firstClassId, 'student_id' => $studentId, 'created_at' => now(), 'updated_at' => now()],
            ['class_id' => $secondClassId, 'student_id' => $studentId, 'created_at' => now(), 'updated_at' => now()],
        ]);
        DB::table('questions')->insert(array_replace(
            $this->questionRow($secondClassId, 'Which sentence is an exam question?'),
            ['subject' => 'english', 'type' => 'exam', 'quarter' => 1]
        ));

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
            'exam_access' => [
                'class_id' => $secondClassId,
                'subject' => 'english',
                'quarter' => 1,
                'sequence_number' => 1,
            ],
        ])
            ->get('/api/get_question?subject=english&type=exam&quarter=1')
            ->assertOk()
            ->assertJsonPath('question', 'Which sentence is an exam question?');
    }

    public function test_student_class_membership_takes_precedence_over_stale_unlinked_class_id(): void
    {
        [, $classId] = $this->createTeacherClass();
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Test',
            'last_name' => 'Student',
            'email' => 'stale-class-student@example.test',
            'password' => 'unused',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('class_students')->insert([
            'class_id' => $classId,
            'student_id' => $studentId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('questions')->insert(array_replace(
            $this->questionRow($classId, 'Which question matches the enrolled class?'),
            ['subject' => 'english', 'type' => 'quizbee', 'quarter' => 1]
        ));

        $this->withSession(['user_id' => $studentId, 'user_role' => 'student'])
            ->get('/api/get_question?class_id=99&subject=english&type=assessment&quarter=1')
            ->assertOk()
            ->assertJsonPath('question', 'Which question matches the enrolled class?');
    }

    public function test_quiz_number_endpoint_returns_distinct_numbers_for_selected_question_set(): void
    {
        [, $classId] = $this->createTeacherClass();
        DB::table('questions')->insert([
            array_replace($this->questionRow($classId, 'Quizbee question one A'), [
                'subject' => 'english',
                'type' => 'quizbee',
                'quarter' => 1,
            ]),
            array_replace($this->questionRow($classId, 'Quizbee question one B'), [
                'sequence_number' => 1,
                'subject' => 'english',
                'type' => 'quizbee',
                'quarter' => 1,
            ]),
            array_replace($this->questionRow($classId, 'Quizbee question two'), [
                'sequence_number' => 2,
                'subject' => 'english',
                'type' => 'quizbee',
                'quarter' => 1,
            ]),
            array_replace($this->questionRow($classId, 'Other quarter'), [
                'sequence_number' => 3,
                'subject' => 'english',
                'type' => 'quizbee',
                'quarter' => 2,
            ]),
            array_replace($this->questionRow($classId, 'Other subject'), [
                'sequence_number' => 4,
                'subject' => 'math',
                'type' => 'quizbee',
                'quarter' => 1,
            ]),
        ]);

        $this->getJson('/backend/get_quiz_numbers.php?class_id=' . $classId . '&subject=English&type=assessment&quarter=1')
            ->assertOk()
            ->assertExactJson(['quiz_numbers' => [1, 2]]);
    }

    public function test_quiz_number_endpoint_returns_empty_list_when_no_questions_match(): void
    {
        [, $classId] = $this->createTeacherClass();

        $this->getJson('/backend/get_quiz_numbers.php?class_id=' . $classId . '&subject=english&type=quiz&quarter=1')
            ->assertOk()
            ->assertExactJson(['quiz_numbers' => []]);
    }

    public function test_quiz_number_endpoint_uses_student_class_scope_instead_of_requested_class(): void
    {
        [$teacherId, $linkedClassId] = $this->createTeacherClass();
        $otherClassId = DB::table('classes')->insertGetId([
            'name' => 'Other class',
            'section' => 'Grade 8',
            'teacher_id' => $teacherId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Test',
            'last_name' => 'Student',
            'email' => 'quiz-number-student@example.test',
            'password' => 'unused',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('class_students')->insert([
            'class_id' => $linkedClassId,
            'student_id' => $studentId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('questions')->insert([
            array_replace($this->questionRow($linkedClassId, 'Linked class question'), [
                'subject' => 'english',
                'type' => 'quizbee',
                'quarter' => 1,
                'sequence_number' => 1,
            ]),
            array_replace($this->questionRow($otherClassId, 'Other class question'), [
                'subject' => 'english',
                'type' => 'quizbee',
                'quarter' => 1,
                'sequence_number' => 2,
            ]),
        ]);

        $this->withSession(['user_id' => $studentId, 'user_role' => 'student'])
            ->getJson('/backend/get_quiz_numbers.php?class_id=' . $otherClassId . '&subject=english&type=assessment&quarter=1')
            ->assertOk()
            ->assertExactJson(['quiz_numbers' => [1]]);
    }

    public function test_quiz_number_filters_question_fetch_using_question_sequence_number(): void
    {
        [, $classId] = $this->createTeacherClass();
        DB::table('questions')->insert([
            array_replace($this->questionRow($classId, 'Question in quiz one'), [
                'sequence_number' => 1,
            ]),
            array_replace($this->questionRow($classId, 'Question in quiz two'), [
                'sequence_number' => 2,
            ]),
        ]);

        $this->getJson('/api/get_question?class_id=' . $classId . '&subject=math&type=quiz&quarter=2&quiz_number=2')
            ->assertOk()
            ->assertJsonPath('question', 'Question in quiz two');
    }

    public function test_student_gameplay_questions_match_the_students_section_and_requested_subject(): void
    {
        [$teacherId, $studentSectionClassId] = $this->createTeacherClass();
        $otherSectionClassId = DB::table('classes')->insertGetId([
            'name' => 'Grade 8 Math',
            'section' => 'Grade 8',
            'teacher_id' => $teacherId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Section',
            'last_name' => 'Student',
            'email' => 'section.gameplay@example.test',
            'password' => 'unused',
            'role' => 'student',
            'section' => 'Grade 7',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('class_students')->insert([
            'class_id' => $otherSectionClassId,
            'student_id' => $studentId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('questions')->insert([
            array_replace($this->questionRow($studentSectionClassId, 'Grade 7 math quiz question'), [
                'subject' => 'math',
                'type' => 'quiz',
                'quarter' => 1,
            ]),
            array_replace($this->questionRow($studentSectionClassId, 'Wrong subject quiz question'), [
                'subject' => 'english',
                'type' => 'quiz',
                'quarter' => 1,
            ]),
            array_replace($this->questionRow($otherSectionClassId, 'Wrong section quiz question'), [
                'subject' => 'math',
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => 2,
            ]),
            array_replace($this->questionRow($studentSectionClassId, 'Grade 7 science exam question'), [
                'subject' => 'science',
                'type' => 'exam',
                'quarter' => 1,
            ]),
            array_replace($this->questionRow($otherSectionClassId, 'Wrong section exam question'), [
                'subject' => 'science',
                'type' => 'exam',
                'quarter' => 1,
            ]),
            array_replace($this->questionRow($studentSectionClassId, 'Wrong subject exam question'), [
                'subject' => 'math',
                'type' => 'exam',
                'quarter' => 1,
            ]),
            array_replace($this->questionRow($studentSectionClassId, 'Global quiz question'), [
                'class_id' => null,
                'subject' => 'math',
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => 3,
            ]),
        ]);

        $this->withSession(['user_id' => $studentId, 'user_role' => 'student'])
            ->getJson('/api/get_question?class_id=' . $otherSectionClassId . '&subject=math&type=quiz&quarter=1')
            ->assertOk()
            ->assertJsonPath('question', 'Grade 7 math quiz question');

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
            'exam_access' => [
                'class_id' => $studentSectionClassId,
                'subject' => 'science',
                'quarter' => 1,
                'sequence_number' => 1,
            ],
        ])->getJson('/api/get_question?class_id=' . $studentSectionClassId . '&subject=science&type=exam&quarter=1')
            ->assertOk()
            ->assertJsonPath('question', 'Grade 7 science exam question');

        $this->getJson('/backend/get_quiz_numbers.php?class_id=' . $otherSectionClassId . '&subject=math&type=quiz&quarter=1')
            ->assertOk()
            ->assertExactJson(['quiz_numbers' => [1]]);
    }

    public function test_student_can_fetch_questions_from_section_class_without_roster_link(): void
    {
        [, $classId] = $this->createTeacherClass();
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Test',
            'last_name' => 'Student',
            'email' => 'unlinked-student@example.test',
            'password' => 'unused',
            'role' => 'student',
            'section' => 'Grade 7',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('questions')->insert(array_replace(
            $this->questionRow($classId, 'Which exam question belongs to this section?'),
            ['subject' => 'english', 'type' => 'exam', 'quarter' => 1]
        ));

        $this->withSession([
            'user_id' => $studentId,
            'user_role' => 'student',
            'exam_access' => [
                'class_id' => $classId,
                'subject' => 'english',
                'quarter' => 1,
                'sequence_number' => 1,
            ],
        ])
            ->get('/api/get_question?subject=english&type=exam&quarter=1')
            ->assertOk()
            ->assertJsonPath('question', 'Which exam question belongs to this section?');
    }

    public function test_invalid_csv_row_rejects_entire_upload_without_inserting_partial_questions(): void
    {
        [$teacherId, $classId] = $this->createTeacherClass();
        DB::table('questions')->insert($this->questionRow($classId, 'Existing question?'));

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->post('/backend/bulk_upload_questions.php', [
                'class_id' => $classId,
                'subject' => 'math',
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => 1,
                'questions_file' => UploadedFile::fake()->createWithContent(
                    'questions.csv',
                    "question,choice_a,choice_b,choice_c,choice_d,answer\nValid question?,A,B,C,D,A\nInvalid question?,A,B,C,D,E\n"
                ),
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'CSV row 3 answer must be A, B, C, or D.');

        $this->assertDatabaseCount('questions', 1);
    }

    public function test_teacher_cannot_upload_or_save_questions_for_an_unassigned_subject(): void
    {
        [$teacherId, $classId] = $this->createTeacherClass();
        $csvUpload = UploadedFile::fake()->createWithContent(
            'questions.csv',
            "question,choice_a,choice_b,choice_c,choice_d,answer\nQuestion?,A,B,C,D,A\n"
        );

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->post('/backend/bulk_upload_questions.php', [
                'class_id' => $classId,
                'subject' => 'english',
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => 1,
                'questions_file' => $csvUpload,
            ], ['Accept' => 'application/json'])
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/save_questions.php', [
                'class_id' => $classId,
                'subject' => 'science',
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => 1,
                'questions' => [[
                    'question' => 'Question?',
                    'choice_a' => 'A',
                    'choice_b' => 'B',
                    'choice_c' => 'C',
                    'choice_d' => 'D',
                    'answer' => 'A',
                ]],
            ])
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->assertDatabaseCount('questions', 0);
    }

    public function test_save_questions_appends_when_csv_questions_are_staged(): void
    {
        [$teacherId, $classId] = $this->createTeacherClass();
        DB::table('questions')->insert($this->questionRow($classId, 'Existing question?'));

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/save_questions.php', [
                'class_id' => $classId,
                'subject' => 'math',
                'type' => 'quiz',
                'quarter' => 2,
                'sequence_number' => 1,
                'append' => true,
                'questions' => [[
                    'question' => 'Imported question?',
                    'choice_a' => 'A',
                    'choice_b' => 'B',
                    'choice_c' => 'C',
                    'choice_d' => 'D',
                    'answer' => 'B',
                    'topic' => 'Addition',
                    'learning_competency' => 'Solve addition problems.',
                ]],
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('inserted', 1);

        $this->assertDatabaseCount('questions', 2);
        $this->assertDatabaseHas('questions', ['question' => 'Existing question?']);
        $this->assertDatabaseHas('questions', [
            'question' => 'Imported question?',
            'topic' => 'Addition',
            'learning_competency' => 'Solve addition problems.',
        ]);
    }

    public function test_save_questions_warns_before_importing_duplicates_and_allows_explicit_confirmation(): void
    {
        [$teacherId, $classId] = $this->createTeacherClass();
        DB::table('questions')->insert($this->questionRow($classId, 'What is the capital of France?'));
        $payload = [
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'quiz',
            'quarter' => 2,
            'sequence_number' => 1,
            'append' => true,
            'questions' => [[
                'question' => 'What is the capital of France',
                'choice_a' => 'A',
                'choice_b' => 'B',
                'choice_c' => 'C',
                'choice_d' => 'D',
                'answer' => 'A',
            ]],
        ];

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/save_questions.php', $payload)
            ->assertStatus(409)
            ->assertJsonPath('duplicate_count', 1)
            ->assertJsonPath('duplicate_warnings.0.kind', 'exact');
        $this->assertDatabaseCount('questions', 1);

        $payload['confirm_duplicates'] = true;
        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/save_questions.php', $payload)
            ->assertOk()
            ->assertJsonPath('inserted', 1);
        $this->assertDatabaseCount('questions', 2);
    }

    public function test_save_questions_uploads_exam_and_quiz_sets_to_multiple_selected_classes(): void
    {
        [$teacherId, $firstClassId] = $this->createTeacherClass();
        $secondClassId = DB::table('classes')->insertGetId([
            'name' => 'Grade 8',
            'section' => 'Grade 8',
            'teacher_id' => $teacherId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/save_questions.php', [
                'class_ids' => [$firstClassId, $secondClassId],
                'subject' => 'math',
                'type' => 'quiz',
                'quarter' => 3,
                'sequence_number' => 2,
                'questions' => [[
                    'question' => 'Shared question?',
                    'choice_a' => 'A',
                    'choice_b' => 'B',
                    'choice_c' => 'C',
                    'choice_d' => 'D',
                    'answer' => 'A',
                ]],
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('inserted', 2)
            ->assertJsonPath('message', '1 question(s) saved successfully to 2 classes');

        $this->assertDatabaseHas('questions', [
            'class_id' => $firstClassId,
            'question' => 'Shared question?',
            'quarter' => 3,
            'sequence_number' => 2,
        ]);
        $this->assertDatabaseHas('questions', [
            'class_id' => $secondClassId,
            'question' => 'Shared question?',
            'quarter' => 3,
            'sequence_number' => 2,
        ]);

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/save_questions.php', [
                'class_ids' => [$firstClassId, $secondClassId],
                'subject' => 'math',
                'type' => 'exam',
                'quarter' => 4,
                'sequence_number' => 3,
                'questions' => [[
                    'question' => 'Shared exam question?',
                    'choice_a' => 'A',
                    'choice_b' => 'B',
                    'choice_c' => 'C',
                    'choice_d' => 'D',
                    'answer' => 'A',
                ]],
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('inserted', 2);

        $this->assertDatabaseHas('questions', [
            'class_id' => $firstClassId,
            'question' => 'Shared exam question?',
            'quarter' => 4,
            'sequence_number' => 3,
        ]);
        $this->assertDatabaseHas('questions', [
            'class_id' => $secondClassId,
            'question' => 'Shared exam question?',
            'quarter' => 4,
            'sequence_number' => 3,
        ]);
        $this->assertDatabaseCount('exam_access_codes', 2);
    }

    public function test_exam_code_is_created_for_the_set_and_redeeming_it_unlocks_only_that_exam(): void
    {
        [$teacherId, $classId] = $this->createTeacherClass();
        $studentId = DB::table('users')->insertGetId([
            'first_name' => 'Test',
            'last_name' => 'Student',
            'email' => 'exam-code-student@example.test',
            'password' => 'unused',
            'role' => 'student',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('class_students')->insert([
            'class_id' => $classId,
            'student_id' => $studentId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/save_questions.php', [
                'class_id' => $classId,
                'subject' => 'math',
                'type' => 'exam',
                'quarter' => 2,
                'sequence_number' => 3,
                'questions' => [[
                    'question' => 'Which choice is correct?',
                    'choice_a' => 'A',
                    'choice_b' => 'B',
                    'choice_c' => 'C',
                    'choice_d' => 'D',
                    'answer' => 'A',
                ]],
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->withSession(['user_role' => 'guest'])
            ->getJson('/api/get_question?class_id=' . $classId . '&subject=math&type=exam&quarter=2&sequence_number=3')
            ->assertForbidden();
        $this->getJson('/api/get_question?subject=math&type=exam&quarter=2&sequence_number=3')
            ->assertOk()
            ->assertJsonPath('completed', true);

        $this->withSession(['user_id' => $studentId, 'user_role' => 'student'])
            ->getJson('/api/get_question?class_id=' . $classId . '&subject=math&type=exam&quarter=2&sequence_number=3')
            ->assertForbidden();

        $codeResponse = $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/get_exam_codes', [
                'class_ids' => [$classId],
                'subject' => 'math',
                'quarter' => 2,
                'sequence_number' => 3,
            ])
            ->assertOk()
            ->assertJsonPath('success', true);
        $code = $codeResponse->json('codes.0.code');
        $this->assertMatchesRegularExpression('/^\d{8}$/', $code);

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/get_exam_codes', [
                'class_ids' => [$classId],
                'subject' => 'math',
                'quarter' => 2,
                'sequence_number' => 3,
            ])
            ->assertOk()
            ->assertJsonPath('codes.0.code', $code);

        $this->withSession(['user_id' => $studentId, 'user_role' => 'student'])
            ->getJson('/backend/get_quiz_numbers.php?class_id=' . $classId . '&subject=math&type=exam&quarter=2')
            ->assertOk()
            ->assertExactJson(['quiz_numbers' => [3]]);

        $this->getJson('/backend/get_quiz_numbers.php?subject=math&type=exam&quarter=2')
            ->assertOk()
            ->assertExactJson(['quiz_numbers' => [3]]);

        $this->withSession(['user_id' => $studentId, 'user_role' => 'student'])
            ->getJson('/backend/game_csrf_token')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['token']);

        $this->postJson('/backend/redeem_exam_code', [
            'code' => $code,
            'subject' => 'math',
            'quarter' => 1,
        ])->assertUnprocessable();
        $this->postJson('/backend/redeem_exam_code', [
            'code' => $code,
            'subject' => 'math',
            'quarter' => 2,
            'sequence_number' => 4,
        ])->assertUnprocessable();
        $this->getJson('/backend/get_quiz_numbers.php?class_id=' . $classId . '&subject=math&type=exam&quarter=2')
            ->assertOk()
            ->assertExactJson(['quiz_numbers' => [3]]);

        $this->postJson('/backend/redeem_exam_code', [
            'code' => $code,
            'subject' => 'math',
            'quarter' => 2,
            'sequence_number' => 3,
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('exam.class_id', $classId)
            ->assertJsonPath('exam.subject', 'math')
            ->assertJsonPath('exam.quarter', 2)
            ->assertJsonPath('exam.sequence_number', 3);

        $this->getJson('/backend/get_quiz_numbers.php?class_id=' . $classId . '&subject=math&type=exam&quarter=2')
            ->assertOk()
            ->assertExactJson(['quiz_numbers' => [3]]);
        $this->getJson('/api/get_question?class_id=' . $classId . '&subject=math&type=exam&quarter=2&sequence_number=3')
            ->assertOk()
            ->assertJsonPath('question', 'Which choice is correct?');
        $this->getJson('/api/get_question?class_id=' . $classId . '&subject=math&type=exam&quarter=2&sequence_number=4')
            ->assertForbidden();
    }

    public function test_save_questions_rejects_all_classes_if_any_selected_class_is_not_owned(): void
    {
        [$teacherId, $ownedClassId] = $this->createTeacherClass();
        $otherTeacherId = DB::table('users')->insertGetId([
            'first_name' => 'Other',
            'last_name' => 'Teacher',
            'email' => 'other-class-owner@example.test',
            'password' => 'unused',
            'role' => 'teacher',
            'subject' => 'math',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $otherClassId = DB::table('classes')->insertGetId([
            'name' => 'Other Grade',
            'section' => 'Other Grade',
            'teacher_id' => $otherTeacherId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/save_questions.php', [
                'class_ids' => [$ownedClassId, $otherClassId],
                'subject' => 'math',
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => 1,
                'questions' => [[
                    'question' => 'Unauthorized target?',
                    'choice_a' => 'A',
                    'choice_b' => 'B',
                    'choice_c' => 'C',
                    'choice_d' => 'D',
                    'answer' => 'A',
                ]],
            ])
            ->assertNotFound()
            ->assertJsonPath('success', false);

        $this->assertDatabaseCount('questions', 0);
    }

    public function test_save_questions_replaces_existing_set_without_csv_import(): void
    {
        [$teacherId, $classId] = $this->createTeacherClass();
        DB::table('questions')->insert($this->questionRow($classId, 'Existing question?'));

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->postJson('/backend/save_questions.php', [
                'class_id' => $classId,
                'subject' => 'math',
                'type' => 'quiz',
                'quarter' => 2,
                'sequence_number' => 1,
                'append' => false,
                'questions' => [[
                    'question' => 'Replacement question?',
                    'choice_a' => 'A',
                    'choice_b' => 'B',
                    'choice_c' => 'C',
                    'choice_d' => 'D',
                    'answer' => 'B',
                ]],
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('inserted', 1);

        $this->assertDatabaseCount('questions', 2);
        $this->assertNotNull(DB::table('questions')->where('question', 'Existing question?')->value('archived_at'));
        $this->assertDatabaseHas('questions', ['question' => 'Replacement question?']);
    }

    public function test_teacher_cannot_upload_to_another_teachers_class(): void
    {
        [$teacherId, $classId] = $this->createTeacherClass();
        $otherTeacherId = DB::table('users')->insertGetId([
            'first_name' => 'Other',
            'last_name' => 'Teacher',
            'email' => 'other-teacher@example.test',
            'password' => 'unused',
            'role' => 'teacher',
            'subject' => 'math',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('classes')->where('id', $classId)->update(['teacher_id' => $otherTeacherId]);

        $this->withSession(['user_id' => $teacherId, 'user_role' => 'teacher'])
            ->post('/backend/bulk_upload_questions.php', [
                'class_id' => $classId,
                'subject' => 'math',
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => 1,
                'questions_file' => UploadedFile::fake()->createWithContent(
                    'questions.csv',
                    "question,choice_a,choice_b,choice_c,choice_d,answer\nQuestion?,A,B,C,D,A\n"
                ),
            ], ['Accept' => 'application/json'])
            ->assertNotFound()
            ->assertJsonPath('success', false);

        $this->assertDatabaseCount('questions', 0);
    }

    public function test_non_teacher_cannot_upload_questions(): void
    {
        [, $classId] = $this->createTeacherClass();

        $this->withSession(['user_id' => 999, 'user_role' => 'student'])
            ->post('/backend/bulk_upload_questions.php', [
                'class_id' => $classId,
                'subject' => 'english',
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => 1,
                'questions_file' => UploadedFile::fake()->createWithContent(
                    'questions.csv',
                    "question,choice_a,choice_b,choice_c,choice_d,answer\nQuestion?,A,B,C,D,A\n"
                ),
            ], ['Accept' => 'application/json'])
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->assertDatabaseCount('questions', 0);
    }

    private function createTeacherClass(): array
    {
        $teacherId = DB::table('users')->insertGetId([
            'first_name' => 'Test',
            'last_name' => 'Teacher',
            'email' => 'teacher@example.test',
            'password' => 'unused',
            'role' => 'teacher',
            'subject' => 'math',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $classId = DB::table('classes')->insertGetId([
            'name' => 'Grade 7',
            'section' => 'Grade 7',
            'teacher_id' => $teacherId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [$teacherId, $classId];
    }

    private function questionRow(int $classId, string $question): array
    {
        return [
            'class_id' => $classId,
            'subject' => 'math',
            'type' => 'quiz',
            'quarter' => 2,
            'sequence_number' => 1,
            'question' => $question,
            'choice_a' => 'A',
            'choice_b' => 'B',
            'choice_c' => 'C',
            'choice_d' => 'D',
            'answer' => 'A',
            'topic' => null,
            'learning_competency' => null,
            'archived_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
