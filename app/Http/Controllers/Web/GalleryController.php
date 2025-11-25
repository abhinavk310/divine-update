<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryOne;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    function list(){
        $images = GalleryOne::latest()->get();
        return view('web.gallery',compact('images'));
    }
}
