<?php

use Illuminate\Support\Facades\Route;

Route::get('/users', function () {
    return response()->json([
        ['id' => 1, 'name' => 'Nurul'],
        ['id' => 2, 'name' => 'Budi'],
    ]);
});