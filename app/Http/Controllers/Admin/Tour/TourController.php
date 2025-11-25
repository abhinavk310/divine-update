<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\BannerMaster;
use App\Models\Package;
use App\Models\Tour;
use App\Services\ImageService;
use Illuminate\Http\Request;

class TourController extends Controller
{
    function list(){
        $data = Tour::latest()->get();
        return view('admin.tour.list',compact('data'));
    }

    function form($id = null)  {
        $package = Package::get();
        $banner = BannerMaster::get();
        if ($id) {
            $data = Tour::findOrFail($id);
            return view('admin.tour.form',compact('data','package','banner'));
        }
        return view('admin.tour.form',compact('package','banner'));
    }

    function submit(Request $request) {

        // dd($request->all());
        
        $this->validate($request,[
            'tour_id' => 'nullable|numeric|exists:tours,id', 
            'is_banner' => 'required|string|in:1,2', 
            'package_id' => 'required_if:is_banner,1|nullable|numeric|exists:packages,id', 
            'banner_id' => 'required_if:is_banner,2|nullable|numeric|exists:banner_masters,id', 
            'heading' => 'required|string',
            'stay' => 'required|string|max:100',
            'price' => 'required|string|max:100',
            'image_one' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_two' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_three' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'banner_image' => 'required_if:is_banner,2|nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
        // dd($request->all());
        if ($request->tour_id) {
            $data = Tour::findOrFail($request->tour_id);
        } else {
            $data = new Tour();
        }
        switch ($request->is_banner) {
            case '1': // state
                $data->package_id = $request->package_id;
                $data->banner_id = null;
                $data->is_banner = 1;
                ImageService::delete($data->banner_image);
                
                break;
            case '2': //banner
                $data->package_id = null;
                $data->banner_id = $request->banner_id;
                $data->is_banner = 2;
                if($request->hasfile('banner_image')){
                    ImageService::delete($data->banner_image);
                    $data->banner_image = ImageService::save($request->file('banner_image'));
                }
                break;            
            default:
                break;
        }
        $data->heading = $request->heading;
        $data->stay = $request->stay;
        $data->price = $request->price;
        if($request->hasfile('image_one')){
            ImageService::delete($data->image_one);
            $data->image_one = ImageService::save($request->file('image_one'));
        }
        if($request->hasfile('image_two')){
            ImageService::delete($data->image_two);
            $data->image_two = ImageService::save($request->file('image_two'));
        }
        if($request->hasfile('image_three')){
            ImageService::delete($data->image_three);
            $data->image_three = ImageService::save($request->file('image_three'));
        }
        $data->save();
        return redirect()->route('admin.tour.list')->with('message','Package Added successfully');
    }

    public function status($id){
        $data = Tour::findOrFail($id);
        $data->status = $data->status == 1 ? 2 : 1 ;
        $data->save();
        return back();
    }
    public function feature($id){
        $data = Tour::findOrFail($id);
        $data->is_featured = $data->is_featured == 1 ? 2 : 1 ;
        $data->save();
        return back();
    }
    public function delete($id)
    {
        $data = Tour::findOrFail($id);
        $data->delete();
        return back()->with('message', 'Deleted successfully');
    }
}
