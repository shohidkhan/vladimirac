<?php

use App\Http\Controllers\Api\Certification\CertificationController;
use App\Http\Controllers\Api\CMS\AboutController;
use Illuminate\Support\Facades\Route;

Route::get('/get_about',[AboutController::class,'getAbout']);
Route::get('/certification_data',[CertificationController::class,'getCertificationPageData']);
