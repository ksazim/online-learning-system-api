<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\CourseClass;
use App\Http\Resources\Admin\CourseClassResource;
use Illuminate\Support\Facades\Validator;

class CourseClassController extends Controller
{
    public function list($courseId)
    {
        $list = CourseClass::with('course','curriculum','contents')->where('course_curriculum_id', $courseId)->get();

        return response()->json([
            'list' => CourseClassResource::collection($list),
            'status' => 200
        ]);
    }

    public function single(string $id)
    {
        try {
            $single = CourseClass::with('category')->where('id', $id)->first();

            if(!$single) {
                return response()->json([
                    'message' => "Not found",
                    'status' => 404
                ]);
            }
            
            return response()->json([
                'single' => $single,
                'status' => 200
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error !",
                'status' => 500
            ]);
        }
    }

    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'class_topic'          => 'required',
            'course_id'            => 'required',
            'course_curriculum_id' => 'required'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        try {
            CourseClass::create([
                'class_topic'           => $request->class_topic,
                'course_id'             => $request->course_id,
                'course_curriculum_id'  => $request->course_curriculum_id,
                'free'                  => $request->free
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
            'class_topic'          => 'required',
            'course_id'            => 'required',
            'course_curriculum_id' => 'required'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        try {
            $item = CourseClass::find($id); 

            if(!$item) {
                return response()->json([
                    'status'   => 404,
                    'message'  => 'No Data Found !'
                ]);    
            }

            $item->update([
                'class_topic'           => $request->class_topic,
                'course_id'             => $request->course_id,
                'course_curriculum_id'  => $request->course_curriculum_id,
                'free'                  => $request->free
            ]);

            return response()->json([
                'message' => "Update successful !",
                'status' => 200
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error !",
                'status' => 500
            ]);
        }
    }

    public function destroy($id)
    {
        try {
            $item = CourseClass::find($id);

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
