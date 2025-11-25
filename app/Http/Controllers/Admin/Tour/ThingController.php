<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\Thing;
use Illuminate\Http\Request;

class ThingController extends Controller
{
   function list($id)
    {
        $tour_id = $id;
        $data = Thing::where('tour_id', $id)->oldest()->get();
        return view('admin.tour.thing.list', compact('data', 'id', 'tour_id'));
    }

    function form($tour_id, $id = null)
    {
        if ($id) {
            $data = Thing::findOrFail($id);
            return view('admin.tour.thing.form', compact('data', 'tour_id'));
        } else {
            return view('admin.tour.thing.form', compact('tour_id'));
        }
    }

    function submit(Request $request)
{
    $this->validate($request, [
        'id' => 'nullable|numeric|exists:things,id',
        'tour_id' => 'required|numeric|exists:tours,id',
        'new_heading' => 'required|string',
    ]);

    $data = $request->id ? Thing::findOrFail($request->id) : new Thing();

    $data->tour_id = $request->tour_id;
    $data->heading = $request->new_heading;
    
    $data->save();

    return redirect()->route('admin.tour.thing.list', ['id' => $request->tour_id])
                     ->with('message', 'Thing saved successfully!');
}

    function update(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'id' => 'required|numeric|exists:things,id',
            'old_heading' => 'required|string',

        ]);
        $data = Thing::findOrFail($request->id);
        $data->heading = $request->old_heading;

        $data->save();
        $response = [
            'status' => true,
            'tour_id' => $data->tour_id,
        ];
        return response()->json($response, 200);
    }

    function delete($id)
    {
        $data = Thing::findOrFail($id);
        $data->delete();
        return back();
    }

}
