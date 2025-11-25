<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\ItineraryForm;
use Illuminate\Http\Request;

class ItineraryFormController extends Controller
{
    public function list(){
        $contacts = ItineraryForm::latest()->get();
        return view('admin.tour.itinerary_form.list',compact('contacts'));
    }

    public function delete($id){
        $contact = ItineraryForm::findOrFail($id);
        $contact->delete();
    }
}
