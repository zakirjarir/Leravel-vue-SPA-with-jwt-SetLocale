<?php

use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});


Route::middleware('api')->group(function () {
        // Public API routes
        Route::get('/data', function () {
            return response()->json([
                'message' => 'Hello from Laravel API!',
                'data' => [
                    'version' => app()->version(),
                    'time' => now()->toDateTimeString(),
                ]
            ]);
        });

        Route::post('/contact', function (Request $request) {
            // Validate and process contact form
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'message' => 'required|string',
            ]);

            // Here you would typically save to database or send email
            // For now, just return success

            return response()->json([
                'message' => 'Contact form submitted successfully',
                'data' => $validated
            ]);
        });
    });
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
