<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Karyawan;
use App\Models\Kategori;
use App\Models\Pembayaran;
use App\Models\Produk;
use App\Models\Varian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KasirController extends Controller
{
    public function index()
    {
        $produk = Produk::select('produk.*', 'harga.harga', 'harga.id as id_harga')->join('harga', 'produk.id', '=', 'harga.produk_id')->join('produk_cabang', 'produk.id', '=', 'produk_cabang.produk_id')->join('kategori', 'produk.kategori_id', '=', 'kategori.id')->where('harga.delivery_id', 1)->where('produk.status', 'ON')->where('produk_cabang.cabang_id', Auth::user()->cabang_id)->orderBy('kategori.possition', 'ASC')->orderBy('produk.possition', 'ASC')->with(['resep', 'resep.bahan'])->get();

        $data = [
            'title' => 'Kasir',
            'produk' => $produk,
            'delivery' => Delivery::where('event', '!=', 1)->get(),
            'kategori' => Kategori::orderBy('possition', 'ASC')->get(),
            'pembayaran' => Pembayaran::where('aktif', 1)->get(),
            'varian' => Varian::all(),
            'karyawan' => Karyawan::where('cabang_id', Auth::user()->cabang_id)->get(),
        ];
        return view('kasir.index', $data);
    }
}
