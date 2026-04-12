<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('cv');
});

Route::post('/cv-action', function (Request $request) {
    return response()->json([
        'message' => 'Halo ' . $request->name . '! CV Najwa Humairah telah diverifikasi secara simulasi.'
    ]);
});