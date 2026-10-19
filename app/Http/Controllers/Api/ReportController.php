<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Commission;
use App\Models\Settlement;
use App\Models\Transaction;
use App\Services\SettlementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function daily(Request $request): JsonResponse
    {
        $date = $request->date ?? now()->toDateString();

        $transactions = Transaction::query()->whereDate('transaction_date', $date)->get();

        return response()->json([
            'date' => $date,
            'transaction_count' => $transactions->count(),
            'volume' => (float) $transactions->sum('amount'),
            'commission' => (float) $transactions->sum('commission'),
            'settlement' => Settlement::query()->whereDate('batch_date', $date)->first()?->load('items'),
            'by_status' => $transactions->groupBy('status')->map->count(),
        ]);
    }

    public function weekly(Request $request): JsonResponse
    {
        $from = $request->date_from ?? now()->startOfWeek()->toDateString();
        $to = $request->date_to ?? now()->endOfWeek()->toDateString();

        $transactions = Transaction::query()->whereBetween('transaction_date', [$from, $to]);

        return response()->json([
            'from' => $from,
            'to' => $to,
            'transaction_count' => (clone $transactions)->count(),
            'volume' => (float) (clone $transactions)->sum('amount'),
            'commission' => (float) (clone $transactions)->sum('commission'),
            'settlement_summary' => (new SettlementService)->summary('weekly'),
        ]);
    }

    public function monthly(Request $request): JsonResponse
    {
        $month = $request->month ?? now()->format('Y-m');

        $transactions = Transaction::query()->where('transaction_date', 'like', "$month%");

        return response()->json([
            'month' => $month,
            'transaction_count' => (clone $transactions)->count(),
            'volume' => (float) (clone $transactions)->sum('amount'),
            'commission' => (float) (clone $transactions)->sum('commission'),
            'settlement_summary' => (new SettlementService)->summary('monthly'),
        ]);
    }

    public function agentPerformance(Request $request): JsonResponse
    {
        $agents = Agent::query()
            ->withCount('transactions')
            ->withSum('transactions as volume', 'amount')
            ->withSum('commissions as commission', 'amount')
            ->orderByDesc('volume')
            ->limit($request->integer('limit', 20))
            ->get();

        return response()->json([
            'agents' => $agents->map(fn (Agent $agent) => [
                'id' => $agent->id,
                'name' => $agent->name,
                'code' => $agent->code,
                'tier' => $agent->tier,
                'transaction_count' => $agent->transactions_count,
                'volume' => (float) $agent->volume,
                'commission' => (float) $agent->commission,
            ]),
        ]);
    }

    public function commission(Request $request): JsonResponse
    {
        $commissions = Commission::query()
            ->with('agent', 'transaction')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('agent_id'), fn ($query) => $query->where('agent_id', $request->agent_id))
            ->when($request->filled('month'), function ($query) use ($request) {
                $query->where('created_at', 'like', "{$request->month}%");
            })
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return response()->json($commissions);
    }

    public function export(Request $request, string $type): JsonResponse
    {
        $rows = match ($type) {
            'transactions' => $this->transactionsExport(),
            'settlements' => $this->settlementsExport(),
            'commissions' => $this->commissionsExport(),
            default => throw new \Symfony\Component\HttpKernel\Exception\NotFoundHttpException(),
        };

        return response()->json([
            'type' => $type,
            'rows' => $rows,
        ]);
    }

    private function transactionsExport(): array
    {
        return Transaction::query()
            ->with('agent')
            ->latest()
            ->limit(10000)
            ->get()
            ->map(fn (Transaction $t) => [
                'reference' => $t->reference,
                'agent' => $t->agent->name,
                'sender_name' => $t->sender_name,
                'receiver_name' => $t->receiver_name,
                'amount' => (float) $t->amount,
                'currency' => $t->currency,
                'local_amount' => (float) $t->local_amount,
                'commission' => (float) $t->commission,
                'status' => $t->status,
                'transaction_date' => $t->transaction_date?->toDateString(),
            ])
            ->toArray();
    }

    private function settlementsExport(): array
    {
        return Settlement::query()
            ->latest('batch_date')
            ->limit(10000)
            ->get()
            ->map(fn (Settlement $s) => [
                'batch_date' => $s->batch_date?->toDateString(),
                'status' => $s->status,
                'total_transactions' => $s->total_transactions,
                'expected_amount' => (float) $s->expected_amount,
                'actual_amount' => (float) $s->actual_amount,
                'difference' => (float) $s->difference,
            ])
            ->toArray();
    }

    private function commissionsExport(): array
    {
        return Commission::query()
            ->with('agent')
            ->latest()
            ->limit(10000)
            ->get()
            ->map(fn (Commission $c) => [
                'agent' => $c->agent->name,
                'rate' => (float) $c->rate,
                'amount' => (float) $c->amount,
                'status' => $c->status,
                'paid_at' => $c->paid_at?->toDateString(),
            ])
            ->toArray();
    }
}
