<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSettlementRequest;
use App\Http\Resources\SettlementItemResource;
use App\Http\Resources\SettlementResource;
use App\Models\Settlement;
use App\Services\SettlementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SettlementController extends Controller
{
    public function __construct(private readonly SettlementService $service)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $settlements = Settlement::query()
            ->with('approver')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('batch_date', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('batch_date', '<=', $request->date_to))
            ->latest('batch_date')
            ->paginate($request->integer('per_page', 15));

        return SettlementResource::collection($settlements);
    }

    public function store(StoreSettlementRequest $request): JsonResponse
    {
        $settlement = $this->service->createForDate(
            $request->batch_date,
            $request->filled('actual_amount') ? (float) $request->actual_amount : null,
            $request->notes,
        );

        return response()->json([
            'message' => 'Settlement batch created.',
            'settlement' => new SettlementResource($settlement->load('items.transaction')),
        ], 201);
    }

    public function show(Settlement $settlement): SettlementResource
    {
        return new SettlementResource($settlement->load('items.transaction', 'approver'));
    }

    public function approve(Settlement $settlement): JsonResponse
    {
        if ($settlement->status === 'approved') {
            return response()->json(['message' => 'Settlement already approved.'], 422);
        }

        $settlement = $this->service->approve($settlement);

        return response()->json([
            'message' => 'Settlement approved.',
            'settlement' => new SettlementResource($settlement->load('items.transaction')),
        ]);
    }

    public function reject(Request $request, Settlement $settlement): JsonResponse
    {
        $validated = $request->validate(['notes' => ['required', 'string', 'max:1000']]);

        $settlement = $this->service->reject($settlement, $validated['notes']);

        return response()->json([
            'message' => 'Settlement rejected.',
            'settlement' => new SettlementResource($settlement),
        ]);
    }

    public function adjust(Request $request, Settlement $settlement): JsonResponse
    {
        $validated = $request->validate([
            'actual_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        $settlement = $this->service->adjust($settlement, (float) $validated['actual_amount'], $validated['notes']);

        return response()->json([
            'message' => 'Settlement adjusted.',
            'settlement' => new SettlementResource($settlement->load('items.transaction')),
        ]);
    }

    public function items(Settlement $settlement): AnonymousResourceCollection
    {
        return SettlementItemResource::collection($settlement->items()->with('transaction')->get());
    }
}
