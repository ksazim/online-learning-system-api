<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    public function list()
    {
        $list = Service::orderBy('order', 'ASC')->get();

        return response()->json([
            'list' => $list,
            'status' => 200
        ]);
    }

    public function single(string $id)
    {
        try {
            $single = Service::where('id', $id)->first();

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
            'service_title' => 'required|min:3',
            'status'        => 'required'
        ]);

        if($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        try {
            $icon = '';

            if ($request->hasFile('icon')) {
                $icon = uploadFile($request->file('icon'), 'services');
            } else {
                $icon = $request->icon;
            }

            $slug = generateSlug(Service::class, $request->service_title);

            Service::create([
                'service_title'     => $request->service_title,
                'icon'              => $icon,
                'short_description' => $request->short_description,
                'order'             => $request->order,
                'slug'              => $slug,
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
        $validate = Validator::make($request->all(), [
            'service_title' => 'required|min:3',
            'status'        => 'required'
        ]);

        if ($validate->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validate->errors()
            ]);
        }

        try {
            $item = Service::find($id);

            if (!$item) {
                return response()->json([
                    'status'  => 404,
                    'message' => 'No Data Found !'
                ]);
            }

            // ICON
            $icon = $request->icon;
            if ($request->hasFile('icon')) {
                $icon = uploadFile($request->file('icon'), 'services');
            }

            if ($item->service_title !== $request->service_title) {
                $slug = generateSlug(Service::class, $request->service_title, $id);
            } else {
                $slug = $item->slug;
            }

            // UPDATE
            $item->update([
                'service_title'     => $request->service_title,
                'slug'              => $slug,
                'icon'              => $icon,
                'short_description' => $request->short_description,
                'order'             => $request->order,
                'status'            => $request->status
            ]);

            return response()->json([
                'message' => "Update successful !",
                'status' => 200
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => "Internal Server Error !",
                'status' => 500
            ]);
        }
    }


    public function destroy($id)
    {
        try {
            $item = Service::find($id);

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
