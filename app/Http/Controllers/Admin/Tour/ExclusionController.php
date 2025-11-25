<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\Exclusion;
use Illuminate\Http\Request;

class ExclusionController extends Controller
{
     function list($id)
    {
        $tour_id = $id;
        $data = Exclusion::where('tour_id', $id)->oldest()->get();
        return view('admin.tour.exclusion.list', compact('data', 'id', 'tour_id'));
    }

    function form($tour_id, $id = null)
    {
        if ($id) {
            $data = Exclusion::findOrFail($id);
            return view('admin.tour.exclusion.form', compact('data', 'tour_id'));
        } else {
            return view('admin.tour.exclusion.form', compact('tour_id'));
        }
    }

    function submit(Request $request)
{
    $this->validate($request, [
        'id' => 'nullable|numeric|exists:exclusions,id',
        'tour_id' => 'required|numeric|exists:tours,id',
        'new_desc' => 'required|string',
    ]);

    $data = $request->id ? Exclusion::findOrFail($request->id) : new Exclusion();
    $data->tour_id = $request->tour_id;
    $data->desc = $request->new_desc;
    
    $data->save();

    return redirect()->route('admin.tour.exclusion.list', ['id' => $request->tour_id])
                     ->with('message', 'Exclusion saved successfully!');
}

    function update(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'id' => 'required|numeric|exists:exclusions,id',
            'old_desc' => 'required|string',

        ]);
        $data = Exclusion::findOrFail($request->id);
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
        $data = Exclusion::findOrFail($id);
        $data->delete();
        return back();
    }
}
