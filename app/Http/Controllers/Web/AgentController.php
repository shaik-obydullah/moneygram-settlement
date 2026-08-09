<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAgentRequest;
use App\Models\Agent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgentController extends Controller
{
    public function index(Request $request): View
    {
        $agents = Agent::query()
            ->withCount('transactions')
            ->withSum('transactions as volume', 'amount')
            ->when($request->filled('search'), fn ($query) => $query
                ->where('name', 'like', "%{$request->search}%")
                ->orWhere('code', 'like', "%{$request->search}%"))
            ->when($request->filled('tier'), fn ($query) => $query->where('tier', $request->tier))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('agents.index', compact('agents'));
    }

    public function create(): View
    {
        return view('agents.create');
    }

    public function store(StoreAgentRequest $request): RedirectResponse
    {
        Agent::query()->create($request->validated());

        return redirect()->route('agents.index')->with('success', 'Agent created successfully.');
    }

    public function show(Agent $agent): View
    {
        $agent->loadCount('transactions');

        $recent = $agent->transactions()->latest()->limit(10)->get();
        $settlementCount = $agent->transactions()->whereNotNull('settlement_id')->count('settlement_id');
        $totalCommission = $agent->commissions()->sum('amount');
        $pendingCommission = $agent->commissions()->where('status', 'pending')->sum('amount');

        return view('agents.show', compact('agent', 'recent', 'settlementCount', 'totalCommission', 'pendingCommission'));
    }
}
