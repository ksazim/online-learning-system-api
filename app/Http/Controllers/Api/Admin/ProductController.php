<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function list()
    {
        $list = Product::with('category')->get();

        return response()->json([
            'list' => $list,
            'status' => 200
        ]);
    }

    public function single(string $id)
    {
        try {
            $single = Product::with('category')->where('id', $id)->first();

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
            'product_name'    => 'required|min:3',
            'description'     => 'required|min:5',
            'status'          => 'required'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        $filePath = '';

            if ($request->hasFile('image')) {
                $filePath = uploadFile($request->file('image'), 'products');
            }

            $slug = generateSlug(Product::class, $request->product_name);

            Product::create([
                'product_name' => $request->product_name,
                'description'  => $request->description,
                'category_id'  => $request->category_id,
                'live_link'    => $request->live_link,
                'image'        => $filePath,
                'slug'         => $slug,
                'availability' => $request->availability,
                'price'        => $request->price,
                'status'       => $request->status
            ]);

            return response()->json([
                'message' => "Created successfully !",
                'status' => 200
            ]);

        try {
            $filePath = '';

            if ($request->hasFile('image')) {
                $filePath = uploadFile($request->file('image'), 'products');
            }

            $slug = generateSlug(Product::class, $request->product_name);

            Product::create([
                'product_name' => $request->product_name,
                'description'  => $request->description,
                'category_id'  => $request->category_id,
                'live_link'    => $request->live_link,
                'image'        => $filePath,
                'slug'         => $slug,
                'availability' => $request->availability,
                'price'        => $request->price,
                'status'       => $request->status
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
            'product_name'    => 'required|min:3',
            'description'     => 'required|min:5',
            'status'          => 'required'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        try {
            $item = Product::find($id); 

            if(!$item) {
                return response()->json([
                    'status'   => 404,
                    'message'  => 'No Data Found !'
                ]);    
            }

            $filePath = $item->image;

            if ($request->hasFile('image')) {
                $filePath = uploadFile($request->file('image'), 'products');
            }

            if ($item->product_name !== $request->product_name) {
                $slug = generateSlug(Product::class, $request->product_name, $id);
            } else {
                $slug = $item->slug;
            }

            $item->update([
                'product_name' => $request->product_name,
                'description'  => $request->description,
                'category_id'  => $request->category_id,
                'live_link'    => $request->live_link,
                'image'        => $filePath,
                'slug'         => $slug,
                'availability' => $request->availability,
                'price'        => $request->price,
                'status'       => $request->status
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
            $item = Product::find($id);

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
