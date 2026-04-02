<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'course_code' => $this->course_code,
            'duration' => $this->duration,
            'instructor_id' => $this->instructor_id,
            'course_description' => $this->course_description,
            'course_overview' => $this->course_overview,
            'course_outcome' => $this->course_outcome,
            'prospective_students' => $this->prospective_students,
            'lecture_no' => $this->lecture_no,
            'course_fee' => $this->course_fee
        ];
    }
}
