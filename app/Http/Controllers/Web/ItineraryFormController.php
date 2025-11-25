<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ItineraryForm;
use App\Models\Package;
use App\Models\Tour;

class ItineraryFormController extends Controller
{
    public function form($id)
    {
        // dd($id);
        $package = Tour::find($id);
        return view('web.itinerary-form', compact('package'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'package_id'     => 'nullable|integer|exists:tours,id',
            'package_select' => 'nullable|string|max:255',
            'date'           => 'nullable|date',
            'adult'          => 'nullable|integer|min:0|max:99',
            'children'       => 'nullable|integer|min:0|max:99',
            'name'           => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'email'          => 'nullable|email|max:255',
            'message'        => 'nullable|string|max:500',
        ]);

        ItineraryForm::create($request->all());

        return back()->with('message', 'Thank you for submitting the form!');
    }
}
