<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\Confirmation;
use Illuminate\Http\Request;

class ConfirmationController extends Controller
{
    function list($id)
    {
        $tour_id = $id;
        $data = Confirmation::where('tour_id', $id)->oldest()->get();
        return view('admin.tour.confirmation.list', compact('data', 'id', 'tour_id'));
    }

    function form($tour_id, $id = null)
    {
        if ($id) {
            $data = Confirmation::findOrFail($id);
            return view('admin.tour.confirmation.form', compact('data', 'tour_id'));
        } else {
            return view('admin.tour.confirmation.form', compact('tour_id'));
        }
    }

    function submit(Request $request)
{
    $this->validate($request, [
        'id' => 'nullable|numeric|exists:confirmations,id',
        'tour_id' => 'required|numeric|exists:tours,id',
        'new_desc' => 'required|string',
    ]);

    $data = $request->id ? Confirmation::findOrFail($request->id) : new Confirmation();
    $data->tour_id = $request->tour_id;
    $data->desc = $request->new_desc;
    
    $data->save();

    return redirect()->route('admin.tour.confirmation.list', ['id' => $request->tour_id])
                     ->with('message', 'Confirmation saved successfully!');
}

    function update(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'id' => 'required|numeric|exists:confirmations,id',
            'old_desc' => 'required|string',

        ]);
        $data = Confirmation::findOrFail($request->id);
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
        $data = Confirmation::findOrFail($id);
        $data->delete();
        return back();
    }
}
