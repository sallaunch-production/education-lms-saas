<?php

namespace App\Repositories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CourseRepository
{
    // Get all courses owned by a teacher.
    public function paginate(User $teacher): LengthAwarePaginator
    {
        return $teacher->courses()
            ->latest()
            ->paginate(10);
    }

    // Search Teacher course
    public function search(User $teacher, ?string $keyword): LengthAwarePaginator
    {
        return $teacher->courses()
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('title', 'like', "%{$keyword}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    // Stroer new Course.
    public function create(User $teacher, array $data): Course
    {
        return $teacher->courses()->create($data);
    }

    // Update existing course.
    public function update(Course $course, array $data): bool
    {
        return $course->update($data);
    }

    // Delete Course
    public function delete(Course $course): bool
    {
        return $course->delete();
    }

    public function restore(int $id): bool
    {
        return Course::onlyTrashed()
            ->findOrFail($id)
            ->restore();
    }
}
