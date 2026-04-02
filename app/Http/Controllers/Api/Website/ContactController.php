<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ContactController extends Controller
{

    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name'           => 'required|min:3',
            'contact_number' => 'required',
            'message'        => 'required|min:5'
        ]);

        if ($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        $email = null;
        $phone = null;

        // Check if contact_number is an email
        if (filter_var($request->contact_number, FILTER_VALIDATE_EMAIL)) {
            $email = $request->contact_number;
        } else {
            $phone = $request->contact_number;
        }

        Contact::create([
            'name'    => $request->name,
            'email'   => $email,
            'phone'   => $phone,
            'message' => $request->message
        ]);

        return response()->json([
            'message' => 'The query was submitted successfully!',
            'status'  => 200
        ]);
    }
}
