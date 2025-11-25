<?php

namespace App\Http\Controllers\Admin\Gallerytwo;

use App\Http\Controllers\Controller;
use App\Models\Gallerytwo;
use App\Services\ImageService;
use Illuminate\Http\Request;

class GallerytwoController extends Controller
{
    public function list(){
        $images = Gallerytwo::latest()->get();
        return view('admin.gallerytwo.list',compact('images'));
    }
    
    public function form(){
        return view('admin.gallerytwo.form');
    }

    public function add(Request $request){
        $this->validate($request,[
            'image' => 'required',
            'image.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        if($request->hasfile('image')) {
            foreach($request->file('image') as $file){
                $gallerytwo = new Gallerytwo();
                $gallerytwo->name = ImageService::save($file);
                $gallerytwo->save();
            }
            return redirect()->route('admin.gallerytwo.list')->with('message', 'Images has been successfully uploaded!');
        }else{
            return redirect()->route('admin.gallerytwo.list')->with('error', 'Something went wrong!!!!');
        }
    }

    public function delete($id){
        $image = Gallerytwo::findOrFail($id);
        ImageService::delete($image->name);
        $image->delete();
        return redirect()->route('admin.gallerytwo.list')->with('error', 'Image has been successfully deleted!');
    }
}
