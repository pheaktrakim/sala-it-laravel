<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// category list
Route::get('/categories', function () {
    return response()->json([
        'message' => 'success',
        'data' => DB::table('categories')->get()
    ]);
});

// POcreate category
Route::post('/category', function (Request $request) {

    $id = DB::table('categories')->insertGetId([
        'name' => $request->name,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json([
        'message' => 'success',
        'data' => DB::table('categories')->find($id)
    ], 201);
});

// product list
Route::get('/products', function () {
    return response()->json([
        'message' => 'success',
        'data' => DB::table('products')->get()
    ]);
});

// product
Route::post('/product', function (Request $request) {

    $id = DB::table('products')->insertGetId([
        'category_id' => $request->category_id,
        'name' => $request->name,
        'price' => $request->price,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json([
        'message' => 'success',
        'data' => DB::table('products')->find($id)
    ], 201);
});

//comment list
Route::get('/comments', function () {
    return response()->json([
        'message' => 'success',
        'data' => DB::table('comments')->get()
    ]);
});
Route::post('/comment', [\App\Http\Controllers\CommentController::class, 'store']);
