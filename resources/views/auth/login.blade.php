@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="w-full max-w-sm bg-white p-8 rounded-lg shadow">
        <h1 class="text-xl font-bold mb-6 text-center">Login</h1>

        @if ($errors->any())
            <div class="mb-4 px-4 py-2 bg-red-100 text-red-700 rounded text-sm">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
            {{-- @csrf --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <label class="flex items-center text-sm">
                <input type="checkbox" name="remember" class="mr-2"> remember me
            </label>
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 text-sm font-medium">
                Login
            </button>
        </form>

        <div class="mt-6 text-xs text-gray-500 border-t pt-4">
            <p class="font-semibold mb-1"></p>
            <ul class="space-y-0.5">
                <li>us: admin@example.com - pw:password (Admin - semua cabang)</li>
                <li>us: manager.jakarta@example.com - pw:password (Manager Cabang Jakarta)</li>
                <li>us: staff.jakarta@example.com - pw:password (Staff Cabang Jakarta)</li>
                <li>us: manager.bandung@example.com - pw:password (Manager Cabang Bandung)</li>
            </ul>
        </div>
    </div>
</div>
@endsection
