<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\Inclusion;
use Illuminate\Http\Request;

class InclusionController extends Controller
{
   function list($id)
    {
        $tour_id = $id;
        $data = Inclusion::where('tour_id', $id)->oldest()->get();
        return view('admin.tour.inclusion.list', compact('data', 'id', 'tour_id'));
    }

    function form($tour_id, $id = null)
    {
        if ($id) {
            $data = Inclusion::findOrFail($id);
            return view('admin.tour.inclusion.form', compact('data', 'tour_id'));
        } else {
            return view('admin.tour.inclusion.form', compact('tour_id'));
        }
    }

    function submit(Request $request)
{
    $this->validate($request, [
        'id' => 'nullable|numeric|exists:inclusions,id',
        'tour_id' => 'required|numeric|exists:tours,id',
        'new_desc' => 'required|string',
    ]);

    $data = $request->id ? Inclusion::findOrFail($request->id) : new Inclusion();

    $data->tour_id = $request->tour_id;
    $data->desc = $request->new_desc;
    
    $data->save();

    return redirect()->route('admin.tour.inclusion.list', ['id' => $request->tour_id])
                     ->with('message', 'Inclusion saved successfully!');
}

    function update(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'id' => 'required|numeric|exists:inclusions,id',
            'old_desc' => 'required|string',

        ]);
        $data = Inclusion::findOrFail($request->id);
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
        $data = Inclusion::findOrFail($id);
        $data->delete();
        return back();
    }
}
