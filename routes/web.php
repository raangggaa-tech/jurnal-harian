<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JournalController;

Route::get('/', function () {
    return redirect()->route('journals.index');
});

Route::resource('journals', JournalController::class)->only(['index','create','store','show']);
