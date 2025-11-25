<?php

namespace App\Http\Controllers\Admin\Destination;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Services\ImageService;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function list()
    {
        $data = Destination::oldest()->get();
        return view('admin.destination.list', compact('data'));
    }

    // public function form($id = null)
    // {
    //     $destination = $id ? Destination::findOrFail($id) : new Destination();
    //     return view('admin.destination.form', compact('destination'));
    // }
    public function form($id = null)
{
    $data = $id ? Destination::findOrFail($id) : new Destination();
    return view('admin.destination.form', compact('data'));
}

    public function submit(Request $request)
    {
        $request->validate([
            'destination_id' => 'nullable|numeric|exists:destinations,id',
            'heading' => 'required|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'heading_one' => 'nullable|string|max:500',
            'image_one' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->destination_id ? Destination::findOrFail($request->destination_id) : new Destination();
        $data->heading = $request->heading;
        $data->heading_one = $request->heading_one;

        if ($request->hasFile('image')) {
            if ($data->image) {
                ImageService::delete($data->image);
            }
            $data->image = ImageService::save($request->file('image'));
        }

        if ($request->hasFile('image_one')) {
            if ($data->image_one) {
                ImageService::delete($data->image_one);
            }
            $data->image_one = ImageService::save($request->file('image_one'));
        }

        $data->save();
        return redirect()->route('admin.destination.list')->with('message', $request->destination_id ? 'Destination Updated Successfully' : 'Destination Added Successfully');
    }

    public function status($id)
    {
        $data = Destination::findOrFail($id);
        $data->status = $data->status == 1 ? 0 : 1;
        $data->save();
        return back()->with('message', 'Status Updated Successfully');
    }

    public function feature($id)
    {
        $data = Destination::findOrFail($id);
        $data->is_featured = $data->is_featured == 1 ? 0 : 1;
        $data->save();
        return back()->with('message', 'Feature Status Updated Successfully');
    }

    public function delete($id)
    {
        $data = Destination::findOrFail($id);
        if ($data->image) {
            ImageService::delete($data->image);
        }
        $data->delete();
        return back()->with('message', 'Destination Deleted Successfully');
    }
}
