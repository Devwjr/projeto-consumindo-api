<?php

use App\Http\Controllers\ChuckController;
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return view("welcome");
});
Route::get("/chuck", [ChuckController::class, "index"]);
