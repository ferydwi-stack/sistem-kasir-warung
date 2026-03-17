<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Models\Kasir;

class AdminAccountController extends Controller
{
    public function index()
    {
        if (!Session::has('role') || Session::get('role') !== 'admin') {
            return Redirect::to('/');
        }
        $kasir = Kasir::all();
        $pesan = Session::get('pesan', '');
        return view('admin.kelola_akun', compact('kasir','pesan'));
    }

    public function store(Request $request)
    {
        if (!Session::has('role') || Session::get('role') !== 'admin') return Redirect::to('/');
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'nama' => 'required|string',
        ]);
        $exists = Kasir::where('username', $request->username)->exists();
        if ($exists) {
            return Redirect::route('admin.kelola_akun')->with('pesan', '❌ Username sudah digunakan!');
        }
        Kasir::create([
            'username' => $request->username,
            'password' => Hash::make($request->password), // Hash password
            'nama' => $request->nama,
            'tanggal_masuk' => date('Y-m-d'),
            'status' => 'baru',
        ]);
        return Redirect::route('admin.kelola_akun');
    }

    public function update(Request $request)
    {
        if (!Session::has('role') || Session::get('role') !== 'admin') return Redirect::to('/');
        $request->validate([
            'username_lama' => 'required|string',
            'username' => 'required|string',
            'password' => 'nullable|string|min:1', // Password optional
            'nama' => 'required|string',
        ]);
        $kasir = Kasir::findOrFail($request->username_lama);
        $updateData = [
            'username' => $request->username,
            'nama' => $request->nama,
        ];
        // Hanya update password jika diisi
        if (!empty($request->password)) {
            $updateData['password'] = Hash::make($request->password);
        }
        $kasir->update($updateData);
        return Redirect::route('admin.kelola_akun');
    }

    public function destroy(Request $request)
    {
        if (!Session::has('role') || Session::get('role') !== 'admin') return Redirect::to('/');
        $request->validate(['username_hapus' => 'required|string']);
        $kasir = Kasir::findOrFail($request->username_hapus);
        $kasir->delete();
        return Redirect::route('admin.kelola_akun');
    }
}


