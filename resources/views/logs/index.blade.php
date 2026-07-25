@extends('layouts.app')

@section('title', 'Activity Log')

@section('content')
<h1 class="text-2xl font-bold mb-6">Activity Log</h1>

<form method="GET" class="bg-white p-4 rounded-lg shadow mb-4 flex flex-wrap gap-3 items-end text-sm">
    <div>
        <label class="block text-xs font-medium mb-1">Aksi</label>
        <select name="action" class="border rounded px-3 py-2">
            <option value="">Semua</option>
            @foreach ($actions as $action)
                <option value="{{ $action }}" @selected(request('action') == $action)>{{ $action }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium mb-1">Model</label>
        <select name="model_type" class="border rounded px-3 py-2">
            <option value="">Semua</option>
            @foreach ($modelTypes as $type)
                <option value="{{ $type }}" @selected(request('model_type') == $type)>{{ class_basename($type) }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Filter</button>
    <a href="{{ route('logs.index') }}" class="px-4 py-2 rounded border">Reset</a>
</form>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="px-4 py-3">Waktu</th>
                <th class="px-4 py-3">User</th>
                <th class="px-4 py-3">Cabang</th>
                <th class="px-4 py-3">Aksi</th>
                <th class="px-4 py-3">Objek</th>
                <th class="px-4 py-3">Deskripsi</th>
                <th class="px-4 py-3">IP</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($logs as $log)
            <tr>
                <td class="px-4 py-3 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                <td class="px-4 py-3">{{ $log->user->name ?? '-' }}</td>
                <td class="px-4 py-3">{{ $log->cabang->nama ?? '-' }}</td>
                <td class="px-4 py-3">
                    <span @class(['px-2 py-0.5 rounded text-xs', 'bg-green-100 text-green-700' => $log->action === 'created', 'bg-blue-100 text-blue-700' => $log->action === 'updated', 'bg-red-100 text-red-700' => in_array($log->action, ['deleted', 'login_failed']), 'bg-gray-100 text-gray-700' => in_array($log->action, ['login', 'logout']),])>{{ $log->action }}</span>
                </td>
                <td class="px-4 py-3">{{ $log->model_type ? class_basename($log->model_type).' #'.$log->model_id : '-' }}</td>
                <td class="px-4 py-3">{{ $log->description }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $log->ip_address }}</td>
            </tr>
            @if ($log->old_values || $log->new_values)
            <tr class="bg-gray-50">
                <td colspan="7" class="px-4 py-2 text-xs text-gray-500">
                    @if ($log->old_values)
                        <span class="font-medium">Sebelum:</span> {{ json_encode($log->old_values) }}
                    @endif
                    @if ($log->new_values)
                        <span class="font-medium ml-3">Sesudah:</span> {{ json_encode($log->new_values) }}
                    @endif
                </td>
            </tr>
            @endif
            @empty
            <tr>
                <td colspan="7" class="px-4 py-6 text-center text-gray-400">Belum ada aktivitas tercatat.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $logs->links() }}
</div>
@endsection
