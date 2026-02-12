<?php

use App\Http\Controllers\CommentController;

Route::get('/comments', [CommentController::class, 'index']);
Route::post('/comments', [CommentController::class, 'store']);

use Illuminate\Http\Request;

Route::get('/vulnerable/search', function (Request $request) {
    $query = $request->input('q');
    return view('vulnerable.search', compact('query'));
});