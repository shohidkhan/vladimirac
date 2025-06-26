<?php

use App\Http\Controllers\Api\Blog\BlogController;
use App\Http\Controllers\Api\Certification\CertificationController;
use App\Http\Controllers\Api\CMS\AboutController;
use Illuminate\Support\Facades\Route;

Route::get('/get_about',[AboutController::class,'getAbout']);
Route::get('/certification_data',[CertificationController::class,'getCertificationPageData']);
Route::get('/certificate/view/{id}',[CertificationController::class,'certificateView']);
Route::get('/award/view/{id}',[CertificationController::class,'awardView']);

Route::get('/get_blogs',[BlogController::class,'getAllBlogs']);
Route::get('/blog/details/{id}',[BlogController::class,'blogDetails']);
