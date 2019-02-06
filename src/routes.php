<?php

Route::group(['prefix' => 'global-helpers','middleware' => 'global-helpers.token'],function () {
    Route::group(['prefix' => 'logs'],function() {
        Route::get('/','LogController@show');
        Route::post('/','LogController@filters');
        Route::post('/clear','LogController@clear');
    });
});