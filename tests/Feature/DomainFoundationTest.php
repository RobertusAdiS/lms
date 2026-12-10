<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DomainFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_classroom_factory_creates_teacher_and_students_relation(): void
    {
        $classroom = Classroom::factory()->create();
        $student = User::factory()->student()->create();

        $classroom->students()->attach($student);

        $this->assertTrue($classroom->teacher->isTeacher());
        $this->assertSame($classroom->teacher_id, $classroom->teacher->id);
        $this->assertTrue($classroom->students->contains($student));
        $this->assertTrue($student->enrolledClassrooms->contains($classroom));
        $this->assertTrue($classroom->materials()->exists() === false);
        $this->assertTrue($classroom->assignments()->exists() === false);
    }

    public function test_generate_join_code_is_six_characters_and_unique(): void
    {
        $code = Classroom::generateJoinCode();

        $this->assertMatchesRegularExpression('/^[A-Z0-9]{6}$/', $code);

        $classrooms = Classroom::factory()->count(5)->create();

        $this->assertCount(5, $classrooms->pluck('join_code')->unique());
    }

    public function test_material_factory_and_classroom_relation(): void
    {
        $material = Material::factory()->create();

        $this->assertInstanceOf(Classroom::class, $material->classroom);
        $this->assertTrue($material->classroom->materials->contains($material));
    }

    public function test_assignment_factory_defaults_and_is_past_due(): void
    {
        $assignment = Assignment::factory()->create();

        $this->assertSame(100, $assignment->max_score);
        $this->assertInstanceOf(Carbon::class, $assignment->due_at);
        $this->assertFalse($assignment->isPastDue());
        $this->assertInstanceOf(Classroom::class, $assignment->classroom);

        $pastAssignment = Assignment::factory()->create(['due_at' => now()->subDay()]);

        $this->assertTrue($pastAssignment->isPastDue());
    }

    public function test_submission_factory_relations_and_is_graded(): void
    {
        $submission = Submission::factory()->create();

        $this->assertInstanceOf(Assignment::class, $submission->assignment);
        $this->assertInstanceOf(User::class, $submission->student);
        $this->assertFalse($submission->isGraded());
        $this->assertTrue($submission->assignment->submissions->contains($submission));
        $this->assertTrue($submission->student->submissions->contains($submission));

        $graded = Submission::factory()->create([
            'score' => 90,
            'feedback' => 'Nice work',
            'graded_at' => now(),
        ]);

        $this->assertTrue($graded->isGraded());
        $this->assertSame(90, $graded->score);
    }

    public function test_classroom_policy_rules(): void
    {
        $teacher = User::factory()->teacher()->create();
        $otherTeacher = User::factory()->teacher()->create();
        $student = User::factory()->student()->create();
        $outsider = User::factory()->student()->create();

        $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
        $classroom->students()->attach($student);

        $this->assertTrue($teacher->can('viewAny', Classroom::class));
        $this->assertTrue($student->can('viewAny', Classroom::class));

        $this->assertTrue($teacher->can('view', $classroom));
        $this->assertTrue($student->can('view', $classroom));
        $this->assertFalse($otherTeacher->can('view', $classroom));
        $this->assertFalse($outsider->can('view', $classroom));

        $this->assertTrue($teacher->can('create', Classroom::class));
        $this->assertFalse($student->can('create', Classroom::class));

        $this->assertTrue($teacher->can('update', $classroom));
        $this->assertTrue($teacher->can('delete', $classroom));
        $this->assertFalse($otherTeacher->can('update', $classroom));
        $this->assertFalse($otherTeacher->can('delete', $classroom));
        $this->assertFalse($student->can('update', $classroom));
    }

    public function test_material_and_assignment_policies_delegate_to_classroom(): void
    {
        $teacher = User::factory()->teacher()->create();
        $otherTeacher = User::factory()->teacher()->create();
        $student = User::factory()->student()->create();
        $outsider = User::factory()->student()->create();

        $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
        $classroom->students()->attach($student);

        $material = Material::factory()->create(['classroom_id' => $classroom->id]);
        $assignment = Assignment::factory()->create(['classroom_id' => $classroom->id]);

        $this->assertTrue($teacher->can('view', $material));
        $this->assertTrue($student->can('view', $material));
        $this->assertFalse($outsider->can('view', $material));

        $this->assertTrue($teacher->can('create', [Material::class, $classroom]));
        $this->assertFalse($otherTeacher->can('create', [Material::class, $classroom]));
        $this->assertFalse($student->can('create', [Material::class, $classroom]));

        $this->assertTrue($teacher->can('update', $material));
        $this->assertTrue($teacher->can('delete', $material));
        $this->assertFalse($otherTeacher->can('update', $material));
        $this->assertFalse($student->can('delete', $material));

        $this->assertTrue($teacher->can('view', $assignment));
        $this->assertTrue($student->can('view', $assignment));
        $this->assertFalse($outsider->can('view', $assignment));

        $this->assertTrue($teacher->can('create', [Assignment::class, $classroom]));
        $this->assertFalse($otherTeacher->can('create', [Assignment::class, $classroom]));
        $this->assertFalse($student->can('create', [Assignment::class, $classroom]));

        $this->assertTrue($teacher->can('update', $assignment));
        $this->assertTrue($teacher->can('delete', $assignment));
        $this->assertFalse($otherTeacher->can('delete', $assignment));
    }

    public function test_submission_policy_rules(): void
    {
        $teacher = User::factory()->teacher()->create();
        $otherTeacher = User::factory()->teacher()->create();
        $student = User::factory()->student()->create();
        $outsider = User::factory()->student()->create();

        $classroom = Classroom::factory()->create(['teacher_id' => $teacher->id]);
        $classroom->students()->attach($student);

        $assignment = Assignment::factory()->create(['classroom_id' => $classroom->id]);
        $submission = Submission::factory()->create([
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
        ]);

        $this->assertTrue($teacher->can('view', $submission));
        $this->assertTrue($student->can('view', $submission));
        $this->assertFalse($outsider->can('view', $submission));
        $this->assertFalse($otherTeacher->can('view', $submission));

        $this->assertTrue($student->can('create', [Submission::class, $assignment]));
        $this->assertFalse($outsider->can('create', [Submission::class, $assignment]));
        $this->assertFalse($teacher->can('create', [Submission::class, $assignment]));

        $this->assertTrue($student->can('update', $submission));
        $this->assertFalse($outsider->can('update', $submission));
        $this->assertFalse($teacher->can('update', $submission));

        $this->assertTrue($teacher->can('grade', $submission));
        $this->assertFalse($student->can('grade', $submission));
        $this->assertFalse($otherTeacher->can('grade', $submission));
    }
}
