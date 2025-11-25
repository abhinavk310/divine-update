<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function submit(Request $request){
        // dd($request->all());
        $this->validate($request,[
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'phone' => 'required|numeric|digits:10',
            'message' => 'nullable|string|max:500',
        ]);


        $new_contact = new Contact();
        $new_contact->name = $request->name;
        $new_contact->email = $request->email;
        $new_contact->mobile = $request->phone;
        $new_contact->message = $request->message;
        $new_contact->save();
        return back()->with('message', 'Thank You for submitting the form');
    }
}
