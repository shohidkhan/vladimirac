<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\ShippingRate;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ShippingRateController extends Controller
{
/**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         if ($request->ajax()) {
            $data = ShippingRate::with('loadCountry','unloadCountry')->latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()


                ->addColumn('load_country_id',function($data){
                    $country=$data->loadCountry->name;
                    return $country;
                })
                ->addColumn('unload_country_id',function($data){
                    $country=$data->unloadCountry->name;
                    return $country;
                })
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                    if ($data->status == "active") {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.shipping_rate.edit', ['shipping_rate' => $data->id]) . '" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['action','status','load_country_id','unload_country_id'])
                ->make(true);
        }
        return view('backend.layouts.shipping_rate.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries=Country::latest()->get();
        return view('backend.layouts.shipping_rate.create',compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'load_country_id'=>'required|exists:countries,id',
            'unload_country_id'=>'required|exists:countries,id',
            'shipping_area_name'=>'required|string',
            'load_postal_code'=>'required|numeric',
            'unload_postal_code'=>'required|numeric',
            'max_weight_ton'=>'required|numeric',
            'ldm'=>'required|numeric',
            'estimated_time'=>'required|string',
            'price_eur'=>'required|string'
        ]);
        ShippingRate::create([
            'load_country_id'=>$request->load_country_id,
            'unload_country_id'=>$request->unload_country_id,
            'shipping_area_name'=>$request->shipping_area_name,
            'load_postal_code'=>$request->load_postal_code,
            'unload_postal_code'=>$request->unload_postal_code,
            'max_weight_ton'=>$request->max_weight_ton,
            'ldm'=>$request->ldm,
            'estimated_time'=>$request->estimated_time,
            'price_eur'=>$request->price_eur,
        ]);
        return to_route('admin.shipping_rate.index')->with('t-success', 'Shipping Rate created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = ShippingRate::findOrFail($id);

        $countries=Country::latest()->get();
        return view('backend.layouts.shipping_rate.edit', compact('data','countries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate([
            'load_country_id'=>'required|exists:countries,id',
            'unload_country_id'=>'required|exists:countries,id',
            'shipping_area_name'=>'required|string',
            'load_postal_code'=>'required|numeric',
            'unload_postal_code'=>'required|numeric',
            'max_weight_ton'=>'required|numeric',
            'ldm'=>'required|numeric',
            'estimated_time'=>'required|string',
            'price_eur'=>'required|string'
        ]);


        $ShippingRate=ShippingRate::findOrFail($id);

        $ShippingRate->load_country_id = $request->load_country_id;
        $ShippingRate->unload_country_id = $request->unload_country_id;
        $ShippingRate->shipping_area_name=$request->shipping_area_name;
        $ShippingRate->load_postal_code=$request->load_postal_code;
        $ShippingRate->unload_postal_code=$request->unload_postal_code;
        $ShippingRate->max_weight_ton=$request->max_weight_ton;
        $ShippingRate->ldm=$request->ldm;
        $ShippingRate->estimated_time=$request->estimated_time;
        $ShippingRate->price_eur=$request->price_eur;
        $ShippingRate->save();

        return to_route('admin.shipping_rate.index')->with('t-success', 'shipping rate updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ShippingRate= ShippingRate::findOrFail($id);

        $ShippingRate->delete();
        return response()->json([
            'success' => true,
            'message' => 'Shipping rate successfully.',
        ]);
    }

    public function  status($id){

        $data = ShippingRate::findOrFail($id);

         if ($data->status == 'inactive') {

            // return $data;
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        }
    }
}
