<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\StudentResource;
use App\Models\User;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function list(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        
        $students = User::role('user')
            ->withCount('enrollments')
            ->latest()
            ->paginate($perPage);

        return response()->json([
            'list' => StudentResource::collection($students),
            'pagination' => [
                'current_page' => $students->currentPage(),
                'last_page' => $students->lastPage(),
                'per_page' => $students->perPage(),
                'total' => $students->total(),
                'from' => $students->firstItem(),
                'to' => $students->lastItem(),
            ],
            'status' => 200
        ]);
        try {
        } catch (\Exception $e) {
            \Log::error('Student list error: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to retrieve students',
                'status' => 500
            ], 500);
        }
    }

    /**
     * Get single student with enrollments
     */
    public function show(string $id)
    {
        $student = User::with([
            'enrollments' => function ($query) {
                $query->with('course:id,name')
                      ->latest();
            }
        ])
        ->role('user')
        ->find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Student not found',
                'status' => 404
            ], 404);
        }

        return response()->json([
            'single' => new StudentResource($student),
            'status' => 200
        ]);
        try {
        } catch (\Exception $e) {
            \Log::error('Student show error: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to retrieve student details',
                'status' => 500
            ], 500);
        }
    }

    /**
     * Delete student
     */
    public function destroy(string $id)
    {
        try {
            $student = User::role('user')->find($id);

            if (!$student) {
                return response()->json([
                    'message' => 'Student not found',
                    'status' => 404
                ], 404);
            }

            // Check if student has active enrollments
            $activeEnrollments = $student->enrollments()
                ->whereIn('status', ['active', 'pending'])
                ->count();

            if ($activeEnrollments > 0) {
                return response()->json([
                    'message' => 'Cannot delete student with active or pending enrollments',
                    'status' => 400
                ], 400);
            }

            DB::beginTransaction();
            
            try {
                // Delete associated records if needed
                $student->enrollments()->delete();
                $student->delete();
                
                DB::commit();

                return response()->json([
                    'message' => 'Student deleted successfully',
                    'status' => 200
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            \Log::error('Student delete error: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to delete student',
                'status' => 500
            ], 500);
        }
    }

    /**
     * Update enrollment status
     */
    public function updateEnrollmentStatus(Request $request, string $enrollmentId)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:requested,active,passed,failed,hold,expired'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => 'Invalid status value',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $enrollment = CourseEnrollment::find($enrollmentId);

            if (!$enrollment) {
                return response()->json([
                    'message' => 'Enrollment not found',
                    'status' => 404
                ], 404);
            }

            $enrollment->update([
                'status' => $request->status
            ]);

            return response()->json([
                'message' => 'Enrollment status updated successfully',
                'enrollment' => $enrollment,
                'status' => 200
            ]);
        } catch (\Exception $e) {
            \Log::error('Enrollment status update error: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to update enrollment status',
                'status' => 500
            ], 500);
        }
    }
}