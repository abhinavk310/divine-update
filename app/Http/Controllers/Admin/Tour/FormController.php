<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\TourForm;
use Illuminate\Http\Request;

class FormController extends Controller
{
   public function list(){
        $contacts = TourForm::latest()->get();
        return view('admin.tourform.list',compact('contacts'));
    }

    public function delete($id){
        $contact = TourForm::findOrFail($id);
        $contact->delete();
        return back()->with('message','Data Deleted Successfully');
    }
}
