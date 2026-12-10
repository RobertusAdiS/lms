<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_requires_role_and_accepts_teacher_or_student(): void
    {
        $response = $this->post('/register', [
            'name' => 'Teacher User',
            'email' => 'teacher@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'teacher',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'teacher@example.com')->firstOrFail();

        $this->assertSame('teacher', $user->role);
        $this->assertTrue($user->isTeacher());
        $this->assertFalse($user->isStudent());
    }

    public function test_registration_accepts_student_role(): void
    {
        $this->post('/register', [
            'name' => 'Student User',
            'email' => 'student@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'student',
        ]);

        $user = User::where('email', 'student@example.com')->firstOrFail();

        $this->assertSame('student', $user->role);
        $this->assertTrue($user->isStudent());
        $this->assertFalse($user->isTeacher());
    }

    public function test_registration_requires_a_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'No Role User',
            'email' => 'norole@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'norole@example.com']);
    }

    public function test_registration_rejects_invalid_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'admin',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'admin@example.com']);
    }

    public function test_dashboard_route_requires_auth(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_role_middleware_aliases_enforce_roles(): void
    {
        Route::middleware(['web', 'auth', 'role.teacher'])->get('/test/teacher-only', fn () => 'teacher ok');
        Route::middleware(['web', 'auth', 'role.student'])->get('/test/student-only', fn () => 'student ok');

        $teacher = User::factory()->teacher()->create();
        $student = User::factory()->student()->create();

        $this->actingAs($teacher)->get('/test/teacher-only')->assertOk();
        $this->actingAs($teacher)->get('/test/student-only')->assertForbidden();

        $this->actingAs($student)->get('/test/student-only')->assertOk();
        $this->actingAs($student)->get('/test/teacher-only')->assertForbidden();
    }

    public function test_user_factory_role_states(): void
    {
        $this->assertTrue(User::factory()->teacher()->create()->isTeacher());
        $this->assertTrue(User::factory()->student()->create()->isStudent());
    }
}
