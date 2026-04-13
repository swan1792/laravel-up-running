<?php

use Illuminate\Support\Facades\Route;
use App\Models\Blog;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('blogs', ['blogs' => 
    Blog::getAll()]);
});

Route::get('/blog/{slug}', function($slug){
    return view('blog', ['blog' => Blog::findBlog($slug)]);
});