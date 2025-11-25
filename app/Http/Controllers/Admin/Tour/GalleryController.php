<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Services\ImageService;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
     function list($id)
    {
        $tour_id = $id;
        $data = Gallery::where('tour_id', $id)->oldest()->get();
        return view('admin.tour.gallery.list', compact('data', 'id', 'tour_id'));
    }

    function form($tour_id, $id = null)
    {
        if ($id) {
            $data = Gallery::findOrFail($id);
            return view('admin.tour.gallery.form', compact('data', 'tour_id'));
        } else {
            return view('admin.tour.gallery.form', compact('tour_id'));
        }
    }

    function submit(Request $request)
    {
        $this->validate($request, [
            'id' => 'nullable|numeric|exists:galleries,id',
            'tour_id' => 'required|numeric|exists:tours,id',
            'new_image_one' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->id ? Gallery::findOrFail($request->id) : new Gallery();

        $data->tour_id = $request->tour_id;
        if ($request->hasfile('new_image_one')) {
            ImageService::delete($data->image_one);
            $data->image_one = ImageService::save($request->file('new_image_one'));
        }

        $data->save();

        return redirect()->route('admin.tour.gallery.list', ['id' => $request->tour_id])
            ->with('message', 'Gallery saved successfully!');
    }

    function update(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'id' => 'required|numeric|exists:galleries,id',
            'old_image_one' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'

        ]);
        $data = Gallery::findOrFail($request->id);
        if ($request->hasFile('old_image_one')) {
            ImageService::delete($data->image_one);
            $data->image_one = ImageService::save($request->file('old_image_one'));
        }
        $data->save();
        $response = [
            'status' => true,
            'tour_id' => $data->tour_id,
        ];
        return response()->json($response, 200);
    }

    function delete($id)
    {
        $data = Gallery::findOrFail($id);
        $data->delete();
        return back();
    }
}
