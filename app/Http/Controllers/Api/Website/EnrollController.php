<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\PersonalAccessToken;
use App\Models\CourseEnrollment;
use App\Models\Course;
use App\Models\User;
use App\Models\OneTimeLoginToken;
use Hash;

class EnrollController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name'      => 'required|min:3',
            'email'          => 'required|email',
            'phone'          => 'required',
            'course_id'      => 'required|exists:courses,id',
            'slot'           => 'required',
            'batch_no'       => 'nullable|string',
            'payment'        => 'nullable|string',
            'password'       => 'nullable|string|min:6', // Add password validation
            'create_account' => 'nullable|boolean'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            // Check if user is authenticated
            $userId = $this->checkAuth();
            
            // Get course details
            $course = Course::find($request->course_id);
            
            // If user wants account & is not logged in
            if (!$userId && $request->create_account) {
                
                // Validate password is provided for new account creation
                if (!$request->password) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'Password is required to create an account',
                        'errors' => ['password' => ['Password is required']]
                    ], 400);
                }
                
                // Check if user already exists
                $existingUser = User::where('email', $request->email)->first();
                
                if ($existingUser) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'An account with this email already exists. Please login first.',
                        'errors' => ['email' => ['Email already registered']]
                    ], 400);
                }
                
                // Create new user with password
                $user = User::create([
                    'name'     => $request->full_name,
                    'email'    => $request->email,
                    'phone'    => $request->phone,
                    'password' => Hash::make($request->password), // Hash the password
                ]);

                $user->assignRole('user');
                
                // Create enrollment
                $enrollment = CourseEnrollment::create([
                    'course_id' => $request->course_id,
                    'user_id'   => $user->id,
                    'batch_no'  => $request->batch_no,
                    'full_name' => $request->full_name,
                    'email'     => $request->email,
                    'phone'     => $request->phone,
                    'slot'      => $request->slot,
                    'status'    => 'requested',
                ]);
                
                // Optional: Send welcome email
                // Mail::to($user->email)->send(new WelcomeEmail($user, $course));
                
                // Optional: Send enrollment confirmation email
                // Mail::to($user->email)->send(new EnrollmentConfirmation($enrollment, $course));
                
                return response()->json([
                    'status'  => 200,
                    'message' => 'Account created and enrollment successful! Please check your email for login credentials.'
                ]);
                
            } else {
                // User is logged in or doesn't want to create account
                
                // Check if user is already enrolled
                $existingEnrollment = CourseEnrollment::where('course_id', $request->course_id)
                    ->where(function($query) use ($userId, $request) {
                        if ($userId) {
                            $query->where('user_id', $userId);
                        } else {
                            $query->where('email', $request->email);
                        }
                    })
                    ->first();
                
                if ($existingEnrollment) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'You are already enrolled in this course.',
                        'errors' => ['course' => ['Already enrolled']]
                    ], 400);
                }
                
                // Create enrollment
                $enrollment = CourseEnrollment::create([
                    'course_id' => $request->course_id,
                    'user_id'   => $userId,
                    'batch_no'  => $request->batch_no,
                    'full_name' => $request->full_name,
                    'email'     => $request->email,
                    'phone'     => $request->phone,
                    'slot'      => $request->slot,
                    'status'    => 'requested',
                ]);
                
                // Optional: Send enrollment confirmation email
                // Mail::to($request->email)->send(new EnrollmentConfirmation($enrollment, $course));
                
                return response()->json([
                    'status'  => 200,
                    'message' => 'Enrollment successful! Please check your email for confirmation.'
                ]);
            }
            
        } catch (\Exception $e) {
            \Log::error('Enrollment Error: ' . $e->getMessage());
            
            return response()->json([
                'status'  => 500,
                'message' => 'Enrollment failed. Please try again.',
                'error'   => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    public function oneTimeLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $hashed = hash('sha256', $request->token);
            
            $record = OneTimeLoginToken::where('token', $hashed)
                ->where('expires_at', '>', now())
                ->first();

            if (!$record) {
                return response()->json([
                    'status'  => 404,
                    'message' => 'Invalid or expired token'
                ], 404);
            }

            auth()->login($record->user);
            
            // Generate new access token for the user
            $token = $record->user->createToken('auth_token')->plainTextToken;
            
            // Delete the one-time token
            $record->delete();

            return response()->json([
                'status'  => 200,
                'message' => 'Login successful',
                'token'   => $token,
                'user'    => $record->user,
                'redirect' => '/force-password-update' // Frontend should handle this
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 500,
                'message' => 'Login failed',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if user is authenticated via Bearer token
     */
    private function checkAuth()
    {
        $bearer = request()->bearerToken();
        
        if ($bearer) {
            try {
                // Split token: {id}|{plainText}
                if (strpos($bearer, '|') === false) {
                    return null;
                }

                [$tokenId, $plainTextToken] = explode('|', $bearer, 2);
                
                $accessToken = PersonalAccessToken::find($tokenId);
                
                if ($accessToken && hash_equals(
                    $accessToken->token,
                    hash('sha256', $plainTextToken)
                )) {
                    return $accessToken->tokenable_id;
                }
            } catch (\Exception $e) {
                return null;
            }
        }
        
        return null;
    }
}