<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseCurriculumResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'chapter' => $this->chapter,
            'lecture_no' => $this->lecture_no,
            'course_id' => $this->course_id,
            'name' => $this->name
        ];
    }
}
