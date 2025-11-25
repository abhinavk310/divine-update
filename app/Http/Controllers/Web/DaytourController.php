<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Daytour;
use App\Models\DaytourItinerary;
use Illuminate\Http\Request;

class DaytourController extends Controller
{
    public function list() {
        $data = Daytour::latest()->get();
        return view('web.day-tour',compact('data'));
    }

    public function details($id) {
        $data = Daytour::findOrFail($id);
        $latest_tour = Daytour::where('id','!=',$id)->latest()->limit(4)->get();
         $itinerary = DaytourItinerary::where('daytour_id',$id)->orderBy('id','asc')->get(); 
        return view('web.day-det', compact('data','latest_tour','itinerary'));
    }
}
