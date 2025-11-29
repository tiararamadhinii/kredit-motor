<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengiriman;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class PengirimanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'no_invoice' => 'required|string|max:255',
            'tgl_kirim' => 'required|date',
            'tgl_tiba' => 'required|date',
            'status_kirim' => 'required|in:Sedang Dikirim,Tiba Di Tujuan',
            'nama_kurir' => 'required|string|max:30',
            'telpon_kurir' => 'required|string|max:15',
            'bukti_foto' => 'nullable|string',  // base64 string, bukan file
            'keterangan' => 'nullable|string',
            'id_kredit' => 'required|exists:credit_applications,id',
        ]);

        $buktiFotoPath = null;
        if ($request->bukti_foto) {
            // data base64 "data:image/png;base64,....."
            $imageData = $request->bukti_foto;

            // hapus prefix "data:image/png;base64," jika ada
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $type = strtolower($type[1]); // jpg, png, gif

                if (!in_array($type, ['jpg', 'jpeg', 'png'])) {
                    return redirect()->back()->withErrors(['bukti_foto' => 'Format gambar tidak didukung']);
                }
            } else {
                return redirect()->back()->withErrors(['bukti_foto' => 'Format gambar tidak valid']);
            }

            $imageData = base64_decode($imageData);

            if ($imageData === false) {
                return redirect()->back()->withErrors(['bukti_foto' => 'Gagal decode gambar']);
            }

            // simpan file ke public/uploads/pengiriman/
            $imageName = 'pengiriman_' . time() . '.' . $type;
            $filePath = public_path('uploads/pengiriman/' . $imageName);
            file_put_contents($filePath, $imageData);

            // simpan path relatif ke DB
            $buktiFotoPath = 'uploads/pengiriman/' . $imageName;
        }

        Pengiriman::create([
            'no_invoice' => $request->no_invoice,
            'tgl_kirim' => $request->tgl_kirim,
            'tgl_tiba' => $request->tgl_tiba,
            'status_kirim' => $request->status_kirim,
            'nama_kurir' => $request->nama_kurir,
            'telpon_kurir' => $request->telpon_kurir,
            'bukti_foto' => $buktiFotoPath ?? '',
            'keterangan' => $request->keterangan,
            'id_kredit' => $request->id_kredit,
        ]);

        return redirect()->back()->with('success', 'Data pengiriman berhasil disimpan.');
    }

    public function tandaiTiba($id)
    {
        $pengiriman = Pengiriman::findOrFail($id);
        $pengiriman->status_kirim = 'Tiba Di Tujuan';
        $pengiriman->save();

        return redirect()->back()->with('success', 'Status pengiriman telah diperbarui menjadi "Tiba Di Tujuan".');
    }

}
