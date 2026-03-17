<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Kasir;

class AuthController extends Controller
{
    private function isBcryptHash($hash): bool
    {
        return is_string($hash) && preg_match('/^\$2[aby]\$/', $hash) === 1;
    }

    public function showLogin()
    {
        if (Session::has('username') && Session::has('role')) {
            if (Session::get('role') === 'admin') {
                return Redirect::to('/admin/dashboard');
            } elseif (Session::get('role') === 'kasir') {
                return Redirect::to('/kasir/transaksi');
            }
        }
        
        $error = Session::get('error', '');
        return view('login.index', ['error' => $error]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = trim($request->input('username'));
        $password = $request->input('password');

        // Cek admin
        $admin = Admin::where('username', $username)->select('username','password')->first();
        if ($admin && $admin->password) {
            // Cek password hash atau plain text (fallback untuk migrasi)
            $valid = $this->isBcryptHash($admin->password)
                ? Hash::check($password, $admin->password)
                : ($password === $admin->password);
            if ($valid) {
                Session::put('username', $username);
                Session::put('role', 'admin');
                return Redirect::to('/admin/dashboard');
            }
        }

        // Cek kasir
        $kasir = Kasir::where('username', $username)->select('username','password','nama','tanggal_masuk')->first();
        if ($kasir && $kasir->password) {
            // Cek password hash atau plain text (fallback untuk migrasi)
            $valid = $this->isBcryptHash($kasir->password)
                ? Hash::check($password, $kasir->password)
                : ($password === $kasir->password);
            if ($valid) {
                Session::put('username', $username);
                Session::put('role', 'kasir');
                Session::put('nama', $kasir->nama);
                Session::put('tanggal_masuk', $kasir->tanggal_masuk);
                $kasir->update(['status' => 'online']);
                return Redirect::to('/kasir/transaksi');
            }
        }

        return view('login.index', ['error' => 'Username atau password salah.']);
    }

    public function logout(Request $request)
    {
        // Update status kasir menjadi offline jika kasir
        if (Session::has('role') && Session::get('role') === 'kasir' && Session::has('username')) {
            $kasir = Kasir::where('username', Session::get('username'))->first();
            if ($kasir) {
                $kasir->update(['status' => 'offline']);
            }
        }
        
        Session::flush();
        return Redirect::to('/');
    }
}


