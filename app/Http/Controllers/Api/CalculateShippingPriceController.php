<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShippingRate;
use App\Models\ShippingResult;
use App\Services\ShippingCalculatorService;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator ;


class CalculateShippingPriceController extends Controller
{
    use ApiResponse;
    function calculateShippingPrice(Request $request,ShippingCalculatorService $calculator){
        $validator=Validator::make($request->all(),[
            'load_country_id'=>'required',
            'load_postal_code'=>'required|numeric',
            'unload_country_id'=>'required',
            'unload_postal_code'=>'required|numeric',
            'transport_type'=>'required|string',
            'gross_weight' => 'required|numeric',
            'volume'=>'required|numeric',
            'is_adr'=>'nullable|boolean',
            'height'=>'nullable|numeric',
            'ldm'=>'required|numeric',
            'shipping_date'=>'required|date'
        ]);
        // return $payload;
        if($validator->fails()){
            return $this->error($validator->errors(),$validator->errors()->first(),422);
        }


      try{
              $loadCountry=ShippingRate::where('load_country_id',$request->load_country_id)->first();
        if(!$loadCountry){
            return $this->error([],'Not found the load country in this system.',422);
        }

        $unloadCountry=ShippingRate::where('unload_country_id',$request->unload_country_id)->first();
        if(!$unloadCountry){
            return $this->error([],'Not found the unload country in this system.',422);
        }

        $unload_postal_code=ShippingRate::where('unload_postal_code',$request->unload_postal_code)->first();
        if(!$unload_postal_code){
            return $this->error([],'Not found the unload postal code in this system.',422);
        }

        $load_postal_code=ShippingRate::where('load_postal_code',$request->load_postal_code)->first();
        if(!$load_postal_code){
            return $this->error([],'Not found the load postal code in this system.',422);
        }


        // $ShippingResult=ShippingResult::where('shipping_date',$request->shipping_date)
        //                 ->where('unload_postal_code',$request->unload_postal_code)
        //                 ->where('load_postal_code',$request->load_postal_code)
        //                 ->exists();

        // return $ShippingResult;

        // if($ShippingResult){
        //     return $this->error([],"Already has a shipping on $request->shipping_date  from this load postal code $request->load_postal_code to $request->unload_postal_code unload postal code.",422);
        // }

        $payload=[
            'load_country_id'=>$request->load_country_id,
            'load_postal_code'=>$request->load_postal_code,
            'unload_country_id'=>$request->unload_country_id,
            'unload_postal_code'=>$request->unload_postal_code,
            'transport_type'=>$request->transport_type,
            'gross_weight'=>$request->gross_weight,
            'is_ard'=>$request->is_ard,
            'height'=>$request->height,
            'ldm'=>$request->ldm,
            'volume' =>$request->volume,
            'shipping_date'=>$request->shipping_date
        ];

        $result = $calculator->calculate($payload);

        return $this->success($result,'Shipping calculated.',200);
      }catch(Exception $e){
        return $this->error([],$e->getMessage(),422);
      }



    }
}
