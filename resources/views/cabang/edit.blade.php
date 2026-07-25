@extends('layouts.app')

@section('title', 'Edit Cabang')

@section('content')
<h1 class="text-2xl font-bold mb-6">Edit Cabang</h1>

<div class="bg-white p-6 rounded-lg shadow max-w-lg">
    @if ($errors->any())
        <div class="mb-4 px-4 py-2 bg-red-100 text-red-700 rounded text-sm">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('cabang.update', $cabang) }}" class="space-y-4">
        {{-- @csrf --}}
        @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Nama Cabang</label>
            <input type="text" name="nama" value="{{ old('nama', $cabang->nama) }}" required class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Alamat</label>
            <input type="text" name="alamat" value="{{ old('alamat', $cabang->alamat) }}" class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Telepon</label>
            <input type="text" name="telepon" value="{{ old('telepon', $cabang->telepon) }}" class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div class="flex gap-2 pt-2">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">Update</button>
            <a href="{{ route('cabang.index') }}" class="px-4 py-2 rounded text-sm border">Close</a>
        </div>
    </form>
</div>
@endsection
