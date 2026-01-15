<?php

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListingController;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/hello', function () {

    return response('<h1>Hello World</h1>', 200)
        ->header('Content-Type', 'text/html')
        ->header('foo', 'bar');
});

Route::get('/posts/{id}', function ($id) {
    return response('Post ' . $id);
})->where('id', '[0-9]+');

Route::get('/search', function (Request $request) {
    return request('name') . ' ' . request('city');
});

// All listings
Route::get('/', [ListingController::class, 'index']);

// Show create form
Route::get('/listings/create', [ListingController::class, 'create']);


// Store listing data
Route::post('/listings', [ListingController::class, 'store']);

// Show edit form
Route::get('/listings/{listing}/edit', [ListingController::class,'edit']);

// Single Listing
Route::get('/listings/{listing}', [ListingController::class, 'show']);




    // if (!$listing) {
    //     abort(404);
    // }

    // return view('listing', [
    //     'listing' => $listing
    // ]);


    // return view('listing', [
    //     'listing' => $listing
    // ]);
