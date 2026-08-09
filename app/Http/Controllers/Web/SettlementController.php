<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSettlementRequest;
use App\Models\Settlement;
use App\Services\SettlementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettlementController extends Controller
{
    public function __construct(private readonly SettlementService $service)
    {
    }

    public function index(Request $request): View
    {
        $settlements = Settlement::query()
            ->with('approver')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('batch_date', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('batch_date', '<=', $request->date_to))
            ->latest('batch_date')
            ->paginate(15)
            ->withQueryString();

        return view('settlements.index', compact('settlements'));
    }

    public function create(): View
    {
        return view('settlements.create');
    }

    public function store(StoreSettlementRequest $request): RedirectResponse
    {
        $settlement = $this->service->createForDate(
            $request->batch_date,
            $request->filled('actual_amount') ? (float) $request->actual_amount : null,
            $request->notes,
        );

        return redirect()->route('settlements.show', $settlement)
            ->with('success', "Settlement batch for {$settlement->batch_date->toDateString()} created.");
    }

    public function show(Settlement $settlement): View
    {
        $settlement->load('items.transaction.agent', 'approver');

        return view('settlements.show', compact('settlement'));
    }

    public function approve(Settlement $settlement): RedirectResponse
    {
        if ($settlement->status === 'approved') {
            return back()->with('error', 'Settlement is already approved.');
        }

        $this->service->approve($settlement);

        return back()->with('success', 'Settlement approved and transactions marked as settled.');
    }

    public function reject(Request $request, Settlement $settlement): RedirectResponse
    {
        $validated = $request->validate(['notes' => ['required', 'string', 'max:1000']]);

        $this->service->reject($settlement, $validated['notes']);

        return back()->with('success', 'Settlement rejected.');
    }

    public function adjust(Request $request, Settlement $settlement): RedirectResponse
    {
        $validated = $request->validate([
            'actual_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        $this->service->adjust($settlement, (float) $validated['actual_amount'], $validated['notes']);

        return back()->with('success', 'Settlement adjusted.');
    }
}
