<?php

namespace App\Http\Controllers\Api\job;

use App\Http\Controllers\Controller;
use App\Models\JobPlacement;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class JobController extends Controller
{
    use ApiResponse;

    public function getAllJobs(){
        $jobs=JobPlacement::select('id','title','department','deadline','location','career_level','employment_status','description')->latest()->get();

        if($jobs->isEmpty()){
            return $this->error([],'No Jobs found',422);
        }

        return $this->success($jobs,'All jobs',200);
    }
    public function jobDetails($id){
        $job=JobPlacement::select('id','title','department','deadline','location','career_level','employment_status','description')->findOrFail($id);

        if(!$job){
            return $this->error([],'Job details not found',422);
        }

        return $this->success($job,'Job Details',200);
    }
}
