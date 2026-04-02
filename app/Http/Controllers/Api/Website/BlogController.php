<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    public function list()
    {
        $list = Blog::with('category')->where('status', 'publish')->get();

        return response()->json([
            'list' => $list,
            'status' => 200
        ]);
    }

    public function listGroupByCategory()
    {
        $blogs = Blog::with('category')
                    ->where('status', 'publish')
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
        $single = Blog::with('category')->where('slug', $slug)->where('status', 'publish')->get();

        return response()->json([
            'single' => $single,
            'status' => 200
        ]);
    }
}