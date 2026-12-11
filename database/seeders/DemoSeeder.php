<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Seed the demo teacher, student, class, material, assignment, and grade.
     */
    public function run(): void
    {
        $teacher = User::updateOrCreate(
            ['email' => 'teacher@example.com'],
            [
                'name' => 'Demo Teacher',
                'password' => 'password',
                'role' => 'teacher',
                'email_verified_at' => now(),
            ],
        );

        $student = User::updateOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'Demo Student',
                'password' => 'password',
                'role' => 'student',
                'email_verified_at' => now(),
            ],
        );

        $classroom = Classroom::updateOrCreate(
            ['join_code' => 'DEMO01'],
            [
                'teacher_id' => $teacher->id,
                'name' => 'Introduction to Web Development',
                'description' => 'A sample class you can use to explore every feature of the LMS.',
            ],
        );

        $classroom->students()->syncWithoutDetaching([$student->id]);

        Material::updateOrCreate(
            [
                'classroom_id' => $classroom->id,
                'title' => 'Week 1: Course Outline',
            ],
            [
                'body' => 'Welcome to the class! This week we cover how the web works, the request/response cycle, and how to set up your development environment.',
                'file_path' => null,
                'link' => null,
            ],
        );

        $assignment = Assignment::updateOrCreate(
            [
                'classroom_id' => $classroom->id,
                'title' => 'Build a Personal Portfolio Page',
            ],
            [
                'instructions' => 'Create a single responsive page that introduces yourself. Include a short bio, a list of skills, and contact details. Submit the source files as a ZIP or paste a link in the text answer.',
                'due_at' => now()->addWeek(),
                'attachment_path' => null,
                'max_score' => 100,
            ],
        );

        Submission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'student_id' => $student->id,
            ],
            [
                'content' => 'My portfolio page uses semantic HTML and Tailwind CSS. It includes an about section, skills list, and a contact form.',
                'file_path' => null,
                'score' => 92,
                'feedback' => 'Great structure and clean styling. Add a screenshot of the page to make the submission even stronger.',
                'submitted_at' => now()->subDays(2),
                'graded_at' => now()->subDay(),
            ],
        );
    }
}
