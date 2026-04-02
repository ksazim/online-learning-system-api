<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

use App\Http\Resources\Admin\EnrollmentResource;

class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            
            // Include enrollment count for list view
            'enrollments_count' => $this->when(
                isset($this->enrollments_count), 
                $this->enrollments_count
            ),
            
            // Include full enrollments for detail view
            'enrollments' => EnrollmentResource::collection(
                $this->whenLoaded('enrollments')
            ),
        ];
    }
}
