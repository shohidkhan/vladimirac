<?php

namespace App\Services;

use App\Models\ShippingRate;
use App\Models\ShippingResult;
use App\Traits\ApiResponse;

class ShippingCalculatorService{
    use ApiResponse;
    public function calculate(array $data){
        $grossWeightTon = $data['gross_weight'] / 1000;
        $ldmWeightTon = ($data['ldm'] * 1750) / 1000;
        $volumeWeightTon = ($data['volume'] * 333) / 1000;
        $maxWeightTon = max($grossWeightTon, $volumeWeightTon, $ldmWeightTon);
        // return [
        //     'maxWeightTon'=>$maxWeightTon,
        //     'ldmWeightTon'=>$ldmWeightTon,
        //     'grossWeightTon'=>$grossWeightTon,
        //     'volumeWeightTon'=>$volumeWeightTon
        // ];


        // $rate = ShippingRate::where('max_weight_ton', '>=', $maxWeightTon)
        //     ->where('ldm', '>=', $ldmWeightTon)
        //     ->get();
    //     $rate = ShippingRate::where('load_country_id', $data['load_country_id'])
    //                             ->where('unload_country_id', $data['unload_country_id'])
    //                             ->where('unload_postal_code', $data['unload_postal_code'])->get();

    // return $rate;
        $rate = ShippingRate::where('load_country_id', $data['load_country_id'])
                                ->where('unload_country_id', $data['unload_country_id'])
                                ->where('load_postal_code', $data['load_postal_code'])
                                ->where('unload_postal_code', $data['unload_postal_code'])
                                ->where('max_weight_ton', '>=', $maxWeightTon)
                                ->where('ldm', '>=', $ldmWeightTon)
                                ->orderBy('max_weight_ton')
                                ->orderBy('ldm')
                                ->first();
        // return [
        //     'maxWeightTon'=>$maxWeightTon,
        //     'ldmWeightTon'=>$ldmWeightTon,
        //     'rate'=>$rate,
        // ];
        // return $rate;
        // return $data['load_postal_code'];
            //
            //
            // ->where('unload_postal_code', $data['unload_postal_code'])
            // ->where('max_weight_ton', '>=', $maxWeightTon)
            // ->where('ldm', '>=', $ldmWeightTon)
            // ->get();

            // return $data;
        if (!$rate) {
            return $this->error([], 'rate not found', 422);
        }

        $basePrice = $rate->price_eur;

        // return $basePrice;

        if ($data['is_ard'] == 1) {
            // return "Adr ani";
            $basePrice *= 1.20; // Add 20% ADR
        }

        $withTax = $basePrice * 1.21; // Add 21% Tax

        // return $data['transport_type'];
        // return $data['is_ard'];
        ShippingResult::create([
            'shipping_date'=>$data['shipping_date'],
            'unload_postal_code' =>$data['unload_postal_code'],
            'load_postal_code' =>$data['load_postal_code'],
            'transport_type'=>$data['transport_type'],
            'is_ard' => $data['is_ard'] ? 1:0,
            'estimated_time'=>$rate->estimated_time,
            'total_price'=>$withTax,
        ]);
        $withTax = round($withTax, 2);

        return [
            'estimated_price'=>$withTax,
            'estimated_time'=>$rate->estimated_time,

            'maxWeightTon'=>$maxWeightTon,
            'ldmWeightTon'=>$ldmWeightTon,
            'rate'=>$rate,
        ];
    }

}
