<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_dashboard_shows_ungraded_submission(): void
    {
        $classroom = Classroom::factory()->create();
        $assignment = Assignment::factory()->for($classroom)->create(['title' => 'Needs Grading Essay']);
        $student = User::factory()->student()->create();
        $classroom->students()->attach($student);

        Submission::factory()->for($assignment)->for($student, 'student')->create([
            'submitted_at' => now(),
            'graded_at' => null,
            'score' => null,
        ]);

        $this->actingAs($classroom->teacher)->get('/dashboard')
            ->assertOk()
            ->assertSee('Needs Grading Essay')
            ->assertSee('Needs grading');
    }

    public function test_student_dashboard_shows_upcoming_assignment(): void
    {
        $classroom = Classroom::factory()->create();
        Assignment::factory()->for($classroom)->create([
            'title' => 'Upcoming Project',
            'due_at' => now()->addWeek(),
        ]);
        $student = User::factory()->student()->create();
        $classroom->students()->attach($student);

        $this->actingAs($student)->get('/dashboard')
            ->assertOk()
            ->assertSee('Upcoming Project');
    }
}
