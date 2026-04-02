<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\CourseCurriculum;
use App\Http\Resources\Admin\CourseCurriculumResource;
use Illuminate\Support\Facades\Validator;

class CourseCurriculumController extends Controller
{
    public function list($courseId)
    {
        $list = CourseCurriculum::where('course_id', $courseId)->get();

        return response()->json([
            'list' => CourseCurriculumResource::collection($list),
            'status' => 200
        ]);
    }

    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'chapter'       => 'required',
            'course_id'     => 'required',
            'name'          => 'required'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        try {
            CourseCurriculum::create([
                'course_id'  => $request->course_id,
                'chapter'    => $request->chapter,
                'name'       => $request->name,
                'lecture_no' => $request->lecture_no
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
        try {
            $curriculum = CourseCurriculum::find($id);

            if (!$curriculum) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Course curriculum not found!'
                ]);
            }

            $curriculum->update([
                'chapter'    => $request->chapter,
                'name'       => $request->name,
                'lecture_no' => $request->lecture_no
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
            $item = CourseCurriculum::find($id);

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
