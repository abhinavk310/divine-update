<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\DestinationForm;
use App\Models\Detail;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
     public function list() {
        $data = Destination::oldest()->get();
        return view('web.desti',compact('data'));
    }

    public function details($id) {
        $data = Destination::findOrFail($id);
        $latest_tour = Destination::where('id','!=',$id)->latest()->limit(4)->get();
         $site = Detail::where('destination_id',$id)->orderBy('id','asc')->get(); 
        return view('web.desti-det', compact('data','latest_tour','site'));
    }

    public function submit(Request $request){
        // dd($request->all());
        $this->validate($request,[
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'mobile' => 'required|numeric|digits:10',
            'date' => 'nullable|string',
            'member' => 'nullable|string',
            'place' => 'nullable|string',
        ]);


        $new_contact = new DestinationForm();
        $new_contact->name = $request->name;
        $new_contact->email = $request->email;
        $new_contact->mobile = $request->phone;
        $new_contact->date = $request->date;
        $new_contact->member = $request->member;
        $new_contact->place = $request->place;
        $new_contact->save();
        return back()->with('message', 'Thank You for submitting the form');
    }
}
