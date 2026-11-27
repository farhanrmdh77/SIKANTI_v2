<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubbagianController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if ($request->nama_subbag === 'Lainnya' && $request->filled('nama_subbag_custom')) {
            $request->merge(['nama_subbag' => $request->nama_subbag_custom]);
        }

        $request->validate([
            'nama_subbag' => 'required|string|max:255',
            'kode_klasifikasi' => 'required|string|max:50|unique:subbagians,kode_klasifikasi',
        ]);

        \App\Subbagian::create([
            'nama_subbag' => $request->nama_subbag,
            'kode_klasifikasi' => strtoupper($request->kode_klasifikasi),
        ]);

        return redirect()->route('pengaturan.index')->with('success', 'Subbagian / Kode Klasifikasi berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $subbagian = \App\Subbagian::findOrFail($id);

        if ($request->nama_subbag === 'Lainnya' && $request->filled('nama_subbag_custom')) {
            $request->merge(['nama_subbag' => $request->nama_subbag_custom]);
        }

        $request->validate([
            'nama_subbag' => 'required|string|max:255',
            'kode_klasifikasi' => 'required|string|max:50|unique:subbagians,kode_klasifikasi,' . $id,
        ]);

        $subbagian->update([
            'nama_subbag' => $request->nama_subbag,
            'kode_klasifikasi' => strtoupper($request->kode_klasifikasi),
        ]);

        return redirect()->route('pengaturan.index')->with('success', 'Subbagian / Kode Klasifikasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $subbagian = \App\Subbagian::findOrFail($id);

        // Cek apakah masih ada kode klasifikasi lain di subbagian yang sama
        $otherSubbag = \App\Subbagian::where('nama_subbag', $subbagian->nama_subbag)
            ->where('id', '!=', $subbagian->id)
            ->orderBy('id', 'asc')
            ->first();

        if ($otherSubbag) {
            // Pindahkan relasi pengguna, folder, arsip, dan riwayat ke record subbagian yang masih aktif
            \App\User::where('subbag_id', $subbagian->id)->update(['subbag_id' => $otherSubbag->id]);
            \App\Kategori::withTrashed()->where('subbag_id', $subbagian->id)->update(['subbag_id' => $otherSubbag->id]);
            \App\Arsip::withTrashed()->where('subbag_id', $subbagian->id)->update(['subbag_id' => $otherSubbag->id]);
            \App\RiwayatAktivitas::where('subbag_id', $subbagian->id)->update(['subbag_id' => $otherSubbag->id]);
        } else {
            // Jika ini satu-satunya kode klasifikasi terakhir untuk subbagian tersebut, cegah penghapusan bila masih ada user/arsip
            if ($subbagian->users()->count() > 0 || $subbagian->arsips()->count() > 0) {
                return redirect()->route('pengaturan.index')->with('error', 'Tidak dapat menghapus kode klasifikasi terakhir karena Subbagian ini masih memiliki Pengguna atau Arsip yang tertaut.');
            }
        }

        $subbagian->delete();

        return redirect()->route('pengaturan.index')->with('success', 'Subbagian / Kode Klasifikasi berhasil dihapus.');
    }
}
