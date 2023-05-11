<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\frontend\addDetailController;
use App\Http\Controllers\frontend\categoryController;
use App\Http\Controllers\frontend\categoryDetailController;
use App\Http\Controllers\frontend\indexController;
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
Route::get('/',[indexController::class,'index']);
Route::get('/category',[categoryController::class,'index']);
Route::get('/category-detail',[categoryDetailController::class,'index']);
Route::get('/ad-detail',[addDetailController::class,'index']);


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'w'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



// Admin Routes
Route::group(['prefix' => 'admin'], function()
{
    Route::get('login', [LoginController::class, 'login'])->name('admin.login');;
    Route::POST('loginprocess', [LoginController::class, 'loginprocess']);
    Route::middleware('admin')->group(function () {
        Route::get('logout', [LoginController::class, 'logout']);
        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admindashboard');
        Route::get('addcategory',[AdminController::class,'showCategory']);
        Route::post('addcategory',[AdminController::class,'createCategory']);
        Route::get('allcategory',[AdminController::class,'allCategory']);
        Route::get('/delete/{id}',[AdminController::class,"delete"]);
        Route::get('/edit/{id}',[AdminController::class,"edit"]);
        Route::post('/update/{id}',[AdminController::class,"update"]);
    });
    
});




require __DIR__.'/auth.php';