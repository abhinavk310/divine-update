<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\Tourdetail;
use Illuminate\Http\Request;

class TourDetailController extends Controller
{
    function form($id)  {
        $data = Tourdetail::where('tour_id',$id)->first();
        return view('admin.tour.detail.form',compact('data','id'));
    }

    function submit(Request $request)  {
        
        $this->validate($request,[
            'tourdetail_id' => 'nullable|numeric|exists:tourdetails,id',
            'tour_id' => 'required|numeric|exists:tours,id',
            'desc_one' => 'required|string',
            'desc_two' => 'required|string',
        ]);
        // dd($request->all());

        if ($request->tourdetail_id) {
            $data = Tourdetail::findOrFail($request->tourdetail_id);
        } else {
            $data = new Tourdetail();
        }
        $data->tour_id = $request->tour_id;
        $data->desc_one = $request->desc_one;
        $data->desc_two = $request->desc_two;
       
        if ($data->save()) {
            return redirect()->route('admin.tour.list')->with('message','Data Updated Successfully');
        } else {
            return back()->with('error','Something Went Wrong!!!');
        }

    }
}
