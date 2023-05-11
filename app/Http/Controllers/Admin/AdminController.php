<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
class AdminController extends Controller
{
    public function dashboard(){
        return view('admin.index');
    }
    public function showCategory(){
        return view('admin.categories.addcategory');
    }
    public function createCategory(Request $request){

        // echo"<pre>";
        // print_r($request->all());
        // echo"</pre>";

        $request->validate([
            "add_user_id"=>"required",
            "name"=>"required",
            "url"=>"required",
            "description"=>"required",
            "type"=>"required",
            "icon"=>"required|image|mimes:jpeg,png,jpg,gif,svg",
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'banner_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'status' => 'required',
            'meta_title' => 'required',
            'meta_keyword' => 'required',
            'meta_description' => 'required',
            'meta_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $category = new category;

        $category->add_user_id = $request['add_user_id'];
        $category->name = $request['name'];
        $category->url = $request['url'];
        $category->description = $request['description'];
        $category->type = $request['type'];
        $category->status = $request['status'];
        $category->meta_title = $request['meta_title'];
        $category->meta_keyword = $request['meta_keyword'];
        $category->meta_description = $request['meta_description'];

        if($request->hasFile('icon')){
            $iconname = rand() . '.' . $request->file('icon')->getClientOriginalExtension();
            $request->file('icon')->move(public_path('uploads'), $iconname);
            $category->icon = $iconname;
        }
        if($request->hasFile('image')){
            $imagename = rand() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('uploads'), $imagename);
            $category->image = $imagename;
        }
        if($request->hasFile('banner_image')){
            $banner_image = rand() . '.' . $request->file('banner_image')->getClientOriginalExtension();
            $request->file('banner_image')->move(public_path('uploads'), $banner_image);
            $category->banner_image = $banner_image;
        }
        if($request->hasFile('meta_image')){
            $meta_image = rand() . '.' . $request->file('meta_image')->getClientOriginalExtension();
            $request->file('meta_image')->move(public_path('uploads'), $meta_image);
            $category->meta_image = $meta_image;
        }
        
        $category->save();

        return redirect('admin/allcategory')->with('success','Category Added successfully');
      
        
    }


    public function allcategory(){
        $categories = category::paginate(10);
        $data = compact('categories');
        return view('admin.categories.allcategory')->with($data);
    }


    public function delete($id){
        $category = category::find($id);
        if(!is_null($category)){
         $category->delete();
        }
        return redirect('admin/allcategory')->with('success','Category Deleted Successfully');
     }

     public function edit($id){
        $category = category::find($id);
        $data = compact('category');
        return view('admin.categories.editcategory')->with($data);  
    }

    public function update($id , Request $request){
        $category = category::find($id);

        $request->validate([
            "add_user_id"=>"required",
            "name"=>"required",
            "url"=>"required",
            "description"=>"required",
            "type"=>"required",
            // "icon"=>"required|image|mimes:jpeg,png,jpg,gif,svg",
            // 'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            // 'banner_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'status' => 'required',
            'meta_title' => 'required',
            'meta_keyword' => 'required',
            'meta_description' => 'required',
            // 'meta_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg'
        ]);

 
        $category->add_user_id = $request['add_user_id'];
        $category->name = $request['name'];
        $category->url = $request['url'];
        $category->description = $request['description'];
        $category->type = $request['type'];
        $category->status = $request['status'];
        $category->meta_title = $request['meta_title'];
        $category->meta_keyword = $request['meta_keyword'];
        $category->meta_description = $request['meta_description'];

        if($request->hasFile('icon')){
            $iconname = rand() . '.' . $request->file('icon')->getClientOriginalExtension();
            $request->file('icon')->move(public_path('uploads'), $iconname);
            $category->icon = $iconname;
        }
        if($request->hasFile('image')){
            $imagename = rand() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('uploads'), $imagename);
            $category->image = $imagename;
        }
        if($request->hasFile('banner_image')){
            $banner_image = rand() . '.' . $request->file('banner_image')->getClientOriginalExtension();
            $request->file('banner_image')->move(public_path('uploads'), $banner_image);
            $category->banner_image = $banner_image;
        }
        if($request->hasFile('meta_image')){
            $meta_image = rand() . '.' . $request->file('meta_image')->getClientOriginalExtension();
            $request->file('meta_image')->move(public_path('uploads'), $meta_image);
            $category->meta_image = $meta_image;
        }
        
        $category->update();
       

        return redirect('admin/allcategory')->with('success','Category Updated successfully');
      
    }

}
