<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\PageController;


Route::get('/about', function () {    return '244107020220 - Ilham Dharma Atmaja'; }); 

Route::get('/', function () {    return 'Selamat Datang'; }); 

Route::get('/hello', [WelcomeController::class, 'hello']); 

Route::get('/world', function () {    return 'World'; }); 

Route::get('/user/{name}', function ($name) {
    return 'Nama Saya ' . $name;
    });
    
Route::get(uri: '/posts/{post}/comments/{comment}', action: function 
($postId, $commentId): string {
    return 'Pos ke-'.$postId." Komentar ke-: ".$commentId; });

Route::get(uri: '/articles/{id}', action: function 
($articlesId): string {
return "Halaman Artikel dengan ID ".$articlesId; });


Route::get('/user/{name?}', function ($name = 'Jhon') {
    return 'Nama saya ' . $name;
});

Route::get('/hello', [WelcomeController::class,'hello']); 

Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [AboutController::class, 'about']);
Route::get('/articles/{id}', [ArticleController::class, 'articles']);

use App\Http\Controllers\PhotoController; 
 
Route::resource('photos', PhotoController::class); 

Route::resource('photos', PhotoController::class)->only([ 
    'index', 'show' 
]); 
 
Route::resource('photos', PhotoController::class)->except([ 
    'create', 'store', 'update', 'destroy' ]); 

 Route::get('/greeting', [WelcomeController::class, 
'greeting']); 


Route::get('/', function () {
    return view('welcome');
});

