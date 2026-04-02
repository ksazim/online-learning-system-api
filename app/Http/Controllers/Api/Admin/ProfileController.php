<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'photo' => $user->photo ? asset('storage/' . $user->photo) : null,
                'bio' => $user->bio,
                'street_address' => $user->street_address,
                'city' => $user->city,
                'state' => $user->state,
                'country' => $user->country,
                'zip' => $user->zip,
            ]
        ]);
    }

    /**
     * Update user profile
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:5000',
            'street_address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'zip' => 'nullable|string|max:20',
            'profileImage' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'currentPassword' => 'nullable|string|required_with:newPassword',
            'newPassword' => 'nullable|string|min:6|required_with:currentPassword',
            'confirmPassword' => 'nullable|string|same:newPassword|required_with:newPassword',
        ]);

        // Handle password change
        if ($request->filled('currentPassword') && $request->filled('newPassword')) {
            // Verify current password
            if (!Hash::check($request->currentPassword, $user->password)) {
                throw ValidationException::withMessages([
                    'currentPassword' => ['The current password is incorrect.']
                ]);
            }

            // Update password
            $user->password = Hash::make($request->newPassword);
        }

        // Handle profile image upload
        if ($request->hasFile('profileImage')) {
            // Delete old image if exists
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // Store new image
            $imagePath = $request->file('profileImage')->store('profile-images', 'public');
            $user->photo = $imagePath;
        }

        // Update user information
        $user->name = $validated['name'];
        $user->phone = $validated['phone'] ?? null;
        $user->bio = $validated['bio'] ?? null;
        $user->street_address = $validated['street_address'] ?? null;
        $user->city = $validated['city'] ?? null;
        $user->state = $validated['state'] ?? null;
        $user->country = $validated['country'] ?? null;
        $user->zip = $validated['zip'] ?? null;

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully!',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'photo' => $user->photo ? asset('storage/' . $user->photo) : null,
                'bio' => $user->bio,
                'street_address' => $user->street_address,
                'city' => $user->city,
                'state' => $user->state,
                'country' => $user->country,
                'zip' => $user->zip,
            ]
        ]);
    }

    /**
     * Delete profile image
     */
    public function deleteProfileImage()
    {
        $user = Auth::user();

        if ($user->photo && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
            $user->photo = null;
            $user->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Profile image deleted successfully!'
        ]);
    }
}
