<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setup;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class SetupController extends Controller
{
    /**
     * Display the setup configuration.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function show()
    {
        try {
            // Get the first (and should be only) setup record
            $setup = Setup::first();

            if (!$setup) {
                // Return empty structure if no setup exists yet
                return response()->json([
                    'brand_name' => '',
                    'tagline' => '',
                    'short_description' => '',
                    'logoUrl' => null,
                    'faviconUrl' => null,
                    'primary_color' => '#4f46e5',
                    'secondary_color' => '#10b981',
                    'email' => '',
                    'phone' => '',
                    'alternate_phone' => '',
                    'whatsapp' => '',
                    'address' => '',
                    'city' => '',
                    'state' => '',
                    'zip_code' => '',
                    'country' => '',
                    'facebook' => '',
                    'twitter' => '',
                    'instagram' => '',
                    'linkedin' => '',
                    'youtube' => '',
                    'business_hours' => '',
                    'meta_description' => '',
                    'meta_keywords' => '',
                    'copyright' => '',
                    'enable_notifications' => true,
                    'enable_newsletter' => true,
                    'maintenance_mode' => false,
                ], 200);
            }

            // Add full URLs for logo and favicon
            $setupData = $setup->toArray();
            $setupData['logoUrl'] = $setup->logo ? $setup->logo : null;
            $setupData['faviconUrl'] = $setup->favicon ? $setup->favicon : null;

            return response()->json($setupData, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch setup data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store or update the setup configuration.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            // Validation rules
            $validator = Validator::make($request->all(), [
                'brand_name' => 'required|string|max:255',
                'tagline' => 'nullable|string|max:255',
                'short_description' => 'nullable|string|max:1000',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,ico|max:512',
                'primary_color' => 'nullable|string|max:7',
                'secondary_color' => 'nullable|string|max:7',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'alternate_phone' => 'nullable|string|max:20',
                'whatsapp' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
                'city' => 'nullable|string|max:100',
                'state' => 'nullable|string|max:100',
                'zip_code' => 'nullable|string|max:20',
                'country' => 'nullable|string|max:100',
                'facebook' => 'nullable|url|max:255',
                'twitter' => 'nullable|url|max:255',
                'instagram' => 'nullable|url|max:255',
                'linkedin' => 'nullable|url|max:255',
                'youtube' => 'nullable|url|max:255',
                'business_hours' => 'nullable|string|max:1000',
                'meta_description' => 'nullable|string|max:160',
                'meta_keywords' => 'nullable|string|max:255',
                'copyright' => 'nullable|string|max:255',
                'enable_notifications' => 'nullable|in:0,1,true,false',
                'enable_newsletter' => 'nullable|in:0,1,true,false',
                'maintenance_mode' => 'nullable|in:0,1,true,false',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Get existing setup or create new instance
            $setup = Setup::first();
            $isNewSetup = !$setup;
            
            if ($isNewSetup) {
                $setup = new Setup();
            }

            // Handle logo upload
            if ($request->hasFile('logo')) {
                // Delete old logo if exists
                if ($setup->logo && Storage::exists($setup->logo)) {
                    Storage::delete($setup->logo);
                }
                
                $logoPath = $request->file('logo')->store('setup/logos', 'public');
                $setup->logo = $logoPath;
            }

            // Handle favicon upload
            if ($request->hasFile('favicon')) {
                // Delete old favicon if exists
                if ($setup->favicon && Storage::exists($setup->favicon)) {
                    Storage::delete($setup->favicon);
                }
                
                $faviconPath = $request->file('favicon')->store('setup/favicons', 'public');
                $setup->favicon = $faviconPath;
            }

            // Update all other fields
            $setup->brand_name = $request->input('brand_name');
            $setup->tagline = $request->input('tagline');
            $setup->short_description = $request->input('short_description');
            $setup->primary_color = $request->input('primary_color', '#4f46e5');
            $setup->secondary_color = $request->input('secondary_color', '#10b981');
            
            // Contact information
            $setup->email = $request->input('email');
            $setup->phone = $request->input('phone');
            $setup->alternate_phone = $request->input('alternate_phone');
            $setup->whatsapp = $request->input('whatsapp');
            
            // Address
            $setup->address = $request->input('address');
            $setup->city = $request->input('city');
            $setup->state = $request->input('state');
            $setup->zip_code = $request->input('zip_code');
            $setup->country = $request->input('country');
            
            // Social media
            $setup->facebook = $request->input('facebook');
            $setup->twitter = $request->input('twitter');
            $setup->instagram = $request->input('instagram');
            $setup->linkedin = $request->input('linkedin');
            $setup->youtube = $request->input('youtube');
            
            // Business hours
            $setup->business_hours = $request->input('business_hours');
            
            // SEO & Legal
            $setup->meta_description = $request->input('meta_description');
            $setup->meta_keywords = $request->input('meta_keywords');
            $setup->copyright = $request->input('copyright');
            
            // Additional settings - handle boolean conversion
            $setup->enable_notifications = filter_var($request->input('enable_notifications', true), FILTER_VALIDATE_BOOLEAN);
            $setup->enable_newsletter = filter_var($request->input('enable_newsletter', true), FILTER_VALIDATE_BOOLEAN);
            $setup->maintenance_mode = filter_var($request->input('maintenance_mode', false), FILTER_VALIDATE_BOOLEAN);

            $setup->save();

            // Prepare response with full URLs
            $setupData = $setup->toArray();
            $setupData['logoUrl'] = $setup->logo ? Storage::url($setup->logo) : null;
            $setupData['faviconUrl'] = $setup->favicon ? Storage::url($setup->favicon) : null;

            return response()->json([
                'message' => $isNewSetup ? 'Setup created successfully' : 'Setup updated successfully',
                'data' => $setupData
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to save setup',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete logo or favicon.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteImage(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'type' => 'required|in:logo,favicon'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $setup = Setup::first();

            if (!$setup) {
                return response()->json([
                    'message' => 'Setup not found'
                ], 404);
            }

            $type = $request->input('type');

            if ($type === 'logo' && $setup->logo) {
                if (Storage::exists($setup->logo)) {
                    Storage::delete($setup->logo);
                }
                $setup->logo = null;
            } elseif ($type === 'favicon' && $setup->favicon) {
                if (Storage::exists($setup->favicon)) {
                    Storage::delete($setup->favicon);
                }
                $setup->favicon = null;
            }

            $setup->save();

            return response()->json([
                'message' => ucfirst($type) . ' deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete image',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}