<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function list()
    {
        $list = Testimonial::where('status', 'active')->get();

        return response()->json([
            'list' => $list,
            'status' => 200
        ]);
    }
}
