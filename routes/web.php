<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\frontend\siteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Routing\Router;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/




// frontend Routes
Route::get('/register', [siteController::class, 'register']);
Route::post('custom-registration', [siteController::class, 'customRegistration'])->name('register.custom'); 
Route::get('login', [siteController::class, 'login'])->name('login');
Route::post('custom-login', [siteController::class, 'customLogin'])->name('login.custom'); 
Route::get('signout', [siteController::class, 'signOut'])->name('signout');
Route::get('/', [siteController::class, 'landing'])->name('homepage');
Route::get('/category', [siteController::class, 'category']);
Route::get('/category/{id}', [siteController::class, 'categorydetail']);
Route::get('/ad-detail', [siteController::class, 'add_detail']);



// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'w'])->name('dashboard');


// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });



// Admin Routes
Route::group(['prefix' => 'admin'], function () {
    Route::get('login', [LoginController::class, 'login'])->name('admin.login');;
    Route::POST('loginprocess', [LoginController::class, 'loginprocess']);
    Route::middleware('admin')->group(function () {
        Route::get('logout', [LoginController::class, 'logout']);
        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admindashboard');
        Route::get('addcategory', [AdminController::class, 'showCategory']);
        Route::post('addcategory', [AdminController::class, 'createCategory']);
        Route::get('allcategory', [AdminController::class, 'allCategory']);
        Route::get('/delete/{id}', [AdminController::class, "delete"]);
        Route::get('/edit/{id}', [AdminController::class, "edit"]);
        Route::post('/update/{id}', [AdminController::class, "update"]);
        Route::get('/blogs/blogcategories', [AdminController::class, "blogcategory"]);
        Route::post('/blogs/blogcategories', [AdminController::class, "storeblogcategory"]);
        Route::get('/blogs/allcategories', [AdminController::class, "allblogcategories"]);
        Route::get('/blogs/delete/{id}', [AdminController::class, "deleteblogcategories"]);
        Route::get('/blogs/edit/{id}', [AdminController::class, "editblogcategories"]);
        Route::post('/blogs/update/{id}', [AdminController::class, "updateblodcategories"]);
        Route::get('/blogs/addblog', [AdminController::class, "addblog"]);
        Route::post('/blogs/blog',[AdminController::class,"storeblog"]);
        Route::get('/blogs/allblogs', [AdminController::class, "allblogs"]);
        Route::get('/blogs/deleteblog/{id}', [AdminController::class, "deleteblog"]);
        Route::get('/blogs/editblog/{id}', [AdminController::class, "editblog"]);
        Route::post('/blogs/updateblog/{id}', [AdminController::class, "updateblog"]);
        Route::get('/profile',[AdminController::class,"changepassword"]);
        Route::post('/profile',[AdminController::class,"updatepassword"]);
        Route::post('/information',[AdminController::class,"profileupdate"]);
        Route::get('/attribute/allattribute',[AdminController::class,"allattribute"]);
        Route::get('/attribute/addattribute',[AdminController::class,"addattribute"]);
        Route::post('/attribute/addattribute',[AdminController::class,"storeAttribute"]);
        Route::get('/attribute/delete/{id}',[AdminController::class,"deleteAttribute"]);
        Route::get('/attribute/edit/{id}',[AdminController::class,"editAttribute"]);
        Route::post('/attribute/updateattribute/{id}',[AdminController::class,"updateAttribute"]);
        Route::get('/attribute/addchildattribute/{id}',[AdminController::class,"addchildattribute"]);
        Route::post('/attribute/addchildattribute',[AdminController::class,"storeChildAttribute"]);
        Route::get('/attribute/updatechildattribute/{id}',[AdminController::class,"updatechildattribute"]);
        Route::get('/attribute/updatechildattributestore/{value}/{id}',[AdminController::class,"updatechildattributestore"]);
        Route::get('/attribute/deletechildattribute/{id}',[AdminController::class,"deletechildattribute"]); 
        Route::get('/location/addcountry',[AdminController::class,"addcountry"]); 
        Route::post('/location/addcountry',[AdminController::class,"storeCountry"]); 
        Route::get('/location/country/delete/{id}',[AdminController::class,"deletecountry"]); 
        // Route::get('/location/country/edit/{id}',[AdminController::class,"editcountry"]); 
    });
});





