<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\StudentTest;

class CourseContentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'content_topic' => $this->content_topic,
            'content_type' => $this->content_type,
            'content_file_name' => $this->content_file_name,
            'test' => $this->test,
            'student_test' => $this->checkIfTaken($request)
        ];
    }

    private function checkIfTaken($request)
    {
        // Get the token from the request
        $token = $request->bearerToken();
        
        if (!$token) {
            return null;
        }
        
        // Find the user from the token
        $user = \Laravel\Sanctum\PersonalAccessToken::findToken($token)?->tokenable;
        
        if (!$user) {
            return null;
        }
        
        $testId = $this->test?->id;
        $studentContent = StudentTest::where('course_test_id', $testId)
            ->where('user_id', $user->id)
            ->first();
        
        return $studentContent;
    }
}
