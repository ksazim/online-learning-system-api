<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Instructor;
use App\Models\User;
use App\Http\Resources\Admin\InstructorResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use Spatie\Permission\Models\Role;

class InstructorController extends Controller
{
    /**
     * LIST
     */
    public function list()
    {
        $list = Instructor::whereHas('user', function ($q) {
                $q->role('instructor');
            })
            ->with('user')
            ->get();

        return response()->json([
            'list' => InstructorResource::collection($list),
            'status' => 200
        ]);
    }

    /**
     * SINGLE
     */
    public function single($id)
    {
        $single = Instructor::with('user')->find($id);

        if (!$single) {
            return response()->json([
                'status' => 404,
                'message' => 'Not found'
            ]);
        }

        return response()->json([
            'single' => $single,
            'status' => 200
        ]);
    }

    /**
     * STORE (Create User + Instructor + Assign Role)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // User fields
            'name'        => 'required|string|min:3',
            'email'       => 'required|email|unique:users,email',
            'phone'       => 'nullable|string',
            'password'    => 'required|min:8|confirmed',

            // Instructor fields
            'designation' => 'required|string',
            'photo'       => 'nullable|string',
            'about'       => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        DB::beginTransaction();

        try {
            // 1️⃣ Create User
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
            ]);

            // 2️⃣ Assign Instructor Role (Spatie)
            $user->assignRole('instructor'); // 🔥 BEST PRACTICE

            // 3️⃣ Create Instructor Profile
            Instructor::create([
                'user_id'     => $user->id,
                'name'        => $request->name,
                'designation' => $request->designation,
                'photo'       => $request->photo,
                'about'       => $request->about,
            ]);

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Instructor created successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'message' => 'Internal Server Error',
                'error'   => $e->getMessage()
            ]);
        }
    }

    /**
     * UPDATE (User + Instructor)
     */
    public function update(Request $request, $id)
    {
        $instructor = Instructor::with('user')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|min:3',
            'email'       => 'required|email|unique:users,email,' . $instructor->user_id,
            'phone'       => 'nullable|string',
            'password'    => 'nullable|min:8|confirmed',
            'designation' => 'required|string',
            'photo'       => 'nullable|string',
            'about'       => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        DB::beginTransaction();

        try {
            // Update User
            $userData = [
                'name'  => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $instructor->user->update($userData);

            // Update Instructor
            $instructor->update([
                'name'        => $request->name,
                'designation' => $request->designation,
                'photo'       => $request->photo,
                'about'       => $request->about,
            ]);

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Instructor updated successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'message' => 'Internal Server Error'
            ]);
        }
    }

    /**
     * DESTROY (Instructor + User)
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $instructor = Instructor::with('user')->findOrFail($id);

            // delete user (cascade deletes instructor)
            $instructor->user->delete();

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Instructor deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'message' => 'Internal Server Error'
            ]);
        }
    }
}
