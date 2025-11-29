<?php

namespace App\Http\Controllers;

use App\Models\VehicleBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $vehicleBrands = VehicleBrand::all();

        $vehicles = DB::table('vehicles')
            ->join('vehicle_brands', 'vehicles.id_brand', '=', 'vehicle_brands.id')
            ->select(
                'vehicles.name as vehicle_name',
                'vehicles.cc',
                'vehicles.pict',
                'vehicle_brands.name as brand_name'
            )
            ->get();

        return view('welcome', compact('vehicleBrands', 'vehicles'));
    }
}
