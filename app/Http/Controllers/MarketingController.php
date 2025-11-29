<?php

namespace App\Http\Controllers;

use App\Models\CreditApplication;
use App\Models\Vehicle;
use App\Models\VehicleBrand;
use App\Models\Pengiriman;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MarketingController extends Controller
{
    public function index()
    {
        return view('marketing/home');
    }

    public function vehiclebrand()
    {
        $data = [
            'vehiclebrands' => VehicleBrand::all()
        ];

        return view('marketing/vehiclebrand', $data);
    }

    public function vehiclebrandstore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:vehicle_brands,name',
            'logo' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect('/marketing/vehiclebrand')
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Tambah merek kendaraan gagal!');
        }

        $imageName = time() . '_' . $request->file('logo')->getClientOriginalName();
        $request->file('logo')->move(public_path('uploads/vehiclebrands'), $imageName);

        VehicleBrand::create([
            'name' => $request->name,
            'logo' => $imageName,
        ]);

        return redirect('/marketing/vehiclebrand')->with('success', 'Tambah merek kendaraan berhasil!');
    }

    public function vehiclebranddelete($id)
    {
        $vehiclebrand = VehicleBrand::findOrFail($id);

        $imagePath = public_path('uploads/vehiclebrands/' . $vehiclebrand->logo);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $vehiclebrand->delete();

        return redirect()->back()->with('success', 'Merek kendaraan berhasil dihapus.');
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

        return view('marketing/vehicle', $data);
    }

    public function vehiclestore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_brand' => 'required|exists:vehicle_brands,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'cc' => 'required|integer|min:50',
            'price' => 'required|integer|min:0',
            'min_dp' => 'required|integer|min:0|lte:price',
            'pict' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal menambahkan data kendaraan. Periksa kembali input Anda!');
        }

        $imageName = time() . '_' . $request->file('pict')->getClientOriginalName();
        $request->file('pict')->move(public_path('uploads/vehicles'), $imageName);

        Vehicle::create([
            'id_brand' => $request->id_brand,
            'name' => $request->name,
            'description' => $request->description,
            'cc' => $request->cc,
            'price' => $request->price,
            'min_dp' => $request->min_dp,
            'pict' => $imageName,
        ]);

        return redirect()->back()->with('success', 'Data kendaraan berhasil ditambahkan!');
    }

    public function vehicleupdate(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_brand' => 'required|exists:vehicle_brands,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'cc' => 'required|integer|min:50',
            'price' => 'required|integer|min:0',
            'min_dp' => 'required|integer|min:0|lte:price',
            'pict' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048'
        ]);


        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal memperbarui data kendaraan. Periksa kembali input Anda!');
        }

        $vehicle = Vehicle::findOrFail($id);

        if ($request->hasFile('pict')) {
            $oldPath = public_path('uploads/vehicles/' . $vehicle->pict);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }

            $imageName = time() . '_' . $request->file('pict')->getClientOriginalName();
            $request->file('pict')->move(public_path('uploads/vehicles'), $imageName);

            $vehicle->pict = $imageName;
        }

        $vehicle->update([
            'id_brand' => $request->id_brand,
            'name' => $request->name,
            'description' => $request->description,
            'cc' => $request->cc,
            'price' => $request->price,
            'min_dp' => $request->min_dp,
        ]);

        return redirect()->back()->with('success', 'Data kendaraan berhasil diperbarui!');
    }

    public function vehicledelete($id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $imagePath = public_path('uploads/vehicles/' . $vehicle->pict);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $vehicle->delete();

        return redirect()->back()->with('success', 'Data kendaraan berhasil dihapus.');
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

        return view('marketing/creditrequest', compact('requests'));
    }

    public function creditrequestreject(Request $request, $id)
    {
        $application = CreditApplication::find($id);

        if ($application && $application->status === 'Pending') {
            $application->status = 'Rejected';
            $application->approved_by = Auth::user()->id;
            $application->note = $request->note;
            $application->updated_at = now();
            $application->save();

            return redirect()->back()->with('success', 'Pengajuan berhasil ditolak.');
        }

        return redirect()->back()->with('error', 'Pengajuan tidak bisa ditolak.');
    }

    public function creditrequestapprove($id)
    {
        $application = CreditApplication::find($id);

        if ($application && $application->status === 'Pending') {
            $tenor = $application->tenor;

            $startDate = Carbon::today();

            $endDate = $startDate->copy()->addMonths($tenor);

            $application->status = 'Approved';
            $application->approved_by = Auth::user()->id;
            $application->start_date = $startDate;
            $application->end_date = $endDate;
            $application->updated_at = now();
            $application->save();

            return redirect()->back()->with('success', 'Pengajuan berhasil disetujui.');
        }

        return redirect()->back()->with('error', 'Pengajuan tidak bisa disetujui.');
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

        return view('marketing/credit', compact('requests'));
    }

    public function creditstop(Request $request, $id)
    {
        $application = CreditApplication::find($id);

        if ($application && $application->status === 'Approved') {
            $application->status = 'Stopped';
            $application->approved_by = Auth::user()->id;
            $application->note = $request->note;
            $application->updated_at = now();
            $application->save();

            return redirect()->back()->with('success', 'Pengajuan berhasil dihentikan.');
        }

        return redirect()->back()->with('error', 'Pengajuan tidak bisa dihentikan.');
    }

    public function creditnote(Request $request, $id)
    {
        $application = CreditApplication::find($id);

        if ($application && $application->status === 'Approved') {
            $application->note = $request->note;
            $application->updated_at = now();
            $application->save();

            return redirect()->back()->with('success', 'Berhasil menambahkan catatan.');
        }

        return redirect()->back()->with('error', 'Gagal memberikan catatan.');
    }

    public function creditsuccess(Request $request, $id)
    {
        $application = CreditApplication::find($id);

        if ($application && $application->status === 'Approved') {
            $application->status = 'Success';
            $application->approved_by = Auth::user()->id;
            $application->updated_at = now();
            $application->save();

            return redirect()->back()->with('success', 'Pengajuan berhasil diselesaikan.');
        }

        return redirect()->back()->with('error', 'Pengajuan tidak bisa diselesaikan.');
    }

    public function pengiriman()
    {
        $pengirimen = Pengiriman::with('creditApplication')->get();
        return view('marketing.pengiriman', compact('pengirimen'));
    }
}
