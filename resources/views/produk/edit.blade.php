@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<h1 class="text-2xl font-bold mb-6">Edit Produk</h1>

<div class="bg-white p-6 rounded-lg shadow max-w-lg">
    @if ($errors->any())
        <div class="mb-4 px-4 py-2 bg-red-100 text-red-700 rounded text-sm">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('produk.update', $produk) }}" class="space-y-4">
        {{-- @csrf --}}
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Kode Produk</label>
            <input type="text" name="kode" value="{{ old('kode', $produk->kode) }}" required class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nama Produk</label>
            <input type="text" name="nama" value="{{ old('nama', $produk->nama) }}" required class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Stok</label>
            <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" min="0" required class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Harga</label>
            <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" min="0" step="0.01" required class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Cabang</label>
            @if (auth()->user()->isAdmin())
                <select name="cabang_id" required class="w-full border rounded px-3 py-2 text-sm">
                    @foreach ($cabangs as $cabang)
                        <option value="{{ $cabang->id }}" @selected(old('cabang_id', $produk->cabang_id) == $cabang->id)>{{ $cabang->nama }}</option>
                    @endforeach
                </select>
            @else
                <input type="text" value="{{ auth()->user()->cabang->nama }}" disabled class="w-full border rounded px-3 py-2 text-sm bg-gray-100">
                <input type="hidden" name="cabang_id" value="{{ auth()->user()->cabang_id }}">
            @endif
        </div>

        <div class="flex gap-2 pt-2">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">Update</button>
            <a href="{{ route('produk.index') }}" class="px-4 py-2 rounded text-sm border">Close</a>
        </div>
    </form>
</div>
@endsection
