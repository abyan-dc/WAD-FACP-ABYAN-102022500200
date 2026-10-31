<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DriverController;

Route::get('/', function () {
    return redirect('/drivers');
});

Route::resource('drivers', DriverController::class);