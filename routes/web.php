<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\GalleryImageController;
use App\Http\Controllers\activitiesController;
use App\Http\Controllers\CommunitiesController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ExpertPersonController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/bio', function () {
    return view('bio');
});

Route::get('/ebd', function () {
    return view('ebd');
});

Route::resource('/tag', TagController::class);
Route::resource('/Communities', CommunitiesController::class);
Route::resource('/staff', StaffController::class);
Route::resource('Gallery', GalleryController::class);
Route::resource('expert_person', ExpertPersonController::class);
Route::get('/gallery_image', [GalleryImageController::class,'index']);
Route::get('/activities', [activitiesController::class,'index']);


