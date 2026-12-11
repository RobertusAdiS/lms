<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionAndGradingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create an assignment and a student enrolled in its classroom.
     *
     * @return array{0: Assignment, 1: User}
     */
    private function assignmentWithStudent(array $assignmentAttributes = []): array
    {
        $classroom = Classroom::factory()->create();
        $assignment = Assignment::factory()->for($classroom)->create($assignmentAttributes);
        $student = User::factory()->student()->create();
        $classroom->students()->attach($student);

        return [$assignment, $student];
    }

    public function test_student_can_submit_assignment_before_due(): void
    {
        [$assignment, $student] = $this->assignmentWithStudent(['due_at' => now()->addDay()]);

        $response = $this->actingAs($student)->post(route('submissions.store', $assignment), [
            'content' => 'My answer.',
        ]);

        $response->assertRedirect(route('assignments.show', [$assignment->classroom, $assignment]));

        $submission = Submission::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        $this->assertNotNull($submission->submitted_at);
        $this->assertNull($submission->score);
    }

    public function test_student_submission_requires_content_or_file(): void
    {
        [$assignment, $student] = $this->assignmentWithStudent(['due_at' => now()->addDay()]);

        $response = $this->actingAs($student)->post(route('submissions.store', $assignment), []);

        $response->assertSessionHasErrors('content');

        $this->assertDatabaseCount('submissions', 0);
    }

    public function test_resubmission_before_due_replaces_and_clears_grade(): void
    {
        [$assignment, $student] = $this->assignmentWithStudent(['due_at' => now()->addDay()]);

        $submission = Submission::factory()->for($assignment)->for($student, 'student')->create([
            'content' => 'Old answer',
            'score' => 80,
            'feedback' => 'Good work.',
            'graded_at' => now(),
        ]);

        $this->actingAs($student)->post(route('submissions.store', $assignment), [
            'content' => 'New answer',
        ])->assertRedirect(route('assignments.show', [$assignment->classroom, $assignment]));

        $submission->refresh();

        $this->assertSame('New answer', $submission->content);
        $this->assertNull($submission->score);
        $this->assertNull($submission->feedback);
        $this->assertNull($submission->graded_at);
        $this->assertNotNull($submission->submitted_at);
    }

    public function test_student_cannot_submit_after_due(): void
    {
        [$assignment, $student] = $this->assignmentWithStudent(['due_at' => now()->subDay()]);

        $this->actingAs($student)->post(route('submissions.store', $assignment), [
            'content' => 'Too late.',
        ])->assertForbidden();

        $this->assertDatabaseCount('submissions', 0);
    }

    public function test_teacher_can_grade_submission(): void
    {
        $submission = Submission::factory()->create(['score' => null, 'graded_at' => null]);
        $teacher = $submission->assignment->classroom->teacher;

        $this->actingAs($teacher)->put(route('grades.update', $submission), [
            'score' => 90,
            'feedback' => 'Well done.',
        ])->assertRedirect(route('grades.index', $submission->assignment));

        $submission->refresh();

        $this->assertSame(90, $submission->score);
        $this->assertSame('Well done.', $submission->feedback);
        $this->assertNotNull($submission->graded_at);
    }

    public function test_score_cannot_exceed_max_score(): void
    {
        $submission = Submission::factory()->create(['score' => null, 'graded_at' => null]);
        $teacher = $submission->assignment->classroom->teacher;
        $maxScore = $submission->assignment->max_score;

        $this->actingAs($teacher)->put(route('grades.update', $submission), [
            'score' => $maxScore + 1,
            'feedback' => 'Too many points.',
        ])->assertSessionHasErrors('score');

        $this->assertNull($submission->refresh()->score);
    }

    public function test_score_cannot_be_below_zero(): void
    {
        $submission = Submission::factory()->create(['score' => null, 'graded_at' => null]);
        $teacher = $submission->assignment->classroom->teacher;

        $this->actingAs($teacher)->put(route('grades.update', $submission), [
            'score' => -1,
            'feedback' => 'Negative points.',
        ])->assertSessionHasErrors('score');

        $this->assertNull($submission->refresh()->score);
    }

    public function test_student_cannot_grade_or_view_others_submission(): void
    {
        $classroom = Classroom::factory()->create();
        $assignment = Assignment::factory()->for($classroom)->create(['due_at' => now()->addDay()]);
        $studentA = User::factory()->student()->create();
        $studentB = User::factory()->student()->create();
        $classroom->students()->attach([$studentA->id, $studentB->id]);

        $submission = Submission::factory()->for($assignment)->for($studentB, 'student')->create();

        $this->actingAs($studentA)
            ->put(route('grades.update', $submission), ['score' => 50])
            ->assertForbidden();

        $this->actingAs($studentA)
            ->get(route('grades.show', $submission))
            ->assertForbidden();
    }
}
