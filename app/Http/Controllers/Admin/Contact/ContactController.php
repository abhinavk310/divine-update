<?php

namespace App\Http\Controllers\Admin\Contact;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function list(){
        $contacts = Contact::latest()->get();
        return view('admin.contact.list',compact('contacts'));
    }

    public function delete($id){
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return back()->with('message','Data Deleted Successfully');
    }
}
