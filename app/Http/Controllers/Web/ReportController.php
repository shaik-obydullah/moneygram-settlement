<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Commission;
use App\Models\Settlement;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->period ?? 'monthly';

        $from = match ($period) {
            'daily' => now()->startOfDay(),
            'weekly' => now()->startOfWeek(),
            default => now()->startOfMonth(),
        };

        $to = match ($period) {
            'daily' => now()->endOfDay(),
            'weekly' => now()->endOfWeek(),
            default => now()->endOfMonth(),
        };

        $transactions = Transaction::query()->whereBetween('transaction_date', [$from, $to]);

        $summary = [
            'period' => $period,
            'transaction_count' => (clone $transactions)->count(),
            'volume' => (float) (clone $transactions)->sum('amount'),
            'commission' => (float) (clone $transactions)->sum('commission'),
            'paid_commission' => (float) Commission::query()->where('status', 'paid')->whereBetween('paid_at', [$from, $to])->sum('amount'),
            'settled_amount' => (float) Settlement::query()
                ->where('status', 'approved')
                ->whereBetween('batch_date', [$from, $to])
                ->sum('actual_amount'),
            'discrepancy_amount' => (float) Settlement::query()
                ->where('difference', '!=', 0)
                ->whereBetween('batch_date', [$from, $to])
                ->sum('difference'),
        ];

        $agents = Agent::query()
            ->withCount('transactions')
            ->withSum('transactions as volume', 'amount')
            ->withSum('commissions as commission', 'amount')
            ->orderByDesc('volume')
            ->limit(20)
            ->get();

        $monthlySeries = Transaction::query()
            ->selectRaw("DATE_FORMAT(transaction_date, '%Y-%m') as month, count(*) as count, sum(amount) as volume")
            ->where('transaction_date', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('reports.index', compact('summary', 'agents', 'monthlySeries'));
    }

    public function export(Request $request, string $type)
    {
        $rows = match ($type) {
            'transactions' => Transaction::query()->with('agent')->latest()->limit(10000)->get()
                ->map(fn ($t) => [
                    $t->reference, $t->agent->name, $t->sender_name, $t->receiver_name,
                    $t->amount, $t->currency, $t->local_amount, $t->commission,
                    $t->status, $t->transaction_date?->toDateString(),
                ])
                ->prepend(['Reference', 'Agent', 'Sender', 'Receiver', 'Amount', 'Currency', 'Local Amount', 'Commission', 'Status', 'Date']),
            'settlements' => Settlement::query()->latest('batch_date')->limit(10000)->get()
                ->map(fn ($s) => [
                    $s->batch_date?->toDateString(), $s->status, $s->total_transactions,
                    $s->expected_amount, $s->actual_amount, $s->difference,
                ])
                ->prepend(['Batch Date', 'Status', 'Transactions', 'Expected', 'Actual', 'Difference']),
            'commissions' => Commission::query()->with('agent')->latest()->limit(10000)->get()
                ->map(fn ($c) => [$c->agent->name, $c->rate, $c->amount, $c->status, $c->paid_at?->toDateString()])
                ->prepend(['Agent', 'Rate', 'Amount', 'Status', 'Paid At']),
            default => abort(404),
        };

        $filename = "{$type}-".now()->format('Y-m-d-His').'.csv';

        $handle = fopen('php://output', 'w');

        return response()->streamDownload(function () use ($rows, $handle) {
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
