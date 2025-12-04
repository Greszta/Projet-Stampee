<?php

use App\Routes\Route;
use App\Controllers\HomeController;

Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@index');

Route::get('/user/create', 'UserController@create');
Route::post('/user/create', 'UserController@store');

Route::get('/login', 'AuthController@create');
Route::post('/login', 'AuthController@store');
Route::get('/logout', 'AuthController@delete');

Route::dispatch();