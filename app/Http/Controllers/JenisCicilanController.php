<?php

namespace App\Http\Controllers;

use App\Models\JenisCicilan;
use Illuminate\Http\Request;

class JenisCicilanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $datas = JenisCicilan::all();
        $title = 'Data Jenis Cicilan';

        return view('Backend.jeniscicilan.index', compact('datas', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create Jenis Cicilan"; // Ganti sesuai dengan kebutuhan
        return view('Backend.jeniscicilan.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'lama_cicilan' => 'required|integer',
            'margin_kredit' => 'required|numeric',
        ]);

        JenisCicilan::create($request->all());

        return redirect()->route('jeniscicilan.index')->with('success', 'Data berhasil ditambahkan.');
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
        $jeniscicilan = JenisCicilan::findOrFail($id);
        $title = "Edit Jenis Cicilan";  // Menetapkan nilai untuk $title

        return view('Backend.jeniscicilan.edit', compact('jeniscicilan', 'title'));  // Kirim $title ke view 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'lama_cicilan' => 'required|integer',
            'margin_kredit' => 'required|numeric',
        ]);

        $data = JenisCicilan::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('jeniscicilan.index')->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        JenisCicilan::destroy($id);
        return redirect()->route('jeniscicilan.index')->with('success', 'Jenis cicilan berhasil dihapus.');
    }
}