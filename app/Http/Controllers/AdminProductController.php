<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use App\Models\Barang;

class AdminProductController extends Controller
{
    public function index()
    {
        if (!Session::has('role') || Session::get('role') !== 'admin') {
            return Redirect::to('/');
        }
        $barang = Barang::select('id_barang','nama_barang','stok','harga_barang')
            ->orderBy('nama_barang')
            ->paginate(25);
        return view('admin.kelola_produk', compact('barang'));
    }

    public function store(Request $request)
    {
        if (!Session::has('role') || Session::get('role') !== 'admin') {
            return Redirect::to('/');
        }
        $request->validate([
            'id_barang' => 'required|string',
            'nama_barang' => 'required|string',
            'stok' => 'required|integer',
            'harga_barang' => 'required|numeric',
        ]);
        Barang::create($request->only('id_barang','nama_barang','stok','harga_barang'));
        return Redirect::route('admin.produk');
    }

    public function update(Request $request)
    {
        if (!Session::has('role') || Session::get('role') !== 'admin') {
            return Redirect::to('/');
        }
        $request->validate([
            'id_barang' => 'required|string',
            'nama_barang' => 'sometimes|string',
            'stok' => 'sometimes|integer',
            'harga_barang' => 'sometimes|numeric',
        ]);
        $id = $request->input('id_barang');
        $barang = Barang::findOrFail($id);
        if ($request->boolean('hapus')) {
            $barang->delete();
        } else {
            $barang->update($request->only('nama_barang','stok','harga_barang'));
        }
        return Redirect::route('admin.produk');
    }
}


