<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Commission;
use App\Models\Dispute;
use App\Models\Settlement;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $stats = [
            'transactions_today' => Transaction::query()->whereDate('transaction_date', $today)->count(),
            'volume_today' => (float) Transaction::query()->whereDate('transaction_date', $today)->sum('amount'),
            'pending_settlements' => Settlement::query()->where('status', 'pending')->count(),
            'open_disputes' => Dispute::query()->whereIn('status', ['open', 'in_review'])->count(),
            'agents' => Agent::query()->count(),
            'active_agents' => Agent::query()->where('status', 'active')->count(),
            'pending_commission' => (float) Commission::query()->where('status', 'pending')->sum('amount'),
            'total_transactions' => Transaction::query()->count(),
        ];

        $recentTransactions = Transaction::query()
            ->with('agent')
            ->latest()
            ->limit(8)
            ->get();

        $recentSettlements = Settlement::query()
            ->with('approver')
            ->latest('batch_date')
            ->limit(6)
            ->get();

        $statusDistribution = Transaction::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $volumeByDay = Transaction::query()
            ->selectRaw('transaction_date, sum(amount) as total')
            ->where('transaction_date', '>=', now()->subDays(13))
            ->groupBy('transaction_date')
            ->orderBy('transaction_date')
            ->get()
            ->pluck('total', 'transaction_date');

        return view('dashboard.index', compact(
            'stats',
            'recentTransactions',
            'recentSettlements',
            'statusDistribution',
            'volumeByDay',
        ));
    }
}
