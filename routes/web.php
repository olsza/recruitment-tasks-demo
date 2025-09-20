<?php

use Illuminate\Support\Facades\Route;

Route::get('/set-lang/{lang}', function (string $lang) {
    config()->set('app.locale', $lang);
    app()->setLocale($lang);
    App::setLocale($lang);
    session()->put('locale', $lang);

    return redirect()->back();
})->name('set-lang');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/task/{task}', 'App\Http\Controllers\SwitchDemoTaskController@index')->name('task');
