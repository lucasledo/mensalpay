<?php

use Illuminate\Support\Facades\Route;

Route::view('/{any}', 'vue-app')
    ->where('any', '.*');