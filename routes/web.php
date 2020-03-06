<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('home');
});
Route::get('/cd', function () {
    return view('home');
});
Route::get('/user/dashboard', function () {
    return view('home');
});

Route::get('/home', 'HomeController@index')->name('home');

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/makeAdmin', 'BruktnController@makeAdmin')->name('makeAdmin');

Route::get('test', 'BruktnController@test')->name("test");
Route::get('album', 'BruktnController@album')->name("test2");