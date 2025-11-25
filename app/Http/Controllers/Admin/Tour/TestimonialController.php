<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\ImageService;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    function list($id)
    {
        $tour_id = $id;
        $data = Testimonial::where('tour_id', $id)->oldest()->get();
        return view('admin.tour.testimonial.list', compact('data', 'id', 'tour_id'));
    }

    function form($tour_id, $id = null)
    {
        if ($id) {
            $data = Testimonial::findOrFail($id);
            return view('admin.tour.testimonial.form', compact('data', 'tour_id'));
        } else {
            return view('admin.tour.testimonial.form', compact('tour_id'));
        }
    }

    function submit(Request $request)
    {
        $this->validate($request, [
            'id' => 'nullable|numeric|exists:testimonials,id',
            'tour_id' => 'required|numeric|exists:tours,id',
            'new_name' => 'required|string',
            'new_desc' => 'required|string',
            'new_image_one' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->id ? Testimonial::findOrFail($request->id) : new Testimonial();

        $data->tour_id = $request->tour_id;
        $data->name = $request->new_name;
        $data->desc = $request->new_desc;
        if ($request->hasfile('new_image_one')) {
            ImageService::delete($data->image_one);
            $data->image_one = ImageService::save($request->file('new_image_one'));
        }

        $data->save();

        return redirect()->route('admin.tour.testimonial.list', ['id' => $request->tour_id])
            ->with('message', 'Testimonial saved successfully!');
    }

    function update(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'id' => 'required|numeric|exists:testimonials,id',
            'old_name' => 'required|string',
            'old_desc' => 'required|string',
            'old_image_one' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'

        ]);
        $data = Testimonial::findOrFail($request->id);
        $data->name = $request->old_name;
        $data->desc = $request->old_desc;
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
        $data = Testimonial::findOrFail($id);
        $data->delete();
        return back();
    }
}
