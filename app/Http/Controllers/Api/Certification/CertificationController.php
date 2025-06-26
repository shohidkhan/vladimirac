<?php

namespace App\Http\Controllers\Api\Certification;

use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Models\Certificate;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CertificationController extends Controller
{
    use ApiResponse;

    public function getCertificationPageData(){
        $certificates=Certificate::select('title','issued_by','image','is_verified')->latest()->get();
        $awards=Award::select('name','award_subject','image','year')->latest()->get();

        return $this->success($awards,'certificate page data',200);
    }
}
