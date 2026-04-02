<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Course;
use App\Http\Resources\Admin\CourseResource;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    public function list()
    {
        $list = Course::get();

        return response()->json([
            'list' => CourseResource::collection($list),
            'status' => 200
        ]);
    }

    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name'  => 'required|min:3',
            'course_description'    => 'required|min:5'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        try {
            $slug = generateSlug(Course::class, $request->name);

            Course::create([
                'name' => $request->name,
                'slug' => $slug,
                'course_code' => $request->course_code,
                'course_description' => $request->course_description,
                'course_overview' => $request->course_overview,
                'course_outcome' => $request->course_outcome,
                'prospective_students' => $request->prospective_students,
                'instructor_id' => $request->instructor_id,
                'duration' => $request->duration,
                'lecture_no' => $request->lecture_no,
                'level' => $request->level,
                'mode' => $request->mode,
                'language' => $request->language,
                'job_placement' => $request->job_placement,
                'course_fee' => $request->course_fee
            ]);

            return response()->json([
                'message' => "Created successfully !",
                'status' => 200
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error !",
                'status' => 500
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'name'  => 'required|min:3',
            'course_description' => 'required|min:5'
        ]);

        if ($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        try {
            $course = Course::find($id);

            if (!$course) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Course not found!'
                ]);
            }

            // regenerate slug only if name changed
            $slug = $course->name !== $request->name
                ? generateSlug(Course::class, $request->name, $course->id)
                : $course->slug;

            $course->update([
                'name' => $request->name,
                'slug' => $slug,
                'course_code' => $request->course_code,
                'course_description' => $request->course_description,
                'course_overview' => $request->course_overview,
                'course_outcome' => $request->course_outcome,
                'prospective_students' => $request->prospective_students,
                'instructor_id' => $request->instructor_id,
                'duration' => $request->duration,
                'lecture_no' => $request->lecture_no,
                'level' => $request->level,
                'mode' => $request->mode,
                'language' => $request->language,
                'job_placement' => $request->job_placement,
                'course_fee' => $request->course_fee
            ]);

            return response()->json([
                'message' => 'Updated successfully!',
                'status' => 200
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Internal Server Error!',
                'status' => 500
            ]);
        }
    }

    public function destroy($id)
    {
        try {
            $item = Course::find($id);

            if(!$item) {
                return response()->json([
                    'status'   => 404,
                    'message'  => 'No Data Found !'
                ]);    
            }

            $item->delete();

            return response()->json([
                'status'   => 200,
                'message' => "Deleted Successfully !"
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error !",
                'status' => 500
            ]);
        }
    }
}
