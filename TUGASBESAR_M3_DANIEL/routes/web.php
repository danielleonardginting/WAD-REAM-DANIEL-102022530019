<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArmadaController;

Route::get('/', function () {
    return redirect()->route('armada.index');
});

Route::resource('armada', ArmadaController::class);