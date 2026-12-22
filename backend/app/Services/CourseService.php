<?php

namespace App\Services;

use App\Models\Course;
use App\Repositories\CourseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseService
{
    // Inject repository dependency.
    public function __construct(
        protected CourseRepository $repository
    ) {
    }

    // Retrieve all courses owned by the authenticated teacher.
    public function getAll(?string $keyword = null): LengthAwarePaginator
    {
        return $this->repository->search(
            auth()->user(),
            $keyword
        );
    }

    // Create a new course.
    public function create(array $data): Course
    {
        return DB::transaction(function () use ($data) {

            // Generate a unique slug.
            $data['slug'] = $this->generateUniqueSlug(
                $data['title']
            );

            // Upload thumbnail if provided.
            if (!empty($data['thumbnail'])) {

                $data['thumbnail'] = $this->uploadThumbnail(
                    $data['thumbnail']
                );

            }

            // Store course into database.
            return $this->repository->create(
                auth()->user(),
                $data
            );

        });
    }

    // Update an existing course.
    public function update(
        Course $course,
        array $data
    ): bool {

        return DB::transaction(function () use ($course, $data) {

            // Regenerate slug when title changes.
            $data['slug'] = $this->generateUniqueSlug(
                $data['title'],
                $course->id
            );

            // Replace old thumbnail.
            if (!empty($data['thumbnail'])) {

                if ($course->thumbnail) {

                    Storage::disk('public')
                        ->delete($course->thumbnail);

                }

                $data['thumbnail'] = $this->uploadThumbnail(
                    $data['thumbnail']
                );

            }

            // Update course.
            return $this->repository->update(
                $course,
                $data
            );

        });
    }

    // Soft delete a course.
    public function delete(Course $course): bool
    {
        return DB::transaction(function () use ($course) {

            // Remove thumbnail from storage.
            if ($course->thumbnail) {

                Storage::disk('public')
                    ->delete($course->thumbnail);

            }

            // Soft delete course.
            return $this->repository->delete($course);

        });
    }

    // Restore a soft deleted course.
    public function restore(int $id): bool
    {
        return $this->repository->restore($id);
    }

    // Upload course thumbnail.
    private function uploadThumbnail(?UploadedFile $file): ?string 
    {

        if (!$file) {
            return null;
        }

        return $file->store(
            'courses',
            'public'
        );
    }

    // Generate a unique slug for each course.
    private function generateUniqueSlug(
        string $title,
        ?int $ignoreId = null
    ): string {

        $slug = Str::slug($title);

        $originalSlug = $slug;

        $counter = 1;

        while (

            Course::query()

                ->when(
                    $ignoreId,
                    fn($query) => $query->whereKeyNot($ignoreId)
                )

                ->where('slug', $slug)

                ->exists()

        ) {

            $slug = "{$originalSlug}-{$counter}";

            $counter++;

        }

        return $slug;
    }
}