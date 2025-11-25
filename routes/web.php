<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Postscontroller;
use Illuminate\Support\Facades\Route;

Route::get('/',function(){
    return view('welcome');
});

Route::get('/posts',[Postscontroller::class,"index"])->name("posts.index");
Route::get('/add',[Postscontroller::class,"create"])->name("posts.create");
Route::post('/posts',[Postscontroller::class,"store"])->name("posts.store");
Route::get('/post/{posts}',[Postscontroller::class,"show"])->name("posts.show");
Route::get('/edit/{posts}',[Postscontroller::class,"edit"])->name("posts.edit");
Route::put('/edit/{posts}',[Postscontroller::class,"update"])->name("posts.update");
Route::delete('/delete/{posts}',[Postscontroller::class,"destroy"])->name("posts.destroy");
//Route::resource('posts',postscontroller::class); 