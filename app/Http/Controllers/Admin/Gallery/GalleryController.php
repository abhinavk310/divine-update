<?php

namespace App\Http\Controllers\Admin\Gallery;

use App\Http\Controllers\Controller;
use App\Models\GalleryOne;
use App\Services\ImageService;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function list(){
        $images = GalleryOne::latest()->get();
        return view('admin.gallery.list',compact('images'));
    }
    
    public function form(){
        return view('admin.gallery.form');
    }

    public function add(Request $request){
        $this->validate($request,[
            'image' => 'required',
            'image.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        if($request->hasfile('image')) {
            foreach($request->file('image') as $file){
                $gallery = new GalleryOne();
                $gallery->name = ImageService::save($file);
                $gallery->save();
            }
            return redirect()->route('admin.gallery.list')->with('message', 'Images has been successfully uploaded!');
        }else{
            return redirect()->route('admin.gallery.list')->with('error', 'Something went wrong!!!!');
        }
    }

    public function delete($id){
        $image = GalleryOne::findOrFail($id);
        ImageService::delete($image->name);
        $image->delete();
        return redirect()->route('admin.gallery.list')->with('error', 'Image has been successfully deleted!');
    }
}
