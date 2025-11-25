<?php

namespace App\Http\Controllers\Admin\Safari;

use App\Http\Controllers\Controller;
use App\Models\Safari;
use Illuminate\Http\Request;

class SafariController extends Controller
{
    public function list(){
        $contacts = Safari::latest()->get();
        return view('admin.safari.list',compact('contacts'));
    }

    public function delete($id){
        $contact = Safari::findOrFail($id);
        $contact->delete();
        return back()->with('message','Data Deleted Successfully');
    }
}
