<?php

namespace Tests\Feature;

use App\Models\Classroom;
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
}
