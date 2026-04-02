<?php

namespace App\Http\Controllers\Api\Common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Course;
use App\Models\Instructor;
use App\Http\Resources\SystemResource;

class SystemController extends Controller
{
    public function students() {
        $list = User::get();

        return response()->json([
            'list' => SystemResource::collection($list),
            'status' => 200
        ]);
    }

    public function courses() {
        $list = Course::get();

        return response()->json([
            'list' => SystemResource::collection($list),
            'status' => 200
        ]);
    }

    public function instructors() {
        $list = Instructor::get();

        return response()->json([
            'list' => SystemResource::collection($list),
            'status' => 200
        ]);
    }
}
