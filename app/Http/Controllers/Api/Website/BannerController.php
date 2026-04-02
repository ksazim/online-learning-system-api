<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Banner;
use App\Models\BannerContent;

class BannerController extends Controller
{
    public function banner()
    {
        $banner = Banner::with('contents')->where('status', 'active')->first();

        return response()->json([
            'banner' => $banner,
            'status' => 200
        ]);
    }
}
