<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get(uri: '/', action: function ():view {
    return view(view: 'welcome');
});

Route::resource(uri: 'posts', controller: PostController::class);