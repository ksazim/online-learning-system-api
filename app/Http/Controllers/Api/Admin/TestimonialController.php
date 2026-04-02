<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Validator;

class TestimonialController extends Controller
{
    public function list()
    {
        $list = Testimonial::get();

        return response()->json([
            'list' => $list,
            'status' => 200
        ]);
    }

    public function single(string $productId)
    {
        try {
            $single = Testimonial::where('id', $productId)->first();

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

    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name'     => 'required|min:3',
            'feedback' => 'required|min:10',
            'status'   => 'required'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        try {
            $filePath = '';

            if ($request->hasFile('image')) {
                $filePath = uploadFile($request->file('image'), 'testimonials');
            }

            Testimonial::create([
                'name'       => $request->name,
                'phone'      => $request->phone,
                'email'      => $request->email,
                'image'      => $filePath,
                'profession' => $request->profession,
                'feedback'   => $request->feedback,
                'order'      => $request->order,
                'status'     => $request->status,
            ]);

            return response()->json([
                'message' => "Created successfully !",
                'status' => 200
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error !",
                'status' => 500
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'name'     => 'required|min:3',
            'feedback' => 'required|min:10',
            'status'   => 'required'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        try {
            $item = Testimonial::find($id); 

            if(!$item) {
                return response()->json([
                    'status'   => 404,
                    'message'  => 'No Data Found !'
                ]);    
            }

            $filePath = $item->image;

            if ($request->hasFile('image')) {
                $filePath = uploadFile($request->file('image'), 'testimonials');
            }

            $item->update([
                'name'       => $request->name,
                'phone'      => $request->phone,
                'email'      => $request->email,
                'image'      => $filePath,
                'profession' => $request->profession,
                'feedback'   => $request->feedback,
                'order'      => $request->order,
                'status'     => $request->status,
            ]);

            return response()->json([
                'message' => "Update successful !",
                'status' => 200
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error !",
                'status' => 500
            ]);
        }
    }

    public function destroy($id)
    {
        try {
            $item = Testimonial::find($id);

            if(!$item) {
                return response()->json([
                    'status'   => 404,
                    'message'  => 'No Data Found !'
                ]);    
            }

            $item->delete();

            return response()->json([
                'status'   => 200,
                'message' => "Deleted Successfully !"
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error !",
                'status' => 500
            ]);
        }
    }
}
