<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Safari;
use Illuminate\Http\Request;

class SafariController extends Controller
{
    public function submit(Request $request){
        $this->validate($request,[
            'safari_name' => 'required|string|max:100',
            'zone' => 'required|string|max:100',
            'date' => 'required|string|max:100',
            'time' => 'required|string|max:100',
            'member' => 'required|string|max:100',
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'mobile' => 'required|numeric|digits:10',
        ]);
        // dd($request->all());


        $new_contact = new Safari();
        $new_contact->safari_name = $request->safari_name;
        $new_contact->zone = $request->zone;
        $new_contact->time = $request->time;
        $new_contact->date = $request->date;
        $new_contact->member = $request->member;
        $new_contact->name = $request->name;
        $new_contact->email = $request->email;
        $new_contact->mobile = $request->mobile;
        $new_contact->save();
        return back()->with('message', 'Thank you. Your submission has been done successfully');
    }
}
