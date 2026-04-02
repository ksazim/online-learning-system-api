<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseEnrollment;
use App\Http\Resources\Admin\EnrollmentResource;
use Illuminate\Support\Facades\Validator;

class EnrollmentController extends Controller
{
    public function list()
    {
        $list = CourseEnrollment::with('course','student')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'list' => EnrollmentResource::collection($list),
            'status' => 200
        ]);
    }

    public function single(string $id)
    {
        try {
            $single = CourseEnrollment::where('id', $id)->first();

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

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'course_id'      => 'required|exists:courses,id',
            'user_id'        => 'nullable|exists:users,id',
            'full_name'      => 'required|min:3',
            'email'          => 'required|email',
            'phone'          => 'required',
            'slot'           => 'required|string',
            'batch_no'       => 'nullable|string',
            'payment'        => 'nullable|numeric',
            'payment_status' => 'nullable|string',
            'status'         => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        CourseEnrollment::create([
            'course_id'      => $request->course_id,
            'user_id'        => $request->user_id,
            'full_name'      => $request->full_name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'slot'           => $request->slot,
            'batch_no'       => $request->batch_no,
            'payment'        => $request->payment ?? 0,
            'payment_status' => $request->payment_status ?? 'no-payment',
            'status'         => $request->status ?? 'requested',
        ]);

        return response()->json([
            'status'  => 200,
            'message' => 'Enrollment created successfully'
        ]);
    }

    /**
     * UPDATE
     */
    public function update(Request $request, $id)
    {
        $enrollment = CourseEnrollment::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'course_id'      => 'required|exists:courses,id',
            'user_id'        => 'nullable|exists:users,id',
            'full_name'      => 'required|min:3',
            'email'          => 'required|email',
            'phone'          => 'required',
            'slot'           => 'required|string',
            'batch_no'       => 'nullable|string',
            'payment'        => 'nullable|numeric',
            'payment_status' => 'nullable|string',
            'status'         => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        $enrollment->update($request->only([
            'course_id',
            'user_id',
            'full_name',
            'email',
            'phone',
            'slot',
            'batch_no',
            'payment',
            'payment_status',
            'status'
        ]));

        return response()->json([
            'status'  => 200,
            'message' => 'Enrollment updated successfully'
        ]);
    }

    /**
     * DESTROY
     */
    public function destroy($id)
    {
        $enrollment = CourseEnrollment::findOrFail($id);
        $enrollment->delete();

        return response()->json([
            'status'  => 200,
            'message' => 'Enrollment deleted successfully'
        ]);
    }

    /**
     * PAYMENT UPDATE
     */
    public function payment(Request $request, $id)
    {
        $enrollment = CourseEnrollment::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'payment'        => 'required|numeric|min:0',
            'payment_status' => 'required|in:no-payment,partially-paid,paid',
            'notes'          => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        $enrollment->update([
            'payment'        => $request->payment,
            'payment_status' => $request->payment_status,
            'notes'          => $request->notes
        ]);

        return response()->json([
            'status'  => 200,
            'message' => 'Payment updated successfully'
        ]);
    }
}
