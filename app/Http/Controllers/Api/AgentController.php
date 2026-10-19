<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAgentRequest;
use App\Http\Resources\AgentResource;
use App\Http\Resources\SettlementResource;
use App\Http\Resources\TransactionResource;
use App\Models\Agent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AgentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $agents = Agent::query()
            ->when($request->filled('search'), fn ($query) => $query
                ->where('name', 'like', "%{$request->search}%")
                ->orWhere('code', 'like', "%{$request->search}%"))
            ->when($request->filled('tier'), fn ($query) => $query->where('tier', $request->tier))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return AgentResource::collection($agents);
    }

    public function store(StoreAgentRequest $request): JsonResponse
    {
        $agent = Agent::query()->create($request->validated());

        return response()->json([
            'message' => 'Agent created.',
            'agent' => new AgentResource($agent),
        ], 201);
    }

    public function show(Agent $agent): AgentResource
    {
        return new AgentResource($agent->loadCount('transactions'));
    }

    public function update(StoreAgentRequest $request, Agent $agent): AgentResource
    {
        $agent->update($request->validated());

        return new AgentResource($agent->refresh());
    }

    public function destroy(Agent $agent): JsonResponse
    {
        $agent->delete();

        return response()->json(['message' => 'Agent deleted.']);
    }

    public function transactions(Request $request, Agent $agent): AnonymousResourceCollection
    {
        return TransactionResource::collection(
            $agent->transactions()
                ->with('agent')
                ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
                ->latest()
                ->paginate($request->integer('per_page', 15)),
        );
    }

    public function settlements(Agent $agent): AnonymousResourceCollection
    {
        $settlementIds = $agent->transactions()
            ->whereNotNull('settlement_id')
            ->pluck('settlement_id')
            ->unique();

        return SettlementResource::collection(
            \App\Models\Settlement::query()
                ->whereIn('id', $settlementIds)
                ->latest('batch_date')
                ->get(),
        );
    }
}
