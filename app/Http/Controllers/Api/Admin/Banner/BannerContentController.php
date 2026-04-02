<?php

namespace App\Http\Controllers\Api\Admin\Banner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BannerContent;
use Illuminate\Support\Facades\Validator;

class BannerContentController extends Controller
{
    public function list()
    {
        $list = BannerContent::where('status', 'active')->get();

        return response()->json([
            'list' => $list,
            'status' => 200
        ]);
    }

    public function single(string $id)
    {
        try {
            $single = BannerContent::where('id', $id)->where('status', 'active')->first();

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
            'banner_id'   => 'required',
            'file'        => 'required'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        try {
            $filePath = '';

            if ($request->hasFile('file')) {
                $filePath = uploadFile($request->file('file'), 'banner');
            }

            BannerContent::create([
                'banner_id'         => $request->banner_id,
                'file'              => $filePath,
                'headline'          => $request->headline,
                'short_description' => $request->short_description,
                'link'              => $request->link,
                'order'             => $request->order,
                'status'            => $request->status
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
        try {
            $item = BannerContent::find($id); 

            if(!$item) {
                return response()->json([
                    'status'   => 404,
                    'message'  => 'No Data Found !'
                ]);    
            }

            $filePath = $item->file;

            if ($request->hasFile('file')) {
                $filePath = uploadFile($request->file('file'), 'banner');
            }

            $item->update([
                'banner_id'         => $request->banner_id,
                'file'              => $filePath,
                'headline'          => $request->headline,
                'short_description' => $request->short_description,
                'link'              => $request->link,
                'order'             => $request->order,
                'status'            => $request->status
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
            $item = BannerContent::find($id);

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
