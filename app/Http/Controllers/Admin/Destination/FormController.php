<?php

namespace App\Http\Controllers\Admin\Destination;

use App\Http\Controllers\Controller;
use App\Models\DestinationForm;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function list(){
        $contacts = DestinationForm::latest()->get();
        return view('admin.desform.list',compact('contacts'));
    }

    public function delete($id){
        $contact = DestinationForm::findOrFail($id);
        $contact->delete();
        return back()->with('message','Data Deleted Successfully');
    }
}
