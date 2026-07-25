@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">
        Data Produk
        @if (auth()->user()->isAdmin())
            <span class="text-sm font-normal text-gray-500">(semua cabang)</span>
        @else
            <span class="text-sm font-normal text-gray-500">({{ auth()->user()->cabang->nama }})</span>
        @endif
    </h1>

    @if (auth()->user()->hasPermission('produk.create'))
    <a href="{{ route('produk.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">
        + Tambah Produk
    </a>
    @endif
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama Produk</th>
                <th class="px-4 py-3">Cabang</th>
                <th class="px-4 py-3">Stok</th>
                <th class="px-4 py-3">Harga</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($produks as $produk)
            <tr>
                <td class="px-4 py-3">{{ $produk->kode }}</td>
                <td class="px-4 py-3">{{ $produk->nama }}</td>
                <td class="px-4 py-3">{{ $produk->cabang->nama }}</td>
                <td class="px-4 py-3">{{ $produk->stok }}</td>
                <td class="px-4 py-3">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-right space-x-2">
                    @if (auth()->user()->hasPermission('produk.update'))
                        <a href="{{ route('produk.edit', $produk) }}" class="text-indigo-600 hover:underline">Edit</a>
                    @endif
                    @if (auth()->user()->hasPermission('produk.delete'))
                    <form action="{{ route('produk.destroy', $produk) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                        {{-- @csrf @method('DELETE') --}}
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-6 text-center text-gray-400">Belum ada data produk.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $produks->links() }}
</div>
@endsection
