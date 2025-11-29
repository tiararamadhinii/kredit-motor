<?php

namespace App\Http\Controllers;

use App\Models\VehicleBrand;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CeoController extends Controller
{
    public function index()
    {
        $topMotors = DB::table('credit_applications')
            ->join('vehicles', 'credit_applications.id_vehicle', '=', 'vehicles.id')
            ->select('vehicles.name as vehicle_name', DB::raw('COUNT(*) as total'))
            ->groupBy('vehicles.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('ceo.home', compact('topMotors'));
    }

    public function vehiclebrand()
    {
        $data = [
            'vehiclebrands' => VehicleBrand::all()
        ];

        return view('ceo/vehiclebrand', $data);
    }

    public function vehicle()
    {
        $data = [
            'vehicles' => DB::table('vehicles')
                ->join('vehicle_brands', 'vehicles.id_brand', '=', 'vehicle_brands.id')
                ->select('vehicles.*', 'vehicle_brands.name as brand_name')
                ->get(),
            'vehiclebrands' => VehicleBrand::all()
        ];

        return view('ceo/vehicle', $data);
    }

    public function creditrequest()
    {
        $requests = DB::table('credit_applications')
            ->join('vehicles', 'credit_applications.id_vehicle', '=', 'vehicles.id')
            ->join('vehicle_brands', 'vehicles.id_brand', '=', 'vehicle_brands.id')
            ->leftJoin('users', 'credit_applications.approved_by', '=', 'users.id')
            ->select(
                'credit_applications.*',
                'vehicles.pict as vehicle_pict',
                'vehicles.name as vehicle_name',
                'vehicles.cc',
                'vehicles.price',
                'vehicle_brands.name as brand_name',
                'users.name as approved_by_name'
            )
            ->whereIn('credit_applications.status', ['Pending', 'Rejected'])
            ->get();

        return view('ceo/creditrequest', compact('requests'));
    }

    public function credit()
    {
        $approvedCredits = DB::table('credit_applications')
            ->where('status', 'Approved')
            ->get();

        foreach ($approvedCredits as $credit) {
            if ($credit->start_date) {
                $monthsPassed = Carbon::parse($credit->start_date)->diffInMonths(Carbon::now());

                DB::table('credit_applications')
                    ->where('id', $credit->id)
                    ->update([
                        'month_progress' => $monthsPassed,
                        'updated_at' => now()
                    ]);
            }
        }

        $requests = DB::table('credit_applications')
            ->join('vehicles', 'credit_applications.id_vehicle', '=', 'vehicles.id')
            ->join('vehicle_brands', 'vehicles.id_brand', '=', 'vehicle_brands.id')
            ->join('users', 'credit_applications.approved_by', '=', 'users.id')
            ->select(
                'credit_applications.*',
                'vehicles.pict as vehicle_pict',
                'vehicles.name as vehicle_name',
                'vehicles.cc',
                'vehicles.price',
                'vehicle_brands.name as brand_name',
                'users.name as approved_by_name'
            )
            ->whereIn('credit_applications.status', ['Success', 'Approved', 'Stopped'])
            ->get()
            ->map(function ($item) {
                $sisa = ($item->tenor - $item->month_progress) * $item->installment_per_month;
                $item->remaining_credit = max($sisa, 0);
                return $item;
            });

        return view('ceo/credit', compact('requests'));
    }
}
