<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\Validator;

class BlogController extends Controller
{
    public function list()
    {
        $list = Blog::with('category')->get();

        return response()->json([
            'list' => $list,
            'status' => 200
        ]);
    }

    public function single(string $id)
    {
        try {
            $single = Blog::with('category')->where('id', $id)->first();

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
            'title'       => 'required|min:3',
            'description' => 'required|min:10'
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
                $filePath = uploadFile($request->file('image'), 'blogs');
            }

            $slug = generateSlug(Blog::class, $request->title);

            $blog = Blog::create([
                'title'       => $request->title,
                'user_id'     => auth()->id(),
                'category_id' => $request->category_id,
                'image'       => $filePath,
                'slug'        => $slug,
                'description' => $request->description,
                'status'      => $request->status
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
            'title'       => 'required|min:3',
            'description' => 'required|min:10'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        try {
            $item = Blog::find($id); 

            if(!$item) {
                return response()->json([
                    'status'   => 404,
                    'message'  => 'No Data Found !'
                ]);    
            }

            $filePath = $item->image;

            if ($request->hasFile('image')) {
                $filePath = uploadFile($request->file('image'), 'blogs');
            }

            if ($item->title !== $request->title) {
                $slug = generateSlug(Blog::class, $request->title, $id);
            } else {
                $slug = $item->slug;
            }

            $item->update([
                'title'       => $request->title,
                'user_id'     => auth()->id(),
                'category_id' => $request->category_id,
                'image'       => $filePath,
                'slug'        => $slug,
                'description' => $request->description,
                'status'      => $request->status
            ]);

            if ($request->category_id) {
                $item->categories()->sync($request->category_id);  
            }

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
            $item = Blog::find($id);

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
