<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = \App\User::with('subbagian')->where('role', '!=', 'Superadmin')->get();
        // Ambil 1 record utama (ID terkecil) per nama_subbag agar pengguna di subbag yang sama berbagi subbag_id yang konsisten
        $subbagians = \App\Subbagian::orderBy('id', 'asc')->get()->unique('nama_subbag')->values();
        return view('users.index', compact('users', 'subbagians'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|in:Admin,Staff',
            'subbag_id' => 'required|exists:subbagians,id',
        ]);

        $chosenSubbag = \App\Subbagian::findOrFail($request->subbag_id);
        $canonicalSubbag = \App\Subbagian::where('nama_subbag', $chosenSubbag->nama_subbag)->orderBy('id', 'asc')->first();

        \App\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => $request->role,
            'subbag_id' => $canonicalSubbag ? $canonicalSubbag->id : $request->subbag_id,
        ]);

        return redirect()->route('superadmin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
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
        $user = \App\User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:Admin,Staff',
            'subbag_id' => 'required|exists:subbagians,id',
        ]);

        $chosenSubbag = \App\Subbagian::findOrFail($request->subbag_id);
        $canonicalSubbag = \App\Subbagian::where('nama_subbag', $chosenSubbag->nama_subbag)->orderBy('id', 'asc')->first();

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->subbag_id = $canonicalSubbag ? $canonicalSubbag->id : $request->subbag_id;
        
        if ($request->filled('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }
        
        $user->save();

        return redirect()->route('superadmin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = \App\User::findOrFail($id);
        
        // Prevent deleting oneself if somehow they reach here
        if ($user->id == auth()->user()->id) {
            return redirect()->route('superadmin.users.index')->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('superadmin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
