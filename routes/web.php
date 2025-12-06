<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LogViewerController;

Route::get('/', [LogViewerController::class, 'index']);
