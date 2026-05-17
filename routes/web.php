<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return redirect('/reports');
    })->name('dashboard');

    Route::resource('reports', ReportController::class);

    Route::post('/reports/{report}/comments', [CommentController::class, 'store']);

});

require __DIR__.'/auth.php';