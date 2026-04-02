<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $enrolledCourses = CourseEnrollment::where('user_id', auth()->id())
            ->pluck('course_id');

        $otherCourses = Course::whereNotIn('id', $enrolledCourses)->get();

        $enrolledCoursesCount = CourseEnrollment::where('user_id', auth()->id())
                                ->whereNotIn('status', ['dismissed', 'expired'])
                                ->count();
        $passed = CourseEnrollment::Where('status', 'passed')->where('user_id', auth()->id())->count();
        $progress = CourseEnrollment::Where('status', 'active')->where('user_id', auth()->id())->count();
        $requested = CourseEnrollment::Where('status', '$requested')->where('user_id', auth()->id())->count();

        $newCourse = Course::latest()->first();
        
        return response()->json([
            'otherCourses' => $otherCourses,
            'stats' => [
                'enrolled'  => $enrolledCoursesCount,
                'passed'    => $passed,
                'progress'  => $progress,
                'requested' => $requested,
            ],
            'updates' => [
                'new-course' => [
                    'title' => $newCourse->name,
                    'path'  => '/course/' . $newCourse->slug,
                ]
            ],
            'status' => 200
        ]);

    }
}
