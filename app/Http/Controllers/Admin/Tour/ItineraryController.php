<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\Itinerary;
use Illuminate\Http\Request;

class ItineraryController extends Controller
{
    function list($id)
    {
        $tour_id = $id;
        $data = Itinerary::where('tour_id', $id)->oldest()->get();
        return view('admin.tour.itinerary.list', compact('data', 'id', 'tour_id'));
    }

    function form($tour_id, $id = null)
    {
        if ($id) {
            $data = Itinerary::findOrFail($id);
            return view('admin.tour.itinerary.form', compact('data', 'tour_id'));
        } else {
            return view('admin.tour.itinerary.form', compact('tour_id'));
        }
    }

    function submit(Request $request)
{
    $this->validate($request, [
        'id' => 'nullable|numeric|exists:itineraries,id',
        'tour_id' => 'required|numeric|exists:tours,id',
        'new_day' => 'required|string|max:150',
        'new_heading' => 'required|string',
        'new_desc' => 'required|string',
    ]);

    $data = $request->id ? Itinerary::findOrFail($request->id) : new Itinerary();

    $data->tour_id = $request->tour_id;
    $data->day = $request->new_day;
    $data->heading = $request->new_heading;
    $data->desc = $request->new_desc;
    
    $data->save();

    return redirect()->route('admin.tour.itinerary.list', ['id' => $request->tour_id])
                     ->with('message', 'Itinerary saved successfully!');
}

    function update(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'id' => 'required|numeric|exists:itineraries,id',
            'old_day' => 'required|string|max:150',
            'old_heading' => 'required|string',
            'old_desc' => 'required|string',

        ]);
        $data = Itinerary::findOrFail($request->id);
        $data->day = $request->old_day;
        $data->heading = $request->old_heading;
        $data->desc = $request->old_desc;

        $data->save();
        $response = [
            'status' => true,
            'tour_id' => $data->tour_id,
        ];
        return response()->json($response, 200);
    }

    function delete($id)
    {
        $data = Itinerary::findOrFail($id);
        $data->delete();
        return back();
    }
}
