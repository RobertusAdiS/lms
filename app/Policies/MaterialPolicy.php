<?php

namespace App\Policies;

use App\Models\Classroom;
use App\Models\Material;
use App\Models\User;

class MaterialPolicy
{
    /**
     * Determine whether the user can view the material.
     */
    public function view(User $user, Material $material): bool
    {
        return $user->can('view', $material->classroom);
    }

    /**
     * Determine whether the user can create a material in the classroom.
     */
    public function create(User $user, Classroom $classroom): bool
    {
        return $user->isTeacher() && $classroom->teacher_id === $user->id;
    }

    /**
     * Determine whether the user can update the material.
     */
    public function update(User $user, Material $material): bool
    {
        return $user->isTeacher() && $material->classroom->teacher_id === $user->id;
    }

    /**
     * Determine whether the user can delete the material.
     */
    public function delete(User $user, Material $material): bool
    {
        return $user->isTeacher() && $material->classroom->teacher_id === $user->id;
    }
}
