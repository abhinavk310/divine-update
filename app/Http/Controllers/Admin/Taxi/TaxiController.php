<?php

namespace App\Http\Controllers\Admin\Taxi;

use App\Http\Controllers\Controller;
use App\Models\Taxi;
use Illuminate\Http\Request;

class TaxiController extends Controller
{
     public function list(){
        $contacts = Taxi::latest()->get();
        return view('admin.taxi.list',compact('contacts'));
    }

    public function delete($id){
        $contact = Taxi::findOrFail($id);
        $contact->delete();
        return back()->with('message','Data Deleted Successfully');
    }
}
