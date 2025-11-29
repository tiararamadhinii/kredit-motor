<?php

namespace App\Http\Controllers;

use App\Models\CreditApplication;
use App\Models\Pengiriman;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function index()
    {
        {
            // Ambil data kendaraan untuk ditampilkan di halaman home
            $vehicles = DB::table('vehicles')
                ->join('vehicle_brands', 'vehicles.id_brand', '=', 'vehicle_brands.id')
                ->select('vehicles.*', 'vehicle_brands.name as brand_name')
                ->get();
        
            // Kirim data ke view
            return view('customer.home', [
                'vehicles' => $vehicles
            ]);
        }
    }

    public function vehicle()
    {
        $vehicles = Vehicle::all();  // Mengambil semua data, hasilnya collection

        return view('customer.vehicle', compact('vehicles'));
    }        

    public function creditrequest()
    {
        $userEmail = Auth::user()->email;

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
            ->where('credit_applications.email', $userEmail)
            ->whereIn('credit_applications.status', ['Pending', 'Rejected', 'Canceled'])
            ->get();

        return view('customer/creditrequest', compact('requests'));
    }

    public function creditrequestform($vehicle_id)
    {
        $vehicle = DB::table('vehicles')
            ->join('vehicle_brands', 'vehicles.id_brand', '=', 'vehicle_brands.id')
            ->select('vehicles.*', 'vehicle_brands.name as brand_name')
            ->where('vehicles.id', $vehicle_id)
            ->first();

        if (!$vehicle) {
            return redirect()->back()->with('error', 'Data kendaraan tidak ditemukan.');
        }

        return view('customer.creditrequestform', compact('vehicle'));
    }

    public function creditrequeststore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_vehicle' => 'required|exists:vehicles,id',
            'nik' => 'required|digits:16',
            'name' => 'required|string|max:255',
            'birthdate' => 'required|date',
            'address' => 'required|string|max:1000',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'job' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'salary' => 'required|integer|min:0',
            'dp' => 'required|integer|min:0',
            'tenor' => 'required|integer|min:1',
            'installment_per_month' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Pengajuan kredit gagal. Periksa kembali input Anda.');
        }

        $installment = (int) preg_replace('/\D/', '', $request->installment_per_month);

        CreditApplication::create([
            'id_user' => Auth::user()->id,
            'id_vehicle' => $request->id_vehicle,
            'nik' => $request->nik,
            'name' => $request->name,
            'birthdate' => $request->birthdate,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
            'job' => $request->job,
            'company_name' => $request->company_name,
            'salary' => $request->salary,
            'dp' => $request->dp,
            'installment_per_month' => $installment,
            'tenor' => $request->tenor,
            'month_progress' => 0,
            'status' => 'Pending',
        ]);

        return redirect('customer/creditrequest')
            ->with('success', 'Pengajuan kredit berhasil dikirim!');
    }

    public function creditrequestcancel(Request $request, $id)
    {
        $application = CreditApplication::find($id);

        if ($application && $application->status === 'Pending') {
            $application->status = 'Canceled';
            $application->note = $request->note;
            $application->updated_at = now();
            $application->save();

            return redirect()->back()->with('success', 'Pengajuan berhasil dibatalkan.');
        }

        return redirect()->back()->with('error', 'Pengajuan tidak bisa dibatalkan.');
    }

    public function credit()
    {
        $userEmail = Auth::user()->email;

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
            ->where('credit_applications.email', $userEmail)
            ->whereIn('credit_applications.status', ['Success', 'Approved', 'Stopped'])
            ->get()
            ->map(function ($item) {
                $sisa = ($item->tenor - $item->month_progress) * $item->installment_per_month;
                $item->remaining_credit = max($sisa, 0);
                return $item;
            });

        return view('customer/credit', compact('requests'));
    }

    public function pengirimancustomer()
    {
        $userId = Auth::id(); // Ambil ID user yang sedang login
    
        $pengirimen = Pengiriman::whereHas('creditApplication', function ($query) use ($userId) {
            $query->where('id_user', $userId); // <-- ubah dari user_id ke customers_id
        })->with('creditApplication')->get();
    
        return view('customer.pengiriman', compact('pengirimen'));
    }
}
