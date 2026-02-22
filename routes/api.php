<?php

use App\Http\Controllers\SocialMediaApiController;
use Illuminate\Support\Facades\Route;

Route::get('/redes-sociales', [SocialMediaApiController::class, 'index'])
    ->name('api.social-media');
