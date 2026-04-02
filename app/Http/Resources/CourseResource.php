<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\CourseContentResource;
use Laravel\Sanctum\PersonalAccessToken;
use App\Models\CourseEnrollment;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, // Added course ID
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
            'student' => $this->student,
            'check' => $this->checkEnrollment(),
            'certificate' => null,
            'enrollment' => $this->checkEnrollment(),
            'enrollment_id' => $this->student ? $this->student->id : null, // Added enrollment ID
            'curriculum' => $this->curriculum->map(function ($curriculum) {
                $total = $curriculum->classes->count();
                $completed = 0;
                return [
                    'id' => $curriculum->id,
                    'chapter' => $curriculum->chapter,
                    'name' => $curriculum->name,
                    'classes' => $curriculum->classes->map(function ($classes) use (&$completed) {
                        $isCompleted = $classes->studentContents->isNotEmpty();
                        if ($isCompleted) {
                            $completed++;
                        }
                        return [
                            'id' => $classes->id,
                            'title' => $classes->class_topic,
                            'free' => $classes->free,
                            'completed' => $isCompleted,
                            'contents' => CourseContentResource::collection($classes->contents)
                        ];
                    }),
                    'completion_percentage' => $total
                        ? round(($completed / $total) * 100)
                        : 0,
                ];
            }),
        ];
    }

    private function checkEnrollment()
    {
        $bearer = request()->bearerToken();
        if ($bearer) {
            // Check if token contains '|' separator
            if (strpos($bearer, '|') === false) {
                \Log::warning('Invalid token format: ' . substr($bearer, 0, 20) . '...');
                return null;
            }
            
            // Split token: {id}|{plainText}
            [$tokenId, $plainTextToken] = explode('|', $bearer, 2);
            
            $accessToken = PersonalAccessToken::find($tokenId);
            if ($accessToken && hash_equals(
                $accessToken->token,
                hash('sha256', $plainTextToken)
            )) {
                $user_id = $accessToken->tokenable_id;
                $checkEnrollmentStatus = CourseEnrollment::where('course_id', $this->id)->where('user_id', $user_id)->orderBy('id', 'desc')->first();
                return $checkEnrollmentStatus?->status;
            }
        }
        return null;
    }
}
