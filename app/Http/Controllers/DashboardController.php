<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $recentReports = Alert::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->orderByDesc('id')
            ->limit(3)
            ->get(['id', 'title', 'status', 'created_at']);

        return view('dashboard', compact('recentReports'));
    }
}
