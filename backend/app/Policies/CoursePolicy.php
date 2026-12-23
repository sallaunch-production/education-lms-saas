<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    // Allow admin to bypass all authorization checks.
    public function before(User $user): ?bool
    {
        return $user->hasRole('admin')
            ? true
            : null;
    }

    // Any authenticated user can view the course list.
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'teacher']);
    }

    // Any authenticated user can view a published course.
    public function view(User $user, Course $course): bool
    {
        // Teacher can always view their own course.
        if ($user->id === $course->user_id) {
            return true;
        }

        // Other users can only view published courses.
        return $course->is_published;
    }

    // Only teachers can create courses.
    public function create(User $user): bool
    {
        return $user->hasRole('teacher');
    }

    // Teachers can update only their own courses.
    public function update(User $user, Course $course): bool
    {
        return $user->id === $course->user_id;
    }

    // Teachers can delete only their own courses.
    public function delete(User $user, Course $course): bool
    {
        return $user->id === $course->user_id;
    }

    // Only admin can restore deleted courses.
    public function restore(User $user, Course $course): bool
    {
        return $user->hasRole('admin');
    }

    // Only admin can permanently delete courses.
    public function forceDelete(User $user, Course $course): bool
    {
        return $user->hasRole('admin');
    }
}
