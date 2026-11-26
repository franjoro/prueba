<?php

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// The status page must remain available when database-backed sessions cannot connect.
Route::get('/', function () {
    try {
        DB::select('SELECT 1');
        $databaseConnected = true;
    } catch (PDOException $exception) {
        report($exception);
        $databaseConnected = false;
    }

    return view('agenda', compact('databaseConnected'));
})->withoutMiddleware([
    StartSession::class,
    ShareErrorsFromSession::class,
    PreventRequestForgery::class,
])->name('agenda');

Route::view('/crear', 'crear')->name('crear');
