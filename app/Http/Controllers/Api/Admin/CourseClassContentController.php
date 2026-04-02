<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\CourseClassContent;
use App\Models\CourseTest;
use App\Models\CourseTestContent;
use App\Http\Resources\Admin\CourseClassContentResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class CourseClassContentController extends Controller
{
    public function list($classId)
    {
        $list = CourseClassContent::with('tests','tests.testContents')->where('course_class_id', $classId)->get();

        return response()->json([
            'list' => CourseClassContentResource::collection($list),
            'status' => 200
        ]);
    }

    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'content_topic'         => 'required|min:3',
            'content_type'          => 'required|in:video,file,test,practice',
            'course_id'             => 'required|exists:courses,id',
            'course_curriculum_id'  => 'required|exists:course_curriculum,id',
            'course_class_id'       => 'required|exists:course_classes,id',
            'content_file_name'     => 'nullable|string',
            // Test fields (only required if content_type is 'test')
            'test_title'            => 'required_if:content_type,test|min:3',
            'total_no'              => 'required_if:content_type,test|integer|min:1',
            'passing_score'         => 'required_if:content_type,test|integer|min:0|max:100',
            'test_time'             => 'required_if:content_type,test|integer|min:1',
            // File upload (only for file type)
            'file'                  => 'required_if:content_type,file|file|max:10240' // 10MB max
        ]);

        if($validate->fails()) {
            return response()->json([
                'errors' => $validate->errors()
            ], 400);
        }

        try {
            $fileName = '';

            if ($request->hasFile('file')) {
                $fileName = uploadFile($request->file('file'), 'class');
            }

            // Create the content
            $content = CourseClassContent::create([
                'content_topic' => $request->content_topic,
                'content_type' => $request->content_type,
                'course_id' => $request->course_id,
                'course_curriculum_id' => $request->course_curriculum_id,
                'course_class_id' => $request->course_class_id,
                'content_file_name' => $fileName
            ]);

            // If content type is 'test', create the test record
            if ($request->content_type === 'test' || $request->content_type === 'practice') {
                $slug = generateSlug(CourseTest::class, $request->test_title);
                
                $courseTest = CourseTest::create([
                    'course_id' => $request->course_id,
                    'course_curriculum_id' => $request->course_curriculum_id,
                    'course_class_content_id' => $content->id,
                    'test_title' => $request->test_title,
                    'slug' => $slug,
                    'total_no' => $request->total_no,
                    'passing_score' => $request->passing_score,
                    'test_time' => $request->test_time
                ]);

                return response()->json([
                    'message' => 'Test content created successfully!',
                    'content_id' => $content->id,
                    'test_id' => $courseTest->id,
                ], 200);
            }

            return response()->json([
                'message' => 'Content created successfully!',
                'content_id' => $content->id
            ], 200);

        } catch(\Exception $e) {
            return response()->json([
                'message' => 'Internal Server Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $content = CourseClassContent::findOrFail($id);

            $fileName = $content->content_file_name;

            // If new file uploaded, replace old one
            if ($request->hasFile('file')) {
                // Optional: delete old file here
                // deleteFile($fileName);

                $fileName = uploadFile($request->file('file'), 'class');
            }

            // Update content
            $content->update([
                'content_topic' => $request->content_topic,
                'content_type' => $request->content_type,
                'content_file_name' => $fileName
            ]);

            // Handle test update / create
            if ($request->content_type === 'test') {

                $courseTest = CourseTest::where(
                    'course_class_content_id',
                    $content->id
                )->first();

                if ($courseTest) {
                    $courseTest->update([
                        'course_id' => $request->course_id,
                        'course_curriculum_id' => $request->course_curriculum_id,
                        'test_title' => $request->test_title,
                        'total_no' => $request->total_no,
                        'passing_score' => $request->passing_score,
                        'test_time' => $request->test_time
                    ]);
                } else {
                    $slug = generateSlug(CourseTest::class, $request->test_title);

                    $courseTest = CourseTest::create([
                        'course_id' => $request->course_id,
                        'course_curriculum_id' => $request->course_curriculum_id,
                        'course_class_content_id' => $content->id,
                        'test_title' => $request->test_title,
                        'slug' => $slug,
                        'total_no' => $request->total_no,
                        'passing_score' => $request->passing_score,
                        'test_time' => $request->test_time
                    ]);
                }

                return response()->json([
                    'message' => 'Test content updated successfully!',
                    'content_id' => $content->id,
                    'test_id' => $courseTest->id
                ], 200);
            }

            return response()->json([
                'message' => 'Content updated successfully!',
                'content_id' => $content->id
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Internal Server Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $item = CourseClassContent::findOrFail($id);

            if ($item->content_type === 'test') {

                $test = CourseTest::where('course_class_content_id', $id)->first();

                if ($test) {
                    $testIds = CourseTest::where('course_class_content_id', $id)
                    ->pluck('id');

                    CourseTestContent::whereIn('course_test_id', $testIds)->delete();

                    // delete test
                    $test->delete();
                }
            }

            // delete main class content
            $item->delete();

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Deleted successfully!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'message' => 'Internal Server Error!',
                'error'   => $e->getMessage() // optional (remove in production)
            ]);
        }
    }
}
