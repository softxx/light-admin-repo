<?php

use think\facade\Route;

Route::group('appstore', function () {
    Route::post('app/list', 'appstore.app/index');
    Route::put('app/changeStatus/:id', 'appstore.app/changeStatus');
    Route::resource('app', 'appstore.app')->except(['index', 'read', 'edit']);

    Route::post('card/list', 'appstore.card/index');
    Route::post('card/generate', 'appstore.card/generate');
    Route::put('card/:id', 'appstore.card/update');
    Route::delete('card/:id', 'appstore.card/delete');

    Route::post('blacklist/list', 'appstore.blacklist/index');
    Route::resource('blacklist', 'appstore.blacklist')->except(['index', 'read', 'edit']);

    Route::post('monitor/list', 'appstore.monitor/index');
    Route::post('monitor/:id/blacklist', 'appstore.monitor/toBlacklist');
    Route::delete('monitor/:id', 'appstore.monitor/delete');

    Route::post('setting/query', 'appstore.setting/index');
    Route::post('setting', 'appstore.setting/update');
})->middleware('auth');
