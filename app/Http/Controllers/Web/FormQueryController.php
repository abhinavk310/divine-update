<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Daytour;
use App\Models\FormQuery;
use Illuminate\Http\Request;

class FormQueryController extends Controller
{
     public function form($id)
    {
        // dd($id);
        $package = Daytour::find($id);
        return view('web.form_query', compact('package'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'daytour_id'     => 'nullable|integer|exists:daytours,id',
            'package_select' => 'nullable|string|max:255',
            'date'           => 'nullable|date',
            'adult'          => 'nullable|integer|min:0|max:99',
            'children'       => 'nullable|integer|min:0|max:99',
            'name'           => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'email'          => 'nullable|email|max:255',
            'message'        => 'nullable|string|max:500',
        ]);

        FormQuery::create($request->all());

        return back()->with('message', 'Thank you for submitting the form!');
    }
}
