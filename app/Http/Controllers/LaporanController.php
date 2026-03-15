<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Tempat;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $laporan = Laporan::latest()->get();
        return view('laporan.index', compact('laporan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('laporan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $laporan = Laporan::create([
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'lokasi' => $request->lokasi,
            'jumlah_tempat' => count($request->nama_tempat),
        ]);

        foreach ($request->nama_tempat as $i => $tempat) {

            $foto = null;

            if(isset($request->foto[$i])){
                $foto = $request->foto[$i]->store('foto','public');
            }

            Tempat::create([
                'laporan_id' => $laporan->id,
                'nama_tempat' => $tempat,
                'kendala' => $request->kendala[$i],
                'kondisi' => $request->kondisi[$i],
                'foto' => $foto
            ]);
        }

        return redirect()->route('laporan.index')->with('success','Laporan berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Laporan $laporan)
    {
        $tempat = Tempat::where('laporan_id',$laporan->id)->get();

        return view('laporan.show', compact('laporan','tempat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Laporan $laporan)
    {
        $tempat = Tempat::where('laporan_id',$laporan->id)->get();

        return view('laporan.edit', compact('laporan','tempat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Laporan $laporan)
    {
        $laporan->update([
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'lokasi' => $request->lokasi
        ]);

        return redirect()->route('laporan.index')->with('success','Laporan berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Laporan $laporan)
    {
        $laporan->delete();

        return redirect()->route('laporan.index')->with('success','Laporan berhasil dihapus');
    }
}
