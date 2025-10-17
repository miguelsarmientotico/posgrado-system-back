<?php

namespace App\Services;

use App\Http\Data\OperatingPlanCourseData;
use App\Models\Course;
use App\Models\OperatingPlan;
use App\Models\OperatingPlanCourse;
use Illuminate\Database\Eloquent\Collection;

class OperatingPlanCourseService
{
    public function __construct(
        protected OperatingPlan $operatingPlanRepository,
        protected OperatingPlanCourse $operatingPlanCourseRepository,
        protected Course $courseRepository,
    )
    {}

    public function findAll(): Collection {
        return $this->operatingPlanCourseRepository->all();
    }

    public function findByOperatingPlanId(int $operatingPlanId): Collection {
        return $this->operatingPlanCourseRepository->query()->where('operating_plan_id', $operatingPlanId)->with('course')->get();
    }

    public function findById(int $operatingPlanCourseId): OperatingPlanCourse {
        return $this->operatingPlanCourseRepository->query()->findOrFail($operatingPlanCourseId);
    }

    public function create(OperatingPlanCourseData $operatingPlanCourseData): OperatingPlanCourse {
        return $this->operatingPlanCourseRepository->createOrRestore($operatingPlanCourseData->toArray());
    }

    public function update(int $operatingPlanCourseId, OperatingPlanCourseData $operatingPlanCourseData): OperatingPlanCourse {
        $operatingPlanCourse = $this->operatingPlanCourseRepository->query()->findOrFail($operatingPlanCourseId);
        $newOperatingPlanCourse = array_filter($operatingPlanCourseData->toArray(), fn ($v) => $v !== null);
        $operatingPlanCourse->update($newOperatingPlanCourse);
        return $operatingPlanCourse->fresh()->load('course');
    }

    public function delete(int $operatingPlanCourseId): void {
        $operatingPlanCourse = $this->operatingPlanCourseRepository->query()->findOrFail($operatingPlanCourseId);
        $operatingPlanCourse->delete();
    }

    public function createDefault(int $operatingPlanId): void {
        $operatingPlan = $this->operatingPlanRepository->query()->findOrFail($operatingPlanId);
        $courses = $this->courseRepository->query()->where('program_id', $operatingPlan->program_id)->get();
        foreach ($courses as $key => $value) {
            $this->operatingPlanCourseRepository->query()->create([
                "operating_plan_id" => $operatingPlanId,
                "course_id" => $value->id,
            ]);
        }
    }

    public function updateDefault(int $operatingPlanId): void {
        $operatingPlanCourses = $this->operatingPlanCourseRepository->query()->where('operating_plan_id', $operatingPlanId)->get();
        foreach ($operatingPlanCourses as $key => $value) {
            $this->operatingPlanCourseRepository->forceDestroy($value->id);
        }
        $this->createDefault($operatingPlanId);
    }
}
