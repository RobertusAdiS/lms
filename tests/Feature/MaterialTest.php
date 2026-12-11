<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MaterialTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_create_material_with_body(): void
    {
        $classroom = Classroom::factory()->create();

        $response = $this->actingAs($classroom->teacher)->post(route('materials.store', $classroom), [
            'title' => 'Week 1 Notes',
            'body' => 'Read chapter one.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('materials', [
            'classroom_id' => $classroom->id,
            'title' => 'Week 1 Notes',
            'body' => 'Read chapter one.',
        ]);
    }

    public function test_material_requires_body_or_file_or_link(): void
    {
        $classroom = Classroom::factory()->create();

        $response = $this->actingAs($classroom->teacher)->post(route('materials.store', $classroom), [
            'title' => 'Empty Material',
        ]);

        $response->assertSessionHasErrors('body');

        $this->assertDatabaseMissing('materials', ['title' => 'Empty Material']);
    }

    public function test_student_cannot_create_material(): void
    {
        $classroom = Classroom::factory()->create();
        $student = User::factory()->student()->create();
        $classroom->students()->attach($student);

        $this->actingAs($student)->post(route('materials.store', $classroom), [
            'title' => 'Sneaky Material',
            'body' => 'Nope.',
        ])->assertForbidden();

        $this->assertDatabaseMissing('materials', ['title' => 'Sneaky Material']);
    }

    public function test_student_can_view_material_in_joined_class(): void
    {
        $classroom = Classroom::factory()->create();
        $material = Material::factory()->for($classroom)->create(['title' => 'Visible Notes']);
        $student = User::factory()->student()->create();
        $classroom->students()->attach($student);

        $this->actingAs($student)
            ->get(route('materials.show', [$classroom, $material]))
            ->assertOk()
            ->assertSee('Visible Notes');
    }

    public function test_teacher_can_create_material_with_file(): void
    {
        Storage::fake('public');

        $classroom = Classroom::factory()->create();

        $response = $this->actingAs($classroom->teacher)->post(route('materials.store', $classroom), [
            'title' => 'Slides',
            'file' => UploadedFile::fake()->create('slides.pdf', 200, 'application/pdf'),
        ]);

        $response->assertRedirect();

        $material = Material::where('title', 'Slides')->firstOrFail();

        $this->assertNotNull($material->file_path);
        Storage::disk('public')->assertExists($material->file_path);
    }

    public function test_teacher_can_update_material(): void
    {
        $classroom = Classroom::factory()->create();
        $material = Material::factory()->for($classroom)->create([
            'title' => 'Old Title',
            'body' => 'Old body',
        ]);

        $this->actingAs($classroom->teacher)
            ->put(route('materials.update', [$classroom, $material]), [
                'title' => 'New Title',
                'body' => 'New body',
            ])
            ->assertRedirect(route('materials.show', [$classroom, $material]));

        $this->assertDatabaseHas('materials', [
            'id' => $material->id,
            'title' => 'New Title',
            'body' => 'New body',
        ]);
    }
}
