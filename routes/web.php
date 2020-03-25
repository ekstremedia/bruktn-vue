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
Route::get('/scan/barcodes', function () {
    return view('home');
});
Route::get('/user/dashboard', function () {
    return view('home');
});
Route::get('/randomcd', function () {
    return view('home');
});
Route::get('/auth/panel', function () {
    return view('home');
});

Route::get('/home', 'HomeController@index')->name('home');

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/makeAdmin', 'BruktnController@makeAdmin')->name('makeAdmin');

Route::get('test', 'AlbumController@test')->name("test");
Route::get('test2', 'AlbumController@test2')->name("test2");
Route::get('testDel', 'AlbumController@testDel')->name("testDel");
Route::get('saveAlbum', 'AlbumController@saveAlbum')->name("saveAlbum");
Route::get('album', 'AlbumController@album')->name("test2");
Route::get('randomCD', 'AlbumController@randomCD')->name("randomCD");
Route::get('getCDs', 'AlbumController@getCDs')->name("getCDs");
Route::get('getCD/{id}', 'AlbumController@getCDid')->name("getCD");