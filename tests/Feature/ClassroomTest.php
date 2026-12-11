<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassroomTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_create_classroom_and_join_code_generated(): void
    {
        $teacher = User::factory()->teacher()->create();

        $response = $this->actingAs($teacher)->post('/classrooms', [
            'name' => 'Algebra 101',
            'description' => 'An introduction to algebra.',
        ]);

        $response->assertRedirect();

        $classroom = Classroom::where('name', 'Algebra 101')->firstOrFail();

        $this->assertSame($teacher->id, $classroom->teacher_id);
        $this->assertMatchesRegularExpression('/^[A-Z0-9]{6}$/', $classroom->join_code);
    }

    public function test_student_can_join_classroom_by_code(): void
    {
        $classroom = Classroom::factory()->create();
        $student = User::factory()->student()->create();

        $response = $this->actingAs($student)->post('/classrooms/join', [
            'join_code' => $classroom->join_code,
        ]);

        $response->assertRedirect(route('classrooms.show', $classroom));

        $this->assertDatabaseHas('classroom_user', [
            'classroom_id' => $classroom->id,
            'user_id' => $student->id,
        ]);
    }

    public function test_student_cannot_view_classroom_they_did_not_join(): void
    {
        $classroom = Classroom::factory()->create();
        $student = User::factory()->student()->create();

        $this->actingAs($student)->get(route('classrooms.show', $classroom))->assertForbidden();
    }

    public function test_student_cannot_create_classroom(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)->post('/classrooms', [
            'name' => 'Sneaky Class',
            'description' => 'Should not exist.',
        ])->assertForbidden();

        $this->assertDatabaseMissing('classrooms', ['name' => 'Sneaky Class']);
    }

    public function test_teacher_can_view_classrooms_index(): void
    {
        $teacher = User::factory()->teacher()->create();
        $classroom = Classroom::factory()->for($teacher, 'teacher')->create();

        $this->actingAs($teacher)->get(route('classrooms.index'))
            ->assertOk()
            ->assertSee($classroom->name);
    }

    public function test_student_can_view_joined_classroom(): void
    {
        $classroom = Classroom::factory()->create();
        $student = User::factory()->student()->create();
        $classroom->students()->attach($student);

        $this->actingAs($student)->get(route('classrooms.show', $classroom))
            ->assertOk()
            ->assertSee($classroom->name);
    }
}
