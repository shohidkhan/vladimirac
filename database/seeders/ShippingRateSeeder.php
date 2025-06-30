<?php

namespace Database\Seeders;

use App\Models\ShippingRate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShippingRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ShippingRate::insert([

            [
                'load_country_id'=>12,
                'unload_country_id'=>1,
                'shipping_area_name'=>"Romania",
                'load_postal_code'=>12,
                'unload_postal_code'=>56,
                'max_weight_ton'=>10,
                'ldm'=>8,
                'price_eur' => 444,
                'estimated_time'=>'48-72H',
                'created_at'=>now(),
            ],
            [
                'load_country_id'=>12,
                'unload_country_id'=>1,
                'shipping_area_name'=>"Romania",
                'load_postal_code'=>12,
                'unload_postal_code'=>56,
                'max_weight_ton'=>15,
                'ldm'=>9,
                'price_eur' => 290,
                'estimated_time'=>'48-72H',
                'created_at'=>now(),
            ],
            [
                'load_country_id'=>12,
                'unload_country_id'=>1,
                'shipping_area_name'=>"Romania",
                'load_postal_code'=>12,
                'unload_postal_code'=>56,
                'max_weight_ton'=>13,
                'ldm'=>8.5,
                'price_eur' => 290,
                'estimated_time'=>'48-72H',
                'created_at'=>now(),
            ],
            [
                'load_country_id'=>12,
                'unload_country_id'=>2,
                'shipping_area_name'=>"Romania",
                'load_postal_code'=>12,
                'unload_postal_code'=>59,
                'max_weight_ton'=>13,
                'ldm'=>8.5,
                'price_eur' => 290,
                'estimated_time'=>'48-72H',
                'created_at'=>now(),
            ],
        ]);
    }
}
