<?php

use App\Http\Controllers\MenteriController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('menteri.index');
});

Route::resource('menteri', MenteriController::class)->except('show');