<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Blogcategories;
use App\Models\category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard.index');
    }
    public function showCategory()
    {
        $categories = category::all();
        $data = compact('categories');
        return view('admin.categories.addcategory')->with($data);
    }
    public function createCategory(Request $request)
    {

        $request->validate([
            "add_user_id" => "required",
            "name" => "required",
            "url" => "required",
            "description" => "required",
            "type" => "required",
            'status' => 'required',
        ]);

        $category = new category;

        $category->add_user_id = $request['add_user_id'];
        $category->name = $request['name'];
        $category->url = $request['url'];
        $category->description = $request['description'];
        $category->type = $request['type'];
        $category->child_of = $request['child_of'];
        $category->status = $request['status'];
        $category->meta_title = $request['meta_title'];
        $category->meta_keyword = $request['meta_keyword'];
        $category->meta_description = $request['meta_description'];

        if ($request->hasFile('icon')) {
            $iconname = rand() . '.' . $request->file('icon')->getClientOriginalExtension();
            $request->file('icon')->move(public_path('uploads'), $iconname);
            $category->icon = $iconname;
        }
        if ($request->hasFile('image')) {
            $imagename = rand() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('uploads'), $imagename);
            $category->image = $imagename;
        }
        if ($request->hasFile('banner_image')) {
            $banner_image = rand() . '.' . $request->file('banner_image')->getClientOriginalExtension();
            $request->file('banner_image')->move(public_path('uploads'), $banner_image);
            $category->banner_image = $banner_image;
        }
        if ($request->hasFile('meta_image')) {
            $meta_image = rand() . '.' . $request->file('meta_image')->getClientOriginalExtension();
            $request->file('meta_image')->move(public_path('uploads'), $meta_image);
            $category->meta_image = $meta_image;
        }
        $category->save();
        return redirect('admin/allcategory')->with('success', 'Category Added successfully');
    }

    public function allcategory()
    {
        $categories = category::orderBy('id', 'desc')->paginate(6);
        $data = compact('categories');
        return view('admin.categories.allcategory')->with($data);
    }

    public function delete($id)
    {
        $category = category::find($id);
        if (!is_null($category)) {
            $category->delete();
        }
        return redirect('admin/allcategory')->with('success', 'Category Deleted Successfully');
    }

    public function edit($id)
    {
        $category = category::find($id);
        $allcategories = category::where('id','!=',$id)->get();
        $data = compact('category','allcategories');
        return view('admin.categories.editcategory')->with($data);
    }

    public function update($id, Request $request)
    {
        $category = category::find($id);
        $request->validate([
            "add_user_id" => "required",
            "name" => "required",
            "url" => "required",
            "description" => "required",
            "type" => "required",
            'status' => 'required',
        ]);
        $category->add_user_id = $request['add_user_id'];
        $category->name = $request['name'];
        $category->url = $request['url'];
        $category->description = $request['description'];
        $category->type = $request['type'];
        $category->child_of = $request['child_of'];
        $category->status = $request['status'];
        $category->meta_title = $request['meta_title'];
        $category->meta_keyword = $request['meta_keyword'];
        $category->meta_description = $request['meta_description'];

        if ($request->hasFile('icon')) {
            $iconname = rand() . '.' . $request->file('icon')->getClientOriginalExtension();
            $request->file('icon')->move(public_path('uploads'), $iconname);
            $category->icon = $iconname;
        }
        if ($request->hasFile('image')) {
            $imagename = rand() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('uploads'), $imagename);
            $category->image = $imagename;
        }
        if ($request->hasFile('banner_image')) {
            $banner_image = rand() . '.' . $request->file('banner_image')->getClientOriginalExtension();
            $request->file('banner_image')->move(public_path('uploads'), $banner_image);
            $category->banner_image = $banner_image;
        }
        if ($request->hasFile('meta_image')) {
            $meta_image = rand() . '.' . $request->file('meta_image')->getClientOriginalExtension();
            $request->file('meta_image')->move(public_path('uploads'), $meta_image);
            $category->meta_image = $meta_image;
        }
        $category->update();
        return redirect('admin/allcategory')->with('success', 'Category Updated successfully');
    }

    public function blogcategory()
    {
        return view('admin.blogcategories.addblogcategory');
    }

    public function allblogcategories()
    {
        $blogcategories = Blogcategories::orderBy('id', 'desc')->paginate(6);
        $data = compact('blogcategories');
        
        return view('admin.blogcategories.allblogcategory')->with($data);
    }

    public function storeblogcategory(Request $request)
    {
        $request->validate([
            "add_user_id" => "required",
            "name" => "required",
            "url" => "required",
            "description" => "required",
            'status' => 'required',
        ]);

        $blogcategory = new Blogcategories;

        $blogcategory->add_user_id = $request['add_user_id'];
        $blogcategory->name = $request['name'];
        $blogcategory->url = $request['url'];
        $blogcategory->description = $request['description'];
        $blogcategory->status = $request['status'];
        $blogcategory->meta_title = $request['meta_title'];
        $blogcategory->meta_keyword = $request['meta_keyword'];
        $blogcategory->meta_description = $request['meta_description'];

        if ($request->hasFile('meta_image')) {
            $meta_image = rand() . '.' . $request->file('meta_image')->getClientOriginalExtension();
            $request->file('meta_image')->move(public_path('uploads'), $meta_image);
            $blogcategory->meta_image = $meta_image;
        }

        $blogcategory->save();
        return redirect('admin/blogs/allcategories')->with('success', 'Category Added successfully');
    }

    public function deleteblogcategories($id)
    {
        Blog::where('category_id','=',$id)->delete();
        Blogcategories::where('id','=',$id)->delete();
        return redirect('admin/blogs/allcategories')->with('success', 'Category Deleted Successfully');
    }

    public function editblogcategories($id)
    {
        $blogcategory = Blogcategories::find($id);
        $data = compact('blogcategory');
        return view('admin.blogcategories.editblogcategory')->with($data);
    }

    public function updateblodcategories($id, Request $request)
    {
        $blogcategory = Blogcategories::find($id);
        $request->validate([
            "add_user_id" => "required",
            "name" => "required",
            "url" => "required",
            "description" => "required",
            'status' => 'required',
        ]);
        $blogcategory->add_user_id = $request['add_user_id'];
        $blogcategory->name = $request['name'];
        $blogcategory->url = $request['url'];
        $blogcategory->description = $request['description'];
        $blogcategory->status = $request['status'];
        $blogcategory->meta_title = $request['meta_title'];
        $blogcategory->meta_keyword = $request['meta_keyword'];
        $blogcategory->meta_description = $request['meta_description'];

        if ($request->hasFile('meta_image')) {
            $meta_image = rand() . '.' . $request->file('meta_image')->getClientOriginalExtension();
            $request->file('meta_image')->move(public_path('uploads'), $meta_image);
            $blogcategory->meta_image = $meta_image;
        }
        $blogcategory->update();
        return redirect('admin/blogs/allcategories')->with('success', 'Category Updated successfully');
    }

    public function addblog(){
        
        $blogcategories = Blogcategories::all();
        $data = compact('blogcategories');
        return view('admin.blogs.addblog')->with($data);
    }

    public function storeblog(Request $request)
    {
        $request->validate([
            "add_user_id" => "required",
            "category_id" => "required",
            "title" => "required",
            "url" => "required",
            "content" => "required",
            'status' => 'required',
        ]);

        $blog = new Blog;

        $blog->add_user_id = $request['add_user_id'];
        $blog->title = $request['title'];
        $blog->url = $request['url'];
        $blog->category_id = $request['category_id'];
        $blog->content = $request['content'];
        $blog->status = $request['status'];
        $blog->meta_title = $request['meta_title'];
        $blog->meta_keyword = $request['meta_keyword'];
        $blog->meta_description = $request['meta_description'];

        if ($request->hasFile('image')) {
            $image = rand() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('uploads'), $image);
            $blog->image = $image;
        }
        if ($request->hasFile('meta_image')) {
            $meta_image = rand() . '.' . $request->file('meta_image')->getClientOriginalExtension();
            $request->file('meta_image')->move(public_path('uploads'), $meta_image);
            $blog->meta_image = $meta_image;
        }
        
        $blog->save();
        return redirect('admin/blogs/allblogs')->with('success', 'Blog Added successfully');
    }
    public function allblogs()
    {
        $blogs = DB::table('blogs')
            ->join('blogcategories', 'blogs.category_id', '=', 'blogcategories.id')
            ->select('blogs.*', 'blogcategories.name')
            ->orderByDesc('id')
            ->paginate(7);

        $data = compact('blogs');
        return view('admin.blogs.allblogs')->with($data);
    }

    public function deleteblog($id)
    {
        $blog = Blog::find($id);
        if (!is_null($blog)) {
            $blog->delete();
        }
        return redirect('admin/blogs/allblogs')->with('success', 'Blog Deleted Successfully');
    }

    public function editblog($id){

        $blogcategories = Blogcategories::all();
        $blogs = Blog::find($id);
        $data = compact('blogs','blogcategories');
        return view('admin.blogs.editblog')->with($data);
    }

    public function updateblog($id, Request $request)
    {
        $request->validate([
            "add_user_id" => "required",
            "category_id" => "required",
            "title" => "required",
            "url" => "required",
            "content" => "required",
            'status' => 'required',
        ]);

        $blog = Blog::find($id);

        $blog->add_user_id = $request['add_user_id'];
        $blog->title = $request['title'];
        $blog->url = $request['url'];
        $blog->category_id = $request['category_id'];
        $blog->content = $request['content'];
        $blog->status = $request['status'];
        $blog->meta_title = $request['meta_title'];
        $blog->meta_keyword = $request['meta_keyword'];
        $blog->meta_description = $request['meta_description'];

        if ($request->hasFile('image')) {
            $image = rand() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('uploads'), $image);
            $blog->image = $image;
        }
        if ($request->hasFile('meta_image')) {
            $meta_image = rand() . '.' . $request->file('meta_image')->getClientOriginalExtension();
            $request->file('meta_image')->move(public_path('uploads'), $meta_image);
            $blog->meta_image = $meta_image;
        }
        
        $blog->update();
        return redirect('admin/blogs/allblogs')->with('success', 'Blog Updated successfully');
    }
    
    public function changepassword(){
        return view('admin.myprofile.profile');
    }
    public function updatepassword(Request $request){
        $request->validate([
            "old_password" => "required",
            "new_password" => "required",
            "confirm_password" => "required|same:new_password",
        ]);
        if(!Hash::check($request->old_password, auth()->user()->password)){
            return redirect('admin/profile')->with("error", "Old Password Doesn't match!");
        }
        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);
        return  redirect('admin/profile')->with("success", "Password changed successfully!");
    }
    public function profileupdate(Request $request){
        $request->validate([
            "name" => "required"
        ]);

        $profile = User::find(Auth::user()->id);

        $profile->name = $request['name'];
        $profile->aboutme = $request['aboutme'];

        if ($request->hasFile('image')) {
            $image = rand() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('uploads'), $image);
            $profile->image = $image;
        }

        $profile->update();
        return redirect('admin/profile')->with('success', 'Profile Updated Successfully');
    }
}
