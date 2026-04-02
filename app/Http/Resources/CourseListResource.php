<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Laravel\Sanctum\PersonalAccessToken;

class CourseListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $userId = $this->checkAuth();
        $enrolled = false;

    if ($userId) {
        $enrolled = $this->student()
            ->where('user_id', $userId)
            ->exists();
    }

        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'course_code' => $this->course_code,
            'course_description' => $this->course_description,
            'course_overview' => $this->course_overview,
            'course_outcome' => $this->course_outcome,
            'prospective_students' => $this->prospective_students,
            'duration' => $this->duration,
            'lecture_no' => $this->lecture_no,
            'level' => $this->level,
            'mode' => $this->mode,
            'language' => $this->language,
            'job_placement' => $this->job_placement,
            'course_fee' => $this->course_fee,
            'instructor' => $this->instructor,
            'enrolled' => $enrolled,
        ];
    }

    private function checkAuth()
    {
        $bearer = request()->bearerToken();

        if ($bearer) {
            // Split token: {id}|{plainText}
            [$tokenId, $plainTextToken] = explode('|', $bearer, 2);

            $accessToken = PersonalAccessToken::find($tokenId);

            if ($accessToken && hash_equals(
                $accessToken->token,
                hash('sha256', $plainTextToken)
            )) {
                return $accessToken->tokenable_id;
            }
        }

        return null;
    }
}
