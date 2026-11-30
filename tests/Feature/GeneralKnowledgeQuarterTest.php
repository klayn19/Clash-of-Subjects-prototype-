<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class GeneralKnowledgeQuarterTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id')->nullable();
            $table->string('subject');
            $table->unsignedTinyInteger('quarter');
            $table->unsignedInteger('sequence_number')->default(1);
            $table->string('type');
            $table->string('difficulty')->nullable();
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
        });
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('role');
            $table->string('section')->nullable();
        });
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('section')->nullable();
        });
        Schema::create('class_students', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('student_id');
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
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('assessment_question_answers');
        Schema::dropIfExists('class_students');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('users');
        Schema::dropIfExists('questions');

        parent::tearDown();
    }

    public function test_gk_arena_returns_up_to_20_shared_quiz_and_exam_questions_for_the_subject(): void
    {
        $firstQuestionId = $this->createQuestion('math', 1);
        $otherSectionId = $this->createQuestion('math', 2, null, 'exam', 42);
        $thirdQuarterId = $this->createQuestion('math', 3);
        $otherSubjectId = $this->createQuestion('science', 2);
        $this->createQuestion('math', 2, null, 'quizbee');
        $moreQuestionIds = [];
        for ($i = 0; $i < 23; $i++) {
            $moreQuestionIds[] = $this->createQuestion('math', ($i % 4) + 1, null, $i % 2 ? 'quiz' : 'exam');
        }

        $response = $this->getJson('/api/general-knowledge/questions?subject=math&quarter=2')
            ->assertOk()
            ->assertJsonPath('subject', 'math')
            ->assertJsonCount(20, 'questions')
            ->assertJsonMissing(['id' => $otherSubjectId]);

        $returnedIds = collect($response->json('questions'))->pluck('id')->all();
        $allowedIds = array_merge([$firstQuestionId, $thirdQuarterId], $moreQuestionIds);
        $this->assertCount(20, $returnedIds);
        $this->assertEmpty(array_diff($returnedIds, $allowedIds));
        $this->assertNotContains($otherSectionId, $returnedIds);
    }

    public function test_difficulty_uses_first_take_correct_rate_and_keeps_unrated_questions_available(): void
    {
        $classId = DB::table('classes')->insertGetId(['section' => 'Grade 7']);
        $studentIds = [];
        for ($i = 0; $i < 10; $i++) {
            $studentId = DB::table('users')->insertGetId(['role' => 'student', 'section' => 'Grade 7']);
            $studentIds[] = $studentId;
            DB::table('class_students')->insert(['class_id' => $classId, 'student_id' => $studentId]);
        }

        $easyId = $this->createQuestion('math', 1, null, 'quiz', $classId);
        $mediumId = $this->createQuestion('math', 1, null, 'quiz', $classId);
        $hardId = $this->createQuestion('math', 1, null, 'quiz', $classId);
        $unratedId = $this->createQuestion('math', 1, null, 'quiz', $classId);

        $this->recordFirstTakeAnswers($easyId, $classId, $studentIds, 7);
        $this->recordFirstTakeAnswers($mediumId, $classId, $studentIds, 4);
        $this->recordFirstTakeAnswers($hardId, $classId, $studentIds, 3);

        $this->getJson('/api/general-knowledge/questions?subject=math&difficulty=easy')
            ->assertOk()
            ->assertJsonFragment(['id' => $easyId])
            ->assertJsonFragment(['id' => $unratedId])
            ->assertJsonMissing(['id' => $mediumId])
            ->assertJsonMissing(['id' => $hardId]);

        $this->getJson('/api/general-knowledge/questions?subject=math&difficulty=medium')
            ->assertOk()
            ->assertJsonFragment(['id' => $mediumId])
            ->assertJsonFragment(['id' => $unratedId])
            ->assertJsonMissing(['id' => $easyId])
            ->assertJsonMissing(['id' => $hardId]);

        $this->getJson('/api/general-knowledge/questions?subject=math&difficulty=hard')
            ->assertOk()
            ->assertJsonFragment(['id' => $hardId])
            ->assertJsonFragment(['id' => $unratedId])
            ->assertJsonMissing(['id' => $easyId])
            ->assertJsonMissing(['id' => $mediumId]);
    }

    public function test_student_gets_quiz_questions_from_all_sections_but_not_class_exams_without_a_code(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'role' => 'student',
            'section' => 'Grade 7',
        ]);
        $studentClassId = DB::table('classes')->insertGetId(['section' => 'Grade 7']);
        $otherClassId = DB::table('classes')->insertGetId(['section' => 'Grade 8']);
        $membershipClassId = DB::table('classes')->insertGetId(['section' => 'Grade 7 - Math']);
        $sharedQuizId = $this->createQuestion('math', 3);
        $sectionQuizId = $this->createQuestion('math', 3, null, 'quiz', $studentClassId);
        $sectionExamId = $this->createQuestion('math', 3, null, 'exam', $studentClassId);
        $membershipExamId = $this->createQuestion('math', 3, null, 'exam', $membershipClassId);
        $otherSectionId = $this->createQuestion('math', 4, null, 'exam', $otherClassId);
        $this->createQuestion('science', 3, null, 'exam', $studentClassId);
        $otherQuarterId = $this->createQuestion('math', 4, null, 'exam', $studentClassId);
        DB::table('class_students')->insert([
            'class_id' => $membershipClassId,
            'student_id' => $studentId,
        ]);

        $response = $this->withSession(['user_id' => $studentId, 'user_role' => 'student'])
            ->getJson('/api/general-knowledge/questions?subject=math&quarter=3')
            ->assertOk()
            ->assertJsonCount(2, 'questions');

        $returnedIds = collect($response->json('questions'))->pluck('id')->all();
        $this->assertContains($sharedQuizId, $returnedIds);
        $this->assertContains($sectionQuizId, $returnedIds);
        $this->assertNotContains($sectionExamId, $returnedIds);
        $this->assertNotContains($membershipExamId, $returnedIds);
        $this->assertNotContains($otherSectionId, $returnedIds);
        $this->assertNotContains($otherQuarterId, $returnedIds);
    }

    public function test_exam_code_limits_gk_and_multiplayer_exam_questions_to_the_matching_set(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'role' => 'student',
            'section' => 'Grade 7',
        ]);
        $classId = DB::table('classes')->insertGetId(['section' => 'Grade 7']);
        $otherClassId = DB::table('classes')->insertGetId(['section' => 'Grade 8']);
        $matchingId = $this->createQuestion('math', 3, null, 'exam', $classId, 2);
        $wrongSequenceId = $this->createQuestion('math', 3, null, 'exam', $classId, 3);
        $wrongSubjectId = $this->createQuestion('science', 3, null, 'exam', $classId, 2);
        $wrongClassId = $this->createQuestion('math', 3, null, 'exam', $otherClassId, 2);
        $session = [
            'user_id' => $studentId,
            'user_role' => 'student',
            'exam_access' => [
                'class_id' => $classId,
                'subject' => 'math',
                'quarter' => 3,
                'sequence_number' => 2,
            ],
        ];

        $response = $this->withSession($session)
            ->getJson('/api/general-knowledge/questions?subject=math')
            ->assertOk()
            ->assertJsonCount(1, 'questions')
            ->assertJsonFragment(['id' => $matchingId]);

        $this->assertNotContains($wrongSequenceId, collect($response->json('questions'))->pluck('id')->all());
        $this->assertNotContains($wrongSubjectId, collect($response->json('questions'))->pluck('id')->all());
        $this->assertNotContains($wrongClassId, collect($response->json('questions'))->pluck('id')->all());

        $this->withSession($session)
            ->getJson('/api/generate_ai_question')
            ->assertOk()
            ->assertJsonPath('id', $matchingId);
    }

    public function test_gk_arena_question_lookup_accepts_capitalized_quiz_and_exam_types(): void
    {
        $quizId = $this->createQuestion('math', 2);
        $examId = $this->createQuestion('math', 2, null, 'exam');
        DB::table('questions')->where('id', $quizId)->update(['type' => 'Quiz']);
        DB::table('questions')->where('id', $examId)->update(['type' => 'Exam']);

        $this->getJson('/api/general-knowledge/questions?subject=math&quarter=2')
            ->assertOk()
            ->assertJsonCount(2, 'questions')
            ->assertJsonFragment(['id' => $quizId])
            ->assertJsonFragment(['id' => $examId]);
    }

    public function test_student_without_section_can_get_questions_from_other_sections(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'role' => 'student',
            'section' => null,
        ]);
        $otherSectionId = $this->createQuestion(
            'math',
            1,
            null,
            'quiz',
            DB::table('classes')->insertGetId(['section' => 'Grade 8'])
        );

        $this->withSession(['user_id' => $studentId, 'user_role' => 'student'])
            ->getJson('/api/general-knowledge/questions?subject=math&quarter=1')
            ->assertOk()
            ->assertJsonFragment(['id' => $otherSectionId]);
    }

    public function test_quarter_is_ignored_when_loading_gk_arena_questions(): void
    {
        $this->createQuestion('math', 2);

        $this->getJson('/api/general-knowledge/questions?subject=math')
            ->assertOk();

        $this->getJson('/api/general-knowledge/questions?subject=math&quarter=not-a-quarter')
            ->assertOk();
    }

    public function test_question_answers_are_returned_as_uppercase_letters(): void
    {
        $questionId = $this->createQuestion('math', 1);
        DB::table('questions')->where('id', $questionId)->update(['answer' => ' a ']);

        $this->getJson('/api/general-knowledge/questions?subject=math&quarter=1')
            ->assertOk()
            ->assertJsonPath('questions.0.answer', 'A');
    }

    public function test_answer_text_matching_choice_is_returned_as_its_letter(): void
    {
        $questionId = $this->createQuestion('math', 1);
        DB::table('questions')->where('id', $questionId)->update([
            'choice_a' => 'Headings and subheadings',
            'answer' => 'HEADINGS AND SUBHEADINGS',
        ]);

        $this->getJson('/api/general-knowledge/questions?subject=math&quarter=1')
            ->assertOk()
            ->assertJsonPath('questions.0.answer', 'A');

        $this->getJson('/api/generate_ai_question?subject=math')
            ->assertOk()
            ->assertJsonPath('answer', 'A');

        $this->getJson('/api/get_question?subject=math')
            ->assertOk()
            ->assertJsonPath('answer', 'A');
    }

    public function test_student_can_select_subjects_without_quarter_selection(): void
    {
        $this->withSession(['user_role' => 'student'])
            ->get('/student/general-knowledge')
            ->assertOk()
            ->assertSee('id="appDialogOverlay"', false)
            ->assertDontSee('alert(', false)
            ->assertDontSee("fetch('/api/save_score'", false)
            ->assertSee('not saved to My Grades')
            ->assertDontSee('stage-quarters')
            ->assertDontSee('CHOOSE A QUARTER')
            ->assertSee('CHOOSE YOUR DIFFICULTY')
            ->assertSee('startArena(\'easy\')', false)
            ->assertSee('startArena(\'medium\')', false)
            ->assertSee('startArena(\'hard\')', false)
            ->assertSee('selectSubject')
            ->assertSee('across all sections and quarters');
    }

    public function test_multiplayer_questions_ignore_subject_quarter_type_and_set_number_filters(): void
    {
        $allowedIds = [
            $this->createQuestion('english', 1, null, 'exam'),
            $this->createQuestion('math', 2, null, 'quiz'),
            $this->createQuestion('science', 3, null, 'exam'),
        ];
        $this->createQuestion('science', 4, null, 'quizbee');

        $firstQuestion = $this->getJson('/api/generate_ai_question?subject=math&quarter=5&sequence_number=999')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->json('id');
        $this->assertContains($firstQuestion, $allowedIds);

        $secondQuestion = $this->getJson(
            '/api/generate_ai_question?subject=math&quarter=5&sequence_number=999&answered=' . $firstQuestion
        )
            ->assertOk()
            ->assertJsonPath('success', true)
            ->json('id');

        $this->assertContains($secondQuestion, $allowedIds);
        $this->assertNotSame($firstQuestion, $secondQuestion);

        $this->getJson(
            '/api/generate_ai_question?answered=' . $firstQuestion . ',' . $secondQuestion . ',' . $allowedIds[2]
        )
            ->assertNotFound()
            ->assertJsonPath('success', false);
    }

    public function test_multiplayer_questions_are_limited_to_the_students_sections_and_shared_questions(): void
    {
        $studentId = DB::table('users')->insertGetId([
            'role' => 'student',
            'section' => 'Grade 7',
        ]);
        $studentClassId = DB::table('classes')->insertGetId(['section' => 'Grade 7']);
        $otherClassId = DB::table('classes')->insertGetId(['section' => 'Grade 8']);
        $ownedQuestionId = $this->createQuestion('english', 1, null, 'exam', $studentClassId);
        $sharedQuestionId = $this->createQuestion('science', 2);
        $otherQuestionId = $this->createQuestion('math', 3, null, 'quiz', $otherClassId);

        $response = $this->withSession(['user_id' => $studentId, 'user_role' => 'student'])
            ->getJson('/api/generate_ai_question?quarter=4')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonMissing(['id' => $otherQuestionId]);

        $this->assertSame($sharedQuestionId, $response->json('id'));
        $this->assertDatabaseHas('questions', ['id' => $ownedQuestionId]);
        $this->assertNotSame($ownedQuestionId, $response->json('id'));
        $this->assertDatabaseHas('questions', ['id' => $sharedQuestionId]);
    }

    public function test_exam_question_lookup_keeps_the_selected_subject_type_and_quarter(): void
    {
        $matchingId = $this->createQuestion('english', 1, null, 'exam');
        $this->createQuestion('math', 1, null, 'exam');
        $this->createQuestion('science', 1, null, 'exam');
        $this->createQuestion('english', 2, null, 'exam');
        $this->createQuestion('english', 1, null, 'quiz');

        $this->getJson('/api/get_question?subject=English&type=exam&quarter=1')
            ->assertOk()
            ->assertJsonPath('id', $matchingId);
    }

    public function test_exam_question_lookup_does_not_fall_back_to_a_different_subject_or_quarter(): void
    {
        $this->createQuestion('math', 1, null, 'exam');
        $this->createQuestion('science', 1, null, 'exam');
        $this->createQuestion('english', 2, null, 'exam');
        $this->createQuestion('english', 1, null, 'quiz');

        $this->getJson('/api/get_question?subject=english&type=exam&quarter=1')
            ->assertOk()
            ->assertJsonPath('completed', true);
    }

    public function test_gameplay_cycles_through_all_quiz_questions_for_the_class_and_shared_pool(): void
    {
        $classQuestionId = $this->createQuestion('math', 1, null, 'quiz', 7);
        $sharedQuestionId = $this->createQuestion('math', 1);
        $this->createQuestion('math', 1, null, 'quiz', 8);
        $this->createQuestion('math', 1, null, 'exam', 7);

        $firstQuestion = $this->getJson('/api/get_question?class_id=7&subject=math&quarter=1')
            ->assertOk()
            ->assertJsonPath('total_questions', 2)
            ->json('id');

        $secondQuestion = $this->getJson(
            '/api/get_question?class_id=7&subject=math&quarter=1&answered=' . $firstQuestion
        )
            ->assertOk()
            ->assertJsonPath('total_questions', 2)
            ->assertJsonPath('is_last', true)
            ->json('id');

        $this->assertEqualsCanonicalizing(
            [$classQuestionId, $sharedQuestionId],
            [$firstQuestion, $secondQuestion]
        );

        $this->getJson(
            '/api/get_question?class_id=7&subject=math&quarter=1&answered=' . $firstQuestion . ',' . $secondQuestion
        )
            ->assertOk()
            ->assertJsonPath('completed', true);
    }

    public function test_gameplay_question_lookup_rejects_an_unknown_subject(): void
    {
        $this->createQuestion('math', 1, null, 'exam');

        $this->getJson('/api/get_question?subject=history&type=exam&quarter=1')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('subject');
    }

    private function createQuestion(
        string $subject,
        int $quarter,
        ?string $difficulty = null,
        string $type = 'quiz',
        ?int $classId = null,
        int $sequenceNumber = 1
    ): int
    {
        return DB::table('questions')->insertGetId([
            'class_id' => $classId,
            'subject' => $subject,
            'quarter' => $quarter,
            'sequence_number' => $sequenceNumber,
            'type' => $type,
            'difficulty' => $difficulty,
            'question' => 'Sample question',
            'choice_a' => 'A',
            'choice_b' => 'B',
            'choice_c' => 'C',
            'choice_d' => 'D',
            'answer' => 'A',
            'explanation' => null,
        ]);
    }

    private function recordFirstTakeAnswers(int $questionId, int $classId, array $studentIds, int $correctCount): void
    {
        foreach (array_slice($studentIds, 0, $correctCount) as $studentId) {
            DB::table('assessment_question_answers')->insert([
                'student_id' => $studentId,
                'class_id' => $classId,
                'question_id' => $questionId,
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => 1,
                'selected_key' => 'A',
                'is_correct' => true,
            ]);
        }

        foreach (array_slice($studentIds, $correctCount, 1) as $studentId) {
            DB::table('assessment_question_answers')->insert([
                'student_id' => $studentId,
                'class_id' => $classId,
                'question_id' => $questionId,
                'type' => 'quiz',
                'quarter' => 1,
                'sequence_number' => 1,
                'selected_key' => 'B',
                'is_correct' => false,
            ]);
        }
    }
}
