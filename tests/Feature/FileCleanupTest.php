<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileCleanupTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_classroom_removes_material_assignment_and_submission_files(): void
    {
        Storage::fake('public');

        $classroom = Classroom::factory()->create();
        $student = User::factory()->student()->create();
        $classroom->students()->attach($student);

        $material = Material::factory()->for($classroom)->create([
            'file_path' => 'materials/notes.pdf',
        ]);

        $assignment = Assignment::factory()->for($classroom)->create([
            'attachment_path' => 'assignments/brief.pdf',
        ]);

        $submission = Submission::factory()->for($assignment)->for($student, 'student')->create([
            'file_path' => 'submissions/answer.pdf',
        ]);

        Storage::disk('public')->put($material->file_path, 'material');
        Storage::disk('public')->put($assignment->attachment_path, 'brief');
        Storage::disk('public')->put($submission->file_path, 'answer');

        $this->actingAs($classroom->teacher)
            ->delete(route('classrooms.destroy', $classroom))
            ->assertRedirect(route('classrooms.index'));

        Storage::disk('public')->assertMissing($material->file_path);
        Storage::disk('public')->assertMissing($assignment->attachment_path);
        Storage::disk('public')->assertMissing($submission->file_path);

        $this->assertDatabaseMissing('classrooms', ['id' => $classroom->id]);
        $this->assertDatabaseMissing('materials', ['id' => $material->id]);
        $this->assertDatabaseMissing('assignments', ['id' => $assignment->id]);
        $this->assertDatabaseMissing('submissions', ['id' => $submission->id]);
    }

    public function test_deleting_assignment_removes_its_attachment_and_submission_files(): void
    {
        Storage::fake('public');

        $classroom = Classroom::factory()->create();
        $student = User::factory()->student()->create();
        $classroom->students()->attach($student);

        $assignment = Assignment::factory()->for($classroom)->create([
            'attachment_path' => 'assignments/brief.pdf',
        ]);

        $submission = Submission::factory()->for($assignment)->for($student, 'student')->create([
            'file_path' => 'submissions/answer.pdf',
        ]);

        Storage::disk('public')->put($assignment->attachment_path, 'brief');
        Storage::disk('public')->put($submission->file_path, 'answer');

        $this->actingAs($classroom->teacher)
            ->delete(route('assignments.destroy', [$classroom, $assignment]))
            ->assertRedirect(route('classrooms.show', $classroom));

        Storage::disk('public')->assertMissing($assignment->attachment_path);
        Storage::disk('public')->assertMissing($submission->file_path);

        $this->assertDatabaseMissing('assignments', ['id' => $assignment->id]);
        $this->assertDatabaseMissing('submissions', ['id' => $submission->id]);
    }

    public function test_deleting_teacher_account_removes_classroom_files(): void
    {
        Storage::fake('public');

        $classroom = Classroom::factory()->create();

        $material = Material::factory()->for($classroom)->create([
            'file_path' => 'materials/notes.pdf',
        ]);

        $assignment = Assignment::factory()->for($classroom)->create([
            'attachment_path' => 'assignments/brief.pdf',
        ]);

        Storage::disk('public')->put($material->file_path, 'material');
        Storage::disk('public')->put($assignment->attachment_path, 'brief');

        $this->actingAs($classroom->teacher)
            ->delete('/profile', ['password' => 'password'])
            ->assertRedirect('/');

        Storage::disk('public')->assertMissing($material->file_path);
        Storage::disk('public')->assertMissing($assignment->attachment_path);

        $this->assertDatabaseMissing('classrooms', ['id' => $classroom->id]);
    }

    public function test_deleting_student_account_removes_submission_file(): void
    {
        Storage::fake('public');

        $classroom = Classroom::factory()->create();
        $student = User::factory()->student()->create();
        $classroom->students()->attach($student);

        $assignment = Assignment::factory()->for($classroom)->create();
        $submission = Submission::factory()->for($assignment)->for($student, 'student')->create([
            'file_path' => 'submissions/answer.pdf',
        ]);

        Storage::disk('public')->put($submission->file_path, 'answer');

        $this->actingAs($student)
            ->delete('/profile', ['password' => 'password'])
            ->assertRedirect('/');

        Storage::disk('public')->assertMissing($submission->file_path);

        $this->assertDatabaseMissing('submissions', ['id' => $submission->id]);
    }
}
