<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with(['user', 'cabang'])->latest();

        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }

        if ($request->filled('model_type')) {
            $query->where('model_type', $request->input('model_type'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        $logs = $query->paginate(20)->withQueryString();

        $actions = ActivityLog::select('action')->distinct()->pluck('action');
        $modelTypes = ActivityLog::whereNotNull('model_type')->select('model_type')->distinct()->pluck('model_type');

        return view('logs.index', compact('logs', 'actions', 'modelTypes'));
    }
}
