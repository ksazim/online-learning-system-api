<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\OneTimeLoginToken;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

use Carbon\Carbon;
use DB;

class AuthController extends Controller
{
    public function login(Request $request) 
    {
        $validate = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        $user = User::where('email', $request->email)->first();
     
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Provided Credentials are Incorrect',
                'status'  => 400
            ]);
        }

        $device_name = 'mac';

        $token = $user->createToken($device_name)->plainTextToken;
     
        return response()->json([
            'token' => $token,
            'user'  => $user,
            'message' => 'Login Successfull !',
            'status'  => 200
        ]);
    }

    public function logout() 
    {
        return response()->json(Auth::user());
    }

    public function user(Request $request)
    {
        try {
            $user = $request->user()->load('roles');

            return response()->json([
                'user' => $user,
                'roles' => $user->roles->pluck('name'), // optional, cleaner for frontend
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Internal Server Error!',
            ], 500);
        }
    }

    public function changePassword(Request $request) {
        $validate = Validator::make($request->all(), [
            'old_password'            => 'required|min:8',
            'new_password'            => 'required|min:8',
            'password_confirmation'   => 'required_with:new_password|same:new_password'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        $user = User::where('id', auth()->id())->first();

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'status'  => 401,
                'message' => 'Password did not match'
            ]);
        } else {
            try {
                $user = User::where('id', auth()->id())->update([
                    'password'      => Hash::make($request->new_password)
                ]);
    
                return response()->json([
                    'status'  => 200,
                    'message' => 'Password Updated successfully'
                ]);
            } catch(\Exception $e) {
                return response()->json([
                    'status'  => 500,
                    'message' => $e
                ]);
            }
        }
    }

    public function updateUser(Request $request)
    {
        try {
            $user = User::find(auth()->id()); 

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone
            ]);

            return response()->json([
                'message' => "User Info Updated successfully !",
                'status' => 200
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error !",
                'status' => 500
            ]);
        }
    }

    public function registration(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'email'             => 'required|min:8',
            'name'              => 'required|min:8',
            'password'          => 'required',
            'confirm_password'  => 'required_with:password|same:password'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        try {
            $exists = User::where('email', $request->email)->first(); 
    
            if($exists) {
                return response()->json([
                    'message' => 'This Email already Exists !' 
                ], 400);
            }
    
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password)
            ]);
    
            $user->assignRole('user');
    
            // Generate one-time token
            // $token = Str::random(60);
    
            // OneTimeLoginToken::create([
            //     'user_id'    => $user->id,
            //     'token'      => hash('sha256', $token),
            //     'expires_at' => now()->addHours(8)
            // ]);
    
            // Send email
            // Mail::to($user->email)->send(
            //     new \App\Mail\EmailVerificationMail($user, $token)
            // );
    
            return response()->json([
                'message' => "Conragtualtions ! Your Registration request was succesful !"
            ], 200);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error !"
            ], 500);
        }
    }

    public function verification($token)
    {
        try {
            $hashed = hash('sha256', $token);
            $record = OneTimeLoginToken::where('token', $hashed)
                ->where('expires_at', '>', now())
                ->first();
            
            // Check if record exists
            if(!$record) {
                return response()->json([
                    'message' => 'Verification Was Unsuccessful !',
                    'status'  => 404
                ], 404);
            }
            
            \DB::transaction(function() use($record) {
                User::where('id', $record->user_id)->update([
                    'status' => 'active',
                    'email_verified_at' => Carbon::now(),
                ]);
        
                $record->delete();
            });
            
            return response()->json([
                'message' => 'Verification Was Successful !',
                    'status'  => 200
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Verification Was Unsuccessful !',
                    'status'  => 500
            ], 500);
        }
    }

    public function forgotPasswordEmailVerification(Request $request)
    {
        $hashed = hash('sha256', $request->token);

        $record = OneTimeLoginToken::where('token', $hashed)
            ->where('expires_at', '>', now())
            ->first();

        if (!$record) {
            return redirect('http://localhost:5173/verification-failed');
        }

        User::where('id', $record->user_id)->update([
            'status' => 'active',
            'email_verified_at' => Carbon::now(),
        ]);

        $record->delete();

        $resetToken = Str::random(64);

        OneTimeLoginToken::create([
            'user_id'    => $record->user_id,
            'token'      => hash('sha256', $resetToken),
            'expires_at' => now()->addHours(1)
        ]);


        return redirect()->away(
            'http://localhost:5173/reset-password?token=' . $resetToken
        );
    }

    public function forgotPassword(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'email'             => 'required',
        ]);

        if($validate->fails()) {
            return response()->json([
                'errors' => $validate->errors()
            ], 400);
        }

        $user = User::where('email', $request->email)->first();

        if(!$user) {
            return response()->json([
                'message' => 'The email you entered does not exists !'
            ], 404);
        }

        $token = Str::random(60);

        OneTimeLoginToken::create([
            'user_id'    => $user->id,
            'token'      => hash('sha256', $token),
            'expires_at' => now()->addHours(8)
        ]);

        // Send email
        Mail::to($user->email)->send(
            new \App\Mail\AccountRecoveryMail($user, $token)
        );

        return response()->json([
            'message' => 'Account recovery link was sent to your email, please check the email and reset your password.'
        ], 200);
    }

    public function passwordReset(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token'                  => 'required',
            'password'               => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        $hashedToken = hash('sha256', $request->token);

        $record = OneTimeLoginToken::where('token', $hashedToken)
            ->where('expires_at', '>', now())
            ->first();

        if (!$record) {
            return response()->json([
                'status'  => 404,
                'message' => 'Invalid or expired reset token'
            ], 404);
        }

        try {
            User::where('id', $record->user_id)->update([
                'password' => Hash::make($request->password)
            ]);

            $record->delete();

            return response()->json([
                'status'  => 200,
                'message' => 'Password reset was successful'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 500,
                'message' => 'Something went wrong while resetting password'
            ], 500);
        }
    }
}
