<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    /**
     * Determine whether the user can view the submission.
     */
    public function view(User $user, Submission $submission): bool
    {
        if ($user->isTeacher()) {
            return $submission->assignment->classroom->teacher_id === $user->id;
        }

        return $submission->student_id === $user->id;
    }

    /**
     * Determine whether the user can submit work for the assignment.
     */
    public function create(User $user, Assignment $assignment): bool
    {
        return $user->isStudent()
            && $assignment->classroom->students()->whereKey($user->id)->exists();
    }

    /**
     * Determine whether the user can update (resubmit) the submission.
     */
    public function update(User $user, Submission $submission): bool
    {
        return $user->isStudent()
            && $submission->student_id === $user->id
            && $submission->assignment->classroom->students()->whereKey($user->id)->exists();
    }

    /**
     * Determine whether the user can grade the submission.
     */
    public function grade(User $user, Submission $submission): bool
    {
        return $user->isTeacher()
            && $submission->assignment->classroom->teacher_id === $user->id;
    }
}
