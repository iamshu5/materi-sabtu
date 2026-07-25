<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Produk;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            $totalProduk = Produk::count();
            $totalCabang = Cabang::count();
        } else {
            $totalProduk = Produk::where('cabang_id', $user->cabang_id)->count();
            $totalCabang = 1;
        }

        return view('dashboard', compact('totalProduk', 'totalCabang'));
    }
}
