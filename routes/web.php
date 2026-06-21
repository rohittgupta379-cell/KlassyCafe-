<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ChefController;
use App\Http\Controllers\CartController;




// Route::get('/',[HomeController::class,'index'])->name('home');

// Route::middleware([
//     'auth:sanctum',
//     config('jetstream.auth_session'),
//     'verified'
// ])->group(function () {
//     Route::get('/dashboard', function () {
//         return view('dashboard');
//     })->name('dashboard');
// });

// Route::get('/redirects',[HomeController::class,'redirects']);
// Route::get('/users', [AdminController::class, 'users']);

// Route::get('/delete_user/{id}', [AdminController::class, 'delete_user'])
//     ->name('delete_user');



// Route::get('/food', [AdminController::class, 'food']);

// Route::post('/upload_food',[AdminController::class,'upload_food']);

// Route::get('/view_food', [AdminController::class, 'view_food']);

// Route::get('/delete_food/{id}', [AdminController::class, 'delete_food']);
// Route::get('/update_food/{id}', [AdminController::class, 'update_food']);

// Route::post('/update_food/{id}', [AdminController::class, 'update_food_data']);



// Route::post('/reservation',
// [ReservationController::class,'reservation'])
// ->name('reservation');

// Route::get('/reservations',
// [ReservationController::class,'index'])
// ->name('reservations');




// Route::get('/reservation-accept/{id}', 
// [ReservationController::class,'accept']);


// Route::get('/reservation-reject/{id}', 
// [ReservationController::class,'reject']);


// Route::get('/reservation-delete/{id}', 
// [ReservationController::class,'delete']);



// Route::get('/chefs',
// [ChefController::class,'index']);


// Route::get('/add_chef',
// [ChefController::class,'create']);


// Route::post('/add_chef',
// [ChefController::class,'store']);


// Route::get('/delete_chef/{id}',
// [ChefController::class,'delete']);


// Route::get('/update_chef/{id}', [ChefController::class, 'updateChef']);
// Route::post('/edit_chef/{id}', [ChefController::class, 'editChef']);



// // Add To Cart
// Route::post('/add_cart/{id}', [HomeController::class, 'add_cart']);

// Route::get('/show_cart/{id}', [HomeController::class, 'show_cart']);
// Route::get('/remove_cart/{id}',[HomeController::class,'remove_cart']);


// Route::get('/place-order',[CartController::class,'placeOrder']);

// Route::get('/orders', [AdminController::class, 'orders']);
// Route::get('/order-approve/{id}',[AdminController::class,'approve']);

// Route::get('/order-reject/{id}',[AdminController::class,'reject']);

//  Route::get('/order-delete/{id}',
//     [AdminController::class,'orderDelete']);


// Home Page
Route::get('/',[HomeController::class,'index'])->name('home');


// Jetstream Dashboard
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

});


// Redirect after login
Route::get('/redirects',[HomeController::class,'redirects']);



// User Cart Routes

Route::post('/add_cart/{id}', 
[HomeController::class, 'add_cart']);


Route::get('/show_cart/{id}', 
[HomeController::class, 'show_cart']);


Route::get('/remove_cart/{id}',
[HomeController::class,'remove_cart']);



// Reservation User

Route::post('/reservation',
[ReservationController::class,'reservation'])
->name('reservation');



// Admin Routes
Route::middleware(['auth','admin'])->group(function(){


    // Users
    Route::get('/users',
    [AdminController::class,'users']);


    Route::get('/delete_user/{id}',
    [AdminController::class,'delete_user']);



    // Food

    Route::get('/food',
    [AdminController::class,'food']);


    Route::post('/upload_food',
    [AdminController::class,'upload_food']);


    Route::get('/view_food',
    [AdminController::class,'view_food']);


    Route::get('/delete_food/{id}',
    [AdminController::class,'delete_food']);


    Route::get('/update_food/{id}',
    [AdminController::class,'update_food']);


    Route::post('/update_food/{id}',
    [AdminController::class,'update_food_data']);



    // Reservations Admin

    Route::get('/reservations',
    [ReservationController::class,'index']);


    Route::get('/reservation-accept/{id}',
    [ReservationController::class,'accept']);


    Route::get('/reservation-reject/{id}',
    [ReservationController::class,'reject']);


    Route::get('/reservation-delete/{id}',
    [ReservationController::class,'delete']);



    // Chefs

    Route::get('/chefs',
    [ChefController::class,'index']);


    Route::get('/add_chef',
    [ChefController::class,'create']);


    Route::post('/add_chef',
    [ChefController::class,'store']);


    Route::get('/delete_chef/{id}',
    [ChefController::class,'delete']);


    Route::get('/update_chef/{id}',
    [ChefController::class,'updateChef']);


    Route::post('/edit_chef/{id}',
    [ChefController::class,'editChef']);



    // Orders

    Route::get('/place-order',
    [CartController::class,'placeOrder']);


    Route::get('/orders',
    [AdminController::class,'orders']);


    Route::get('/order-approve/{id}',
    [AdminController::class,'approve']);


    Route::get('/order-reject/{id}',
    [AdminController::class,'reject']);


    Route::get('/order-delete/{id}',
    [AdminController::class,'orderDelete']);

});