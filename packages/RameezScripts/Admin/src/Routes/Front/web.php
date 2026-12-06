<?php

use Illuminate\Support\Facades\Route;
use RameezScripts\Admin\Http\Controllers\Controller;

/**
 * Home routes.
 */
Route::get('/', [Controller::class, 'redirectToLogin'])->name('rameezscripts.home');
