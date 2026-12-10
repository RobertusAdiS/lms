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
        $this->markTestSkipped('Route/controller implemented in Task 4.');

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
}
