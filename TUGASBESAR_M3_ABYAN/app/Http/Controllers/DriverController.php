<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Driver;

class DriverController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $drivers = Driver::orderBy('id','desc')->get();
        return view('drivers.index', compact('drivers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('drivers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nomor_sim' => 'required|unique:drivers',
            'kontak' => 'required',
            'tarif_hari' => 'required|numeric',
            'status_aktif' => 'required'
        ]);

        Driver::create($request->all());
        return redirect()->route('drivers.index')->with('success', 'Data driver berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $driver = Driver::findOrFail($id);
        
        return view('drivers.show', compact('driver'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $driver = Driver::findOrFail($id);
        return view('drivers.edit', compact('driver'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required',
            'nomor_sim' => 'required|unique:drivers,nomor_sim,'.$id,
            'kontak' => 'required',
            'tarif_hari' => 'required|numeric',
            'status_aktif' => 'required'
        ]);

        $driver = Driver::findOrFail($id);
        $driver->update($request->all());
        
        return redirect()->route('drivers.index')->with('success', 'Data driver berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $driver = Driver::findOrFail($id);
        $driver->delete();
        
        return redirect()->route('drivers.index')->with('success', 'Data driver berhasil dihapus!');
    }
}
