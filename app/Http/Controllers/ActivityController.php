<?php
namespace App\Http\Controllers;

use App\Models\WorkflowLog;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = WorkflowLog::with(['user', 'session'])
            ->orderByDesc('created_at');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('from_status')) {
            $query->where('from_status', $request->from_status);
        }

        $logs  = $query->paginate(30)->withQueryString();
        $users = \App\Models\User::orderBy('name')->get();

        return view('activity.index', compact('logs', 'users'));
    }
}