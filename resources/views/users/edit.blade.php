@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<h1 class="text-2xl font-bold mb-6">Edit User</h1>

<div class="bg-white p-6 rounded-lg shadow max-w-lg">
    @if ($errors->any())
        <div class="mb-4 px-4 py-2 bg-red-100 text-red-700 rounded text-sm">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-4">
        {{-- @csrf --}}
        @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password baru (opsional)</label>
            <input type="password" name="password" minlength="8" placeholder="Kosongkan jika tidak diubah" class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Role</label>
            <select name="role_id" id="role_id" required class="w-full border rounded px-3 py-2 text-sm">
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}" data-role-name="{{ $role->name }}" @selected(old('role_id', $user->role_id) == $role->id)>{{ $role->label ?? $role->name }}</option>
                @endforeach
            </select>
        </div>
        <div id="cabang-wrapper">
            <label class="block text-sm font-medium mb-1">Cabang</label>
            <select name="cabang_id" class="w-full border rounded px-3 py-2 text-sm">
                <option value="">-- Pilih Cabang --</option>
                @foreach ($cabangs as $cabang)
                    <option value="{{ $cabang->id }}" @selected(old('cabang_id', $user->cabang_id) == $cabang->id)>{{ $cabang->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2 pt-2">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">Update</button>
            <a href="{{ route('users.index') }}" class="px-4 py-2 rounded text-sm border">Close</a>
        </div>
    </form>
</div>

<script>
    const roleSelect = document.getElementById('role_id');
    const cabangWrapper = document.getElementById('cabang-wrapper');

    function toggleCabang() {
        const selected = roleSelect.options[roleSelect.selectedIndex];
        const roleName = selected ? selected.dataset.roleName : null;
        cabangWrapper.style.display = (roleName === 'admin') ? 'none' : 'block';
    }

    roleSelect.addEventListener('change', toggleCabang);
    toggleCabang();
</script>
@endsection
