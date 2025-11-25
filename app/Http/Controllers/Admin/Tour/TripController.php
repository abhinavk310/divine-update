<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    function list($id)
    {
        $tour_id = $id;
        $data = Trip::where('tour_id', $id)->oldest()->get();
        return view('admin.tour.trip.list', compact('data', 'id', 'tour_id'));
    }

    function form($tour_id, $id = null)
    {
        if ($id) {
            $data = Trip::findOrFail($id);
            return view('admin.tour.trip.form', compact('data', 'tour_id'));
        } else {
            return view('admin.tour.trip.form', compact('tour_id'));
        }
    }

    function submit(Request $request)
{
    $this->validate($request, [
        'id' => 'nullable|numeric|exists:trips,id',
        'tour_id' => 'required|numeric|exists:tours,id',
        'new_day' => 'required|string|max:150',
        'new_heading' => 'required|string',
        'new_desc' => 'required|string',
        'new_desc_two' => 'required|string',
    ]);

    $data = $request->id ? Trip::findOrFail($request->id) : new Trip();

    $data->tour_id = $request->tour_id;
    $data->day = $request->new_day;
    $data->heading = $request->new_heading;
    $data->desc = $request->new_desc;
    $data->desc_two = $request->new_desc_two;
    
    $data->save();

    return redirect()->route('admin.tour.trip.list', ['id' => $request->tour_id])
                     ->with('message', 'Trip saved successfully!');
}

    function update(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'id' => 'required|numeric|exists:trips,id',
            'old_day' => 'required|string|max:150',
            'old_heading' => 'required|string',
            'old_desc' => 'required|string',
            'old_desc_two' => 'required|string',

        ]);
        $data = Trip::findOrFail($request->id);
        $data->day = $request->old_day;
        $data->heading = $request->old_heading;
        $data->desc = $request->old_desc;
        $data->desc_two = $request->old_desc_two;

        $data->save();
        $response = [
            'status' => true,
            'tour_id' => $data->tour_id,
        ];
        return response()->json($response, 200);
    }

    function delete($id)
    {
        $data = Trip::findOrFail($id);
        $data->delete();
        return back();
    }
}
