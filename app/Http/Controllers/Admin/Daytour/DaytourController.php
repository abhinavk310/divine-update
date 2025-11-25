<?php

namespace App\Http\Controllers\Admin\Daytour;

use App\Http\Controllers\Controller;
use App\Models\Daytour;
use App\Services\ImageService;
use Illuminate\Http\Request;

class DaytourController extends Controller
{
    public function list()
    {
        $data = Daytour::latest()->get();
        return view('admin.daytour.list', compact('data'));
    }

    public function form($id = null)
    {
        $daytour = $id ? Daytour::findOrFail($id) : new Daytour();
        return view('admin.daytour.form', compact('daytour'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'daytour_id' => 'nullable|numeric|exists:daytours,id',
            'heading' => 'required|string|max:500',
            'desc_one' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->daytour_id ? Daytour::findOrFail($request->daytour_id) : new Daytour();
        $data->heading = $request->heading;
        $data->desc_one = $request->desc_one;

        if ($request->hasFile('image')) {
            if ($data->image) {
                ImageService::delete($data->image);
            }
            $data->image = ImageService::save($request->file('image'));
        }

        $data->save();
        return redirect()->route('admin.daytour.list')->with('message', $request->daytour_id ? 'Day tour Updated Successfully' : 'Day tour Added Successfully');
    }

    public function status($id)
    {
        $data = Daytour::findOrFail($id);
        $data->status = $data->status == 1 ? 0 : 1;
        $data->save();
        return back()->with('message', 'Status Updated Successfully');
    }

    public function feature($id)
    {
        $data = Daytour::findOrFail($id);
        $data->is_featured = $data->is_featured == 1 ? 0 : 1;
        $data->save();
        return back()->with('message', 'Feature Status Updated Successfully');
    }

    public function delete($id)
    {
        $data = Daytour::findOrFail($id);
        if ($data->image) {
            ImageService::delete($data->image);
        }
        $data->delete();
        return back()->with('message', 'Day Tour Deleted Successfully');
    }
}
