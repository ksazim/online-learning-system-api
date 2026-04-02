<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function list()
    {
        $list = Product::where('status', 'active')->get();

        return response()->json([
            'list' => $list,
            'status' => 200
        ]);
    }

    public function listGroupByCategory()
    {
        $blogs = Product::with('category')
                    ->where('status', 'active')
                    ->get();

        // Group by category name
        $grouped = $blogs->groupBy(function ($blog) {
            return $blog->category->name ?? 'Uncategorized';
        });

        return response()->json([
            'list' => $grouped,
            'status' => 200
        ]);
    }

    public function single(string $slug)
    {
        try {
            $single = Product::where('slug', $slug)->where('status', 'active')->first();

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
}
