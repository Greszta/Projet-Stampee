<?php

use App\Routes\Route;
use App\Controllers\HomeController;
use App\Controllers\TimbreController;

Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@index');

Route::get('/timbres', 'TimbreController@index');
Route::get('/timbre/show', 'TimbreController@show');
Route::get('/timbre/create', 'TimbreController@create');
Route::post('/timbre/create', 'TimbreController@store');
Route::get('/timbre/edit', 'TimbreController@edit');
Route::post('/timbre/edit', 'TimbreController@update');
Route::post('/timbre/delete', 'TimbreController@delete');

Route::get('/timbre/createImage', 'TimbreController@createImage'); 
Route::post('/timbre/createImage', 'TimbreController@storeImage');

Route::get('/encheres', 'EnchereController@index');
Route::get('/enchere/show', 'EnchereController@show');

Route::post('/mise/store', 'MiseController@store');

Route::get('/user/create', 'UserController@create');
Route::post('/user/create', 'UserController@store');

Route::get('/login', 'AuthController@create');
Route::post('/login', 'AuthController@store');
Route::get('/logout', 'AuthController@delete');

Route::dispatch();