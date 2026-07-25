@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="text-sm text-gray-500">
            {{ auth()->user()->isAdmin() ? 'Total Produk (Semua Cabang)' : 'Total Produk Cabang Anda' }}
        </div>
        <div class="text-3xl font-bold mt-1">{{ $totalProduk }}</div>
    </div>

    @if (auth()->user()->isAdmin())
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="text-sm text-gray-500">Total Cabang</div>
        <div class="text-3xl font-bold mt-1">{{ $totalCabang }}</div>
    </div>
    @endif
</div>
@endsection
