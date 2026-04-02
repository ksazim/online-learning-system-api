<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'course' => $this->course->name,
            'course_id' => $this->course_id,
            'user_id' => $this->user_id,
            'full_name' => $this->full_name,
            'batch_no' => $this->batch_no,
            'email' => $this->email,
            'phone' => $this->phone,
            'slot' => $this->slot,
            'payment_status' => $this->payment_status,
            'payment' => $this->payment,
            'status' => $this->status
        ];
    }
}
