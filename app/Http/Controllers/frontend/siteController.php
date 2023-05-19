<?php

namespace App\Http\Controllers\frontend;
use Illuminate\Support\Facades\Hash;
use Session;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Models\category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class siteController extends Controller
{

    public function login()
    {
        if(Auth::check())
            {
                if(Auth::user()->user_type == 'admin')
                {
                    return redirect()->route('admindashboard');
                }else{
                    return redirect()->route('homepage');
                }
            }else{
                return view('frontend.auth.login');
            }
    }  
      
    public function customLogin(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $data = $request->all();
        $credentials = $request->only('email', 'password','user_type');

        if (Auth::attempt($credentials)) {
            return redirect()->route('homepage');
        }
        return redirect("login")->with('error', 'Invalid Credentials');
    }


    public function register()
    {
        if(Auth::check())
            {
                if(Auth::user()->user_type == 'admin')
                {
                    return redirect()->route('admindashboard');
                }else{
                    return redirect()->route('homepage');
                }
            }else{
                return view('frontend.auth.register');
            }
    }
      
    public function customRegistration(Request $request)
    {  
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);
           
        $data = $request->all();
        $check = $this->create($data);

        return redirect()->route('homepage');
    }

    public function create(array $data)
    {
      return User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
        'user_type' => $data['user_type']
      ]);
    }  

    public function signOut() {
            Auth::logout();
            return redirect()->route('login');
        }

    public function landing(){
        $categories = category::orderBy('id', 'desc')->whereNull('child_of')->limit(8)->get();
        $data = compact('categories');
        return view('frontend.homepage.index')->with($data);
    }
    public function category(){
        $categories = category::orderBy('id', 'desc')->whereNull('child_of')->get();
        $data = compact('categories');
        return view('frontend.categories.allcategories')->with($data);
    }
    public function categorydetail($id){
        $category = category::where('url' , $id)->get()->first();
        return view('frontend.categories.categorydetail')->with(array('category'=>$category));
    }
    public function add_detail(){
        return view('frontend.ad-details-left');
    }
}
