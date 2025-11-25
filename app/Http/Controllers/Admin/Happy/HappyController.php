<?php

namespace App\Http\Controllers\Admin\Happy;

use App\Http\Controllers\Controller;
use App\Models\Happy;
use App\Services\ImageService;
use Illuminate\Http\Request;

class HappyController extends Controller
{
    public function list(){
        $images = Happy::latest()->get();
        return view('admin.happy.list',compact('images'));
    }
    
    public function form(){
        return view('admin.happy.form');
    }

    public function add(Request $request){
        $this->validate($request,[
            'image' => 'required',
            'image.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        if($request->hasfile('image')) {
            foreach($request->file('image') as $file){
                $happy = new Happy();
                $happy->name = ImageService::save($file);
                $happy->save();
            }
            return redirect()->route('admin.happy.list')->with('message', 'Images has been successfully uploaded!');
        }else{
            return redirect()->route('admin.happy.list')->with('error', 'Something went wrong!!!!');
        }
    }

    public function delete($id){
        $image = Happy::findOrFail($id);
        ImageService::delete($image->name);
        $image->delete();
        return redirect()->route('admin.happy.list')->with('error', 'Image has been successfully deleted!');
    }
}
