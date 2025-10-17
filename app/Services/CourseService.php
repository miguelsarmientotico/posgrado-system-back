<?php

namespace App\Services;

use App\Http\Data\CourseData;
use App\Models\Course;
use Illuminate\Database\Eloquent\Collection;

class CourseService
{
    public function __construct(
        protected Course $courseRepository
    )
    {}

    public function findAll(): Collection {
        return $this->courseRepository->all();
    }

    public function findById(int $courseId): Course {
        return $this->courseRepository->query()->findOrFail($courseId);
    }

    public function findByProgramId(int $programId): Collection {
        return $this->courseRepository->query()->where('program_id', $programId)->get();
    }

    public function create(CourseData $courseData): Course {
        return $this->courseRepository->createOrRestore($courseData->toArray());
    }

    public function update(int $courseId, CourseData $courseData): Course {
        $course = $this->courseRepository->query()->findOrFail($courseId);
        $course->update($courseData->all());
        return $course->fresh();
    }

    public function delete(int $courseId): void {
        $course = $this->courseRepository->query()->findOrFail($courseId);
        $course->delete();
    }
}
