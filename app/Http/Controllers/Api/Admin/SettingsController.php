<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    public function index()
    {
        try {
            $setting = Setting::first();
            
            if (!$setting) {
                return response()->json([
                    'success' => false,
                    'message' => 'No settings found',
                    'data' => null
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Settings retrieved successfully',
                'data' => $setting
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Update settings (alternative method using updateOrCreate)
     */
    public function updateOrCreate(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'company_name' => 'required|string|max:255',
                'logo' => 'nullable',
                'company_phone' => 'nullable|string|max:20',
                'company_email' => 'nullable|email|max:255',
                'company_address' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Get the first setting ID if exists
            $existingSetting = Setting::first();

            $filePath = $existingSetting->logo;

            if ($request->hasFile('logo')) {
                $filePath = uploadFile($request->file('logo'), 'brand');
            }
            
            $setting = Setting::updateOrCreate(
                ['id' => $existingSetting->id ?? 1], // Use existing ID or default to 1
                [
                    'company_name' => $request->company_name,
                    'logo' => $filePath,
                    'company_phone' => $request->company_phone,
                    'company_email' => $request->company_email,
                    'company_address' => $request->company_address,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => $setting->wasRecentlyCreated ? 'Settings created successfully' : 'Settings updated successfully',
                'data' => $setting
            ], $setting->wasRecentlyCreated ? 201 : 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
