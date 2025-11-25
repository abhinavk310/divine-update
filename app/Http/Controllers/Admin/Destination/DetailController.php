<?php

namespace App\Http\Controllers\Admin\Destination;

use App\Http\Controllers\Controller;
use App\Models\Detail;
use App\Services\ImageService;
use Illuminate\Http\Request;

class DetailController extends Controller
{
   function list($id) {
        $data = Detail::where('destination_id',$id)->oldest()->get();
        return view('admin.destination.detail.list',compact('data','id'));
    }
    function submit(Request $request) {
        $this->validate($request,[
            'destination_id' => 'required|numeric|exists:destinations,id',
            'heading' => 'required|string|max:1000',
            'desc_one' => 'required|string',
            'image_one' => 'nullable|mimes:jpg,jpeg,png|max:1024',
        ]);
        // dd($request->all());

        $data = new Detail();
        $data->destination_id = $request->destination_id;
        $data->heading = $request->heading;
        $data->desc_one = $request->desc_one;
        if($request->hasfile('image_one')){
            ImageService::delete($data->image_one);
            $data->image_one = ImageService::save($request->file('image_one'));
        }
        $data->save();
        $response = [
            'status' => true,
        ];
        return response()->json($response, 200);
    }

    function update(Request $request) {
        // dd($request->all());
        $this->validate($request,[
            'id' => 'required|numeric|exists:details,id',
            'heading' => 'required|string|max:150',
            'desc_one' => 'required|string',
            'image_one' => 'required_without:id|nullable|mimes:jpg,jpeg,png|max:1024',
        ]);
        $data = Detail::findOrFail($request->id);
        $data->heading = $request->heading;
        $data->desc_one = $request->desc_one;
        if($request->hasfile('image_one')){
            ImageService::delete($data->image_one);
            $data->image_one = ImageService::save($request->file('image_one'));
        }
        $data->save();
        $response = [
            'status' => true,
            'destination_id' => $data->destination_id,
        ];
        return response()->json($response, 200);
    }

    function delete($id){
        $data = Detail::findOrFail($id);
        ImageService::delete($data->image);
        $data->delete();
        return back();
    }
}
