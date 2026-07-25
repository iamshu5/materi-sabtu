@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">User</h1>
    <a href="{{ route('users.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">
        + Tambah User
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Role</th>
                <th class="px-4 py-3">Cabang</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($users as $user)
            <tr>
                <td class="px-4 py-3">{{ $user->name }}</td>
                <td class="px-4 py-3">{{ $user->email }}</td>
                <td class="px-4 py-3">{{ $user->role->label ?? $user->role->name }}</td>
                <td class="px-4 py-3">{{ $user->cabang->nama ?? '(semua cabang)' }}</td>
                <td class="px-4 py-3 text-right space-x-2">
                    <a href="{{ route('users.edit', $user) }}" class="text-indigo-600 hover:underline">Edit</a>
                    @if ($user->id !== auth()->id())
                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
                        {{-- @csrf @method('DELETE') --}}
                        <button class="text-red-600 hover:underline">Hapus</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-gray-400">Belum ada data user.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection
