<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseClassResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'class_topic' => $this->class_topic,
            'course' => $this->course->name,
            'curriculum' => $this->curriculum->chapter.': '.$this->curriculum->name,
            'free' => $this->free
        ];
    }
}
