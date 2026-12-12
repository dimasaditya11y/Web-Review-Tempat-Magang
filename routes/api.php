<?php

use App\Http\Controllers\Api\CompanyReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/companies/{id}/reviews', [CompanyReviewController::class, 'index'])
    ->whereNumber('id');