<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller
{
    public function login(){
        if(Auth::check())
        {
            return redirect()->route('admindashboard');
        }else
        {
            return view('admin.auth.login');
        }
        
    }

    public function loginprocess(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect()->route('admindashboard');
        }else{
            return Redirect::back()->withErrors(['msg' => 'Invalid Credentials']);
        }
    }

    public function logout()
    {
        $url = url('admin/login');
        Auth::logout();
        return Redirect::to($url);
    }
}
