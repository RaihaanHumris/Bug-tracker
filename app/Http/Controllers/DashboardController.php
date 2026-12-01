<?php

namespace App\Http\Controllers;

use App\Models\BugReport;
use App\Models\Project;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => BugReport::count(),
            'open' => BugReport::where('status', 'open')->count(),
            'on_progress' => BugReport::where('status', 'on_progress')->count(),
            'fixed' => BugReport::where('status', 'fixed')->count(),
        ];

        $recentBugs = BugReport::with(['project', 'reporter'])
            ->orderByDesc('reported_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $projects = Project::withCount([
            'bugReports',
            'bugReports as open_bugs_count' => fn ($q) => $q->where('status', 'open'),
        ])->get();

        return view('dashboard', compact('stats', 'recentBugs', 'projects'));
    }
}
