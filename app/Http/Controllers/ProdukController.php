<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Produk::with('cabang')->latest();

        if (! $user->isAdmin()) {
            $query->where('cabang_id', $user->cabang_id);
        }

        $produks = $query->paginate(10)->withQueryString();

        return view('produk.index', compact('produks'));
    }

    public function create(Request $request)
    {
        $user = $request->user();

        $cabangs = $user->isAdmin() ? Cabang::orderBy('nama')->get() : collect([$user->cabang]);

        return view('produk.create', compact('cabangs'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:produks,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer', 'min:0'],
            'harga' => ['required', 'numeric', 'min:0'],
            'cabang_id' => ['required', 'exists:cabangs,id'],
        ]);

        if (! $user->isAdmin() && (int) $validated['cabang_id'] !== (int) $user->cabang_id) {
            abort(403, 'Anda hanya boleh menambahkan produk untuk cabang Anda sendiri.');
        }

        Produk::create($validated);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Request $request, Produk $produk)
    {
        $this->authorizeCabangAccess($request, $produk);

        $user = $request->user();
        $cabangs = $user->isAdmin() ? Cabang::orderBy('nama')->get() : collect([$user->cabang]);

        return view('produk.edit', compact('produk', 'cabangs'));
    }

    public function update(Request $request, Produk $produk)
    {
        $this->authorizeCabangAccess($request, $produk);

        $user = $request->user();

        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:produks,kode,'.$produk->id],
            'nama' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer', 'min:0'],
            'harga' => ['required', 'numeric', 'min:0'],
            'cabang_id' => ['required', 'exists:cabangs,id'],
        ]);

        if (! $user->isAdmin() && (int) $validated['cabang_id'] !== (int) $user->cabang_id) {
            abort(403, 'Anda hanya boleh mengubah produk untuk cabang Anda sendiri.');
        }

        $produk->update($validated);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, Produk $produk)
    {
        $this->authorizeCabangAccess($request, $produk);

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function authorizeCabangAccess(Request $request, Produk $produk): void
    {
        $user = $request->user();

        if (! $user->isAdmin() && $produk->cabang_id !== $user->cabang_id) {
            abort(403, 'Anda tidak berhak mengakses data produk cabang lain.');
        }
    }
}
