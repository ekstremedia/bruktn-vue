<?php

Route::group(['prefix' => 'auth' , 'namespace' => 'Auth'], function () {
    Route::post('signin','SignInController');
    Route::post('signout','SignOutController');
    Route::get('me','MeController');
}); 

Route::get('fetchScans', 'BarcodeController@fetchScans');
Route::get('fetchAllScans', 'BarcodeController@fetchAllScans');
Route::post('sendBarcode', 'BarcodeController@sendBarcode');
Route::get('getUsers', 'BruktnController@getUsers');
