<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Models\User;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pay', [PaymentController::class, 'pay']);

Route::get('users', function(){
    return response()->json([
        'success' => true,
        'data' => User::all()
    ]);
});

Route::get('/all/users', [UserController::class, 'getUsers']);
