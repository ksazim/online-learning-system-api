<?php

namespace App\Http\Controllers\Api\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{
    public function list()
    {
        $list = Faq::where('status', 'active')->get();

        return response()->json([
            'list' => $list,
            'status' => 200
        ]);
    }
}
