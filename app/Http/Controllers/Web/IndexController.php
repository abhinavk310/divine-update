<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Daytour;
use App\Models\Destination;
use App\Models\Gallerytwo;
use App\Models\Happy;
use App\Models\Package;
use App\Models\Tour;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    function index(){
        // $featured = Package::where('is_featured',1)->where('status',1)->latest()->get();
        $data = Destination::oldest()->get();
        $day = Daytour::latest()->get();
        $banner_one = Tour::where('banner_id',1)->where('status',1)->latest()->get();
        $banner_two = Tour::where('banner_id',2)->where('status',1)->latest()->get();
        $packages = Package::all();
        $packageData = Tour::all();
         $happy = Happy::latest()->get();
         $gallerytwo = Gallerytwo::latest()->get();

        $packagesWithData = $packages->map(function ($package) use ($packageData) {
            $package->data = $packageData->where('package_id', $package->id)->values();
            return $package;
        });
        // dd($packagesWithData);
        return view('web.index',compact('data','day','banner_one','banner_two','packagesWithData','happy','gallerytwo'));
    }
}
