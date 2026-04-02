<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\StudentClass;
use App\Models\CourseEnrollment;
use App\Models\CourseClass;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class StudentClassController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_id'             => 'required|exists:courses,id',
            'course_class_id'       => 'required|exists:course_classes,id',
            'course_curriculum_id'  => 'required|exists:course_curriculum,id',
            'course_enrollment_id'  => 'required|exists:course_enrollments,id',
            'status'                => 'required|in:onprogress,completed,failed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ]);
        }

        DB::beginTransaction();

        try {
            // 1️⃣ Save lecture attendance
            StudentClass::updateOrCreate(
                [
                    'course_class_id' => $request->course_class_id,
                    'course_enrollment_id' => $request->course_enrollment_id,
                ],
                [
                    'course_id' => $request->course_id,
                    'user_id' => auth()->id(),
                    'course_curriculum_id' => $request->course_curriculum_id,
                    'status' => $request->status,
                ]
            );

            // 2️⃣ Total classes in the course
            $totalClasses = CourseClass::where('course_id', $request->course_id)->count();

            // 3️⃣ Completed classes by the student
            $completedClasses = StudentClass::where('course_enrollment_id', $request->course_enrollment_id)
                ->where('status', 'completed')
                ->count();

            // 4️⃣ If all classes completed → pass the course
            if ($totalClasses === $completedClasses) {
                CourseEnrollment::where('id', $request->course_enrollment_id)
                    ->update(['status' => 'passed']);
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Lecture recorded successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error'  => $e->getMessage()
            ]);
        }
    }
}
