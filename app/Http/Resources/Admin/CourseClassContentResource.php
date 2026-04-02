<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseClassContentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'content_topic' => $this->content_topic,
            'content_type' => $this->content_type,
            'content_file_name' => $this->content_file_name,
            'content' => $this->content,
            'tests' => $this->tests,
            'test_contents' => $this->testContents,
        ];
    }
}
