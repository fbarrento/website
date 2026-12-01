<?php

declare(strict_types=1);

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Workspace 3: the projects listing. Registered before prezet.php's catch-all {slug} route.
Route::view('/projects', 'projects')->name('projects');

// Barrento OS component preview. Registered before prezet.php's catch-all {slug} route.
if (app()->isLocal()) {
    Route::view('/_design', 'design.preview')->name('design.preview');
}

require __DIR__.'/prezet.php';
