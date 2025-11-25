<?php

namespace App\Http\Controllers\Admin\Traveller;

use App\Http\Controllers\Controller;
use App\Models\Traveller;
use Illuminate\Http\Request;

class TravellerController extends Controller
{
    public function list(){
        $contacts = Traveller::latest()->get();
        return view('admin.traveller.list',compact('contacts'));
    }

    public function delete($id){
        $contact = Traveller::findOrFail($id);
        $contact->delete();
        return back()->with('message','Data Deleted Successfully');
    }
}
