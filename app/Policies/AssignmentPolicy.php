<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\User;

class AssignmentPolicy
{
    /**
     * Determine whether the user can view the assignment.
     */
    public function view(User $user, Assignment $assignment): bool
    {
        return $user->can('view', $assignment->classroom);
    }

    /**
     * Determine whether the user can create an assignment in the classroom.
     */
    public function create(User $user, Classroom $classroom): bool
    {
        return $user->isTeacher() && $classroom->teacher_id === $user->id;
    }

    /**
     * Determine whether the user can update the assignment.
     */
    public function update(User $user, Assignment $assignment): bool
    {
        return $user->isTeacher() && $assignment->classroom->teacher_id === $user->id;
    }

    /**
     * Determine whether the user can delete the assignment.
     */
    public function delete(User $user, Assignment $assignment): bool
    {
        return $user->isTeacher() && $assignment->classroom->teacher_id === $user->id;
    }
}
