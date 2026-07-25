@extends('layouts.app')

@section('title', 'Kelola Cabang')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Cabang</h1>
    <a href="{{ route('cabang.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">
        + Tambah Cabang
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Alamat</th>
                <th class="px-4 py-3">Telepon</th>
                <th class="px-4 py-3">Jumlah User</th>
                <th class="px-4 py-3">Jumlah Produk</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($cabangs as $cabang)
            <tr>
                <td class="px-4 py-3">{{ $cabang->nama }}</td>
                <td class="px-4 py-3">{{ $cabang->alamat }}</td>
                <td class="px-4 py-3">{{ $cabang->telepon }}</td>
                <td class="px-4 py-3">{{ $cabang->users_count }}</td>
                <td class="px-4 py-3">{{ $cabang->produks_count }}</td>
                <td class="px-4 py-3 text-right space-x-2">
                    <a href="{{ route('cabang.edit', $cabang) }}" class="text-indigo-600 hover:underline">Edit</a>
                    <form action="{{ route('cabang.destroy', $cabang) }}" method="POST" class="inline" onsubmit="return confirm('Hapus cabang ini? Semua produk di cabang ini juga akan terhapus.')">
                        {{-- @csrf @method('DELETE') --}}
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-6 text-center text-gray-400">Belum ada data cabang.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $cabangs->links() }}
</div>
@endsection
