<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Http\Resources\Admin\ContactResource;

class ContactController extends Controller
{
    public function list(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        
        $students = Contact::latest()
            ->paginate($perPage);

        return response()->json([
            'list' => ContactResource::collection($students),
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
            \Log::error('Contact list error: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to retrieve contacts',
                'status' => 500
            ], 500);
        }
    }

    /**
     * Get single student with enrollments
     */
    public function show(string $id)
    {
        $contact = Contact::find($id);

        if (!$contact) {
            return response()->json([
                'message' => 'Contact not found',
                'status' => 404
            ], 404);
        }

        return response()->json([
            'single' => new ContactResource($contact),
            'status' => 200
        ]);
        try {
        } catch (\Exception $e) {
            \Log::error('Contact show error: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to retrieve contact details',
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
            $contact = Contact::find($id);

            if (!$contact) {
                return response()->json([
                    'message' => 'Contact not found',
                    'status' => 404
                ], 404);
            }
            
            try {
                $contact->delete();

                return response()->json([
                    'message' => 'Contact deleted successfully',
                    'status' => 200
                ]);
            } catch (\Exception $e) {
                throw $e;
            }
        } catch (\Exception $e) {
            \Log::error('Contact delete error: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to delete contact',
                'status' => 500
            ], 500);
        }
    }
}
