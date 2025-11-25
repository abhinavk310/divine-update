<?php

namespace App\Http\Controllers\Admin\Daytour;

use App\Http\Controllers\Controller;
use App\Models\FormQuery;
use Illuminate\Http\Request;

class FormQueryController extends Controller
{
     public function list(){
        $contacts = FormQuery::latest()->get();
        return view('admin.daytour.formquery.list',compact('contacts'));
    }

    public function delete($id){
        $contact = FormQuery::findOrFail($id);
        $contact->delete();
    }
}
