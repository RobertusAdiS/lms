<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_create_assignment(): void
    {
        $classroom = Classroom::factory()->create();
        $dueAt = now()->addWeek();

        $response = $this->actingAs($classroom->teacher)->post(route('assignments.store', $classroom), [
            'title' => 'Essay 1',
            'instructions' => 'Write 500 words about your favorite book.',
            'due_at' => $dueAt->format('Y-m-d H:i:s'),
            'max_score' => 50,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('assignments', [
            'classroom_id' => $classroom->id,
            'title' => 'Essay 1',
            'max_score' => 50,
        ]);
    }

    public function test_student_cannot_create_assignment(): void
    {
        $classroom = Classroom::factory()->create();
        $student = User::factory()->student()->create();
        $classroom->students()->attach($student);

        $this->actingAs($student)->post(route('assignments.store', $classroom), [
            'title' => 'Sneaky Assignment',
            'due_at' => now()->addWeek()->format('Y-m-d H:i:s'),
            'max_score' => 100,
        ])->assertForbidden();

        $this->assertDatabaseMissing('assignments', ['title' => 'Sneaky Assignment']);
    }

    public function test_assignment_max_score_must_be_at_least_one(): void
    {
        $classroom = Classroom::factory()->create();

        $this->actingAs($classroom->teacher)->post(route('assignments.store', $classroom), [
            'title' => 'Invalid Assignment',
            'due_at' => now()->addWeek()->format('Y-m-d H:i:s'),
            'max_score' => 0,
        ])->assertSessionHasErrors('max_score');

        $this->assertDatabaseMissing('assignments', ['title' => 'Invalid Assignment']);
    }

    public function test_max_score_cannot_be_lowered_below_a_recorded_score(): void
    {
        $classroom = Classroom::factory()->create();
        $assignment = Assignment::factory()->for($classroom)->create(['max_score' => 100]);
        $student = User::factory()->student()->create();
        $classroom->students()->attach($student);

        Submission::factory()->for($assignment)->for($student, 'student')->create([
            'score' => 80,
            'graded_at' => now(),
        ]);

        $this->actingAs($classroom->teacher)
            ->put(route('assignments.update', [$classroom, $assignment]), [
                'title' => $assignment->title,
                'instructions' => $assignment->instructions,
                'due_at' => $assignment->due_at->format('Y-m-d H:i:s'),
                'max_score' => 50,
            ])
            ->assertSessionHasErrors('max_score');

        $this->assertSame(100, $assignment->refresh()->max_score);
    }

    public function test_max_score_can_be_lowered_to_the_highest_recorded_score(): void
    {
        $classroom = Classroom::factory()->create();
        $assignment = Assignment::factory()->for($classroom)->create(['max_score' => 100]);
        $student = User::factory()->student()->create();
        $classroom->students()->attach($student);

        Submission::factory()->for($assignment)->for($student, 'student')->create([
            'score' => 80,
            'graded_at' => now(),
        ]);

        $this->actingAs($classroom->teacher)
            ->put(route('assignments.update', [$classroom, $assignment]), [
                'title' => $assignment->title,
                'instructions' => $assignment->instructions,
                'due_at' => $assignment->due_at->format('Y-m-d H:i:s'),
                'max_score' => 80,
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(80, $assignment->refresh()->max_score);
    }
}
