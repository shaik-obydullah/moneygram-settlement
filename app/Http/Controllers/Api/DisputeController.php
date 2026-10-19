<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDisputeRequest;
use App\Http\Resources\DisputeResource;
use App\Models\Dispute;
use App\Services\DisputeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DisputeController extends Controller
{
    public function __construct(private readonly DisputeService $service)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $disputes = Dispute::query()
            ->with('transaction', 'agent')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->type))
            ->when($request->filled('agent_id'), fn ($query) => $query->where('agent_id', $request->agent_id))
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return DisputeResource::collection($disputes);
    }

    public function store(StoreDisputeRequest $request): JsonResponse
    {
        $transaction = \App\Models\Transaction::with('agent')->findOrFail($request->transaction_id);

        $data = $request->safe()->except(['attachments']);
        $data['agent_id'] = $transaction->agent_id;

        $dispute = $this->service->create($data);

        foreach ($request->file('attachments', []) as $file) {
            $path = $file->store('disputes', 'public');
            $this->service->addAttachment($dispute, $path);
        }

        return response()->json([
            'message' => 'Dispute created.',
            'dispute' => new DisputeResource($dispute->load('transaction', 'agent', 'attachments')),
        ], 201);
    }

    public function show(Dispute $dispute): DisputeResource
    {
        return new DisputeResource($dispute->load('transaction', 'agent', 'resolver', 'attachments'));
    }

    public function resolve(Request $request, Dispute $dispute): JsonResponse
    {
        $validated = $request->validate([
            'resolution' => ['required', 'string', 'max:2000'],
            'status' => ['required', 'in:resolved,rejected'],
        ]);

        $dispute = $this->service->resolve($dispute, $validated['resolution'], $validated['status']);

        return response()->json([
            'message' => 'Dispute updated.',
            'dispute' => new DisputeResource($dispute->load('transaction', 'agent')),
        ]);
    }
}
