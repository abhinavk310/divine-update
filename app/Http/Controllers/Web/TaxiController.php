<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Taxi;
use Illuminate\Http\Request;

class TaxiController extends Controller
{
    public function submit(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'vehicle'       => 'required|string|max:255',

            'location'      => 'nullable|string|max:255',
            'date'          => 'nullable|date',          // or string if you don’t store a real DATE column
            'time'          => 'nullable|string|max:255',

            'drop_location' => 'nullable|string|max:255',
            'drop_date'     => 'nullable|date',
            'drop_time'     => 'nullable|string|max:255',

            'total'         => 'nullable|numeric',
            'adult'         => 'nullable|integer|min:0',
            'children'      => 'nullable|integer|min:0',

            'name'          => 'nullable|string|max:255',
            'phone'         => 'nullable|string|max:20',
            'email'         => 'nullable|email|max:255',
            'place'         => 'nullable|string|max:255',
            'message'       => 'nullable|string|max:500',
        ]);


        $new_contact = new Taxi();
        $new_contact->vehicle        = $request->vehicle;
        $new_contact->location       = $request->location;
        $new_contact->date           = $request->date;
        $new_contact->time           = $request->time;
        $new_contact->drop_location  = $request->drop_location;
        $new_contact->drop_date      = $request->drop_date;
        $new_contact->drop_time      = $request->drop_time;
        $new_contact->total          = $request->total;
        $new_contact->adult          = $request->adult;
        $new_contact->children       = $request->children;
        $new_contact->name           = $request->name;
        $new_contact->phone          = $request->phone;
        $new_contact->email          = $request->email;
        $new_contact->place          = $request->place;
        $new_contact->message        = $request->message;
        $new_contact->save();
        return back()->with('message', 'Thank You for submitting the form');
    }
}
