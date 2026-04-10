<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::middleware(['auth','can:viewAny,App\Models\Task'])->group(function () {
    Route::resource('tasks', TaskController::class);
});


