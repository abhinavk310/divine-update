<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\Cancellation;
use Illuminate\Http\Request;

class CancellationController extends Controller
{
   function list($id)
    {
        $tour_id = $id;
        $data = Cancellation::where('tour_id', $id)->oldest()->get();
        return view('admin.tour.cancellation.list', compact('data', 'id', 'tour_id'));
    }

    function form($tour_id, $id = null)
    {
        if ($id) {
            $data = Cancellation::findOrFail($id);
            return view('admin.tour.cancellation.form', compact('data', 'tour_id'));
        } else {
            return view('admin.tour.cancellation.form', compact('tour_id'));
        }
    }

    function submit(Request $request)
{
    $this->validate($request, [
        'id' => 'nullable|numeric|exists:cancellations,id',
        'tour_id' => 'required|numeric|exists:tours,id',
        'new_desc' => 'required|string',
    ]);

    $data = $request->id ? Cancellation::findOrFail($request->id) : new Cancellation();
    $data->tour_id = $request->tour_id;
    $data->desc = $request->new_desc;
    
    $data->save();

    return redirect()->route('admin.tour.cancellation.list', ['id' => $request->tour_id])
                     ->with('message', 'Cancellation saved successfully!');
}

    function update(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'id' => 'required|numeric|exists:cancellations,id',
            'old_desc' => 'required|string',

        ]);
        $data = Cancellation::findOrFail($request->id);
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
        $data = Cancellation::findOrFail($id);
        $data->delete();
        return back();
    }
}
