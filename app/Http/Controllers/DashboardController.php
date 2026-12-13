<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        $route = auth()->user()->role === 'admin'
            ? 'admin.dashboard'
            : 'student.dashboard';

        return redirect()->route($route);
    }

    public function admin(): View
    {
        $claimStatusAvailable = Schema::hasTable('claims')
            && Schema::hasColumn('claims', 'status');

        $today = today();
        $startDate = $today->copy()->subDays(6);
        $reportsByDay = Laporan::query()
            ->where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as report_day, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'report_day');
        $weekdayLabels = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

        $reportActivity = collect(range(6, 0))
            ->map(function (int $daysAgo) use ($today, $reportsByDay, $weekdayLabels) {
                $date = $today->copy()->subDays($daysAgo);

                return [
                    'label' => $weekdayLabels[$date->dayOfWeek],
                    'date' => $date->format('d/m'),
                    'count' => (int) ($reportsByDay[$date->toDateString()] ?? 0),
                ];
            });

        $stats = [
            'students' => User::where('role', 'student')->count(),
            'items' => Item::count(),
            'reports' => Laporan::count(),
            'pendingReports' => Laporan::where('status', 'pending')->count(),
            'pendingClaims' => $claimStatusAvailable
                ? Claim::where('status', 'pending')->count()
                : null,
        ];

        $recentReports = Laporan::with('user')
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard.admin', [
            'stats' => $stats,
            'reportActivity' => $reportActivity,
            'reportActivityMax' => max(1, (int) $reportActivity->max('count')),
            'recentReports' => $recentReports,
            'claimStatusAvailable' => $claimStatusAvailable,
        ]);
    }

    public function student(): View
    {
        $user = auth()->user();
        $userReports = Laporan::where('user_id', $user->id);
        $claimColumnsAvailable = Schema::hasTable('claims')
            && Schema::hasColumn('claims', 'user_id')
            && Schema::hasColumn('claims', 'status')
            && Schema::hasColumn('claims', 'created_at');

        return view('dashboard.student', [
            'stats' => [
                'reports' => (clone $userReports)->count(),
                'pendingReports' => (clone $userReports)->where('status', 'pending')->count(),
                'approvedReports' => (clone $userReports)->where('status', 'approved')->count(),
            ],
            'recentReports' => (clone $userReports)->latest()->take(3)->get(),
            'latestClaim' => $claimColumnsAvailable
                ? Claim::where('user_id', $user->id)->latest()->first()
                : null,
            'claimStatusAvailable' => $claimColumnsAvailable,
            'latestFinds' => Item::where('jenis', 'found')->latest()->take(3)->get(),
        ]);
    }
}
