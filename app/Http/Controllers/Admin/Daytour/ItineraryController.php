<?php

namespace App\Http\Controllers\Admin\Daytour;

use App\Http\Controllers\Controller;
use App\Models\DaytourItinerary;
use Illuminate\Http\Request;

class ItineraryController extends Controller
{
   function list($id)
    {
        $daytour_id = $id;
        $data = DaytourItinerary::where('daytour_id', $id)->oldest()->get();
        return view('admin.daytour.itinerary.list', compact('data', 'id', 'daytour_id'));
    }

    function form($daytour_id, $id = null)
    {
        if ($id) {
            $data = DaytourItinerary::findOrFail($id);
            return view('admin.daytour.itinerary.form', compact('data', 'daytour_id'));
        } else {
            return view('admin.daytour.itinerary.form', compact('daytour_id'));
        }
    }

    function submit(Request $request)
{
    $this->validate($request, [
        'id' => 'nullable|numeric|exists:daytour_itineraries,id',
        'daytour_id' => 'required|numeric|exists:daytours,id',
        'new_day' => 'required|string|max:150',
        'new_heading' => 'required|string',
        'new_desc' => 'required|string',
    ]);

    $data = $request->id ? DaytourItinerary::findOrFail($request->id) : new DaytourItinerary();

    $data->daytour_id = $request->daytour_id;
    $data->day = $request->new_day;
    $data->heading = $request->new_heading;
    $data->desc = $request->new_desc;
    
    $data->save();

    return redirect()->route('admin.daytour.itinerary.list', ['id' => $request->daytour_id])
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
        $data = DaytourItinerary::findOrFail($request->id);
        $data->day = $request->old_day;
        $data->heading = $request->old_heading;
        $data->desc = $request->old_desc;

        $data->save();
        $response = [
            'status' => true,
            'daytour_id' => $data->daytour_id,
        ];
        return response()->json($response, 200);
    }

    function delete($id)
    {
        $data = DaytourItinerary::findOrFail($id);
        $data->delete();
        return back();
    }
}
