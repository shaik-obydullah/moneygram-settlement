<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImportTransactionsRequest;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TransactionController extends Controller
{
    public function __construct(private readonly TransactionService $service)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $transactions = Transaction::query()
            ->with('agent')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('reference', 'like', "%{$request->search}%")
                        ->orWhere('sender_name', 'like', "%{$request->search}%")
                        ->orWhere('receiver_name', 'like', "%{$request->search}%")
                        ->orWhere('receiver_phone', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('agent_id'), fn ($query) => $query->where('agent_id', $request->agent_id))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('transaction_date', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('transaction_date', '<=', $request->date_to))
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return TransactionResource::collection($transactions);
    }

    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $transaction = $this->service->create($request->validated());

        return response()->json([
            'message' => 'Transaction created.',
            'transaction' => new TransactionResource($transaction->load('agent')),
        ], 201);
    }

    public function show(Transaction $transaction): TransactionResource
    {
        return new TransactionResource($transaction->load('agent', 'settlement', 'commissionRecord'));
    }

    public function update(StoreTransactionRequest $request, Transaction $transaction): TransactionResource
    {
        $transaction->update($request->validated());

        return new TransactionResource($transaction->refresh()->load('agent'));
    }

    public function destroy(Transaction $transaction): JsonResponse
    {
        $transaction->delete();

        return response()->json(['message' => 'Transaction deleted.']);
    }

    public function import(ImportTransactionsRequest $request): JsonResponse
    {
        $rows = $this->parseCsv($request->file('file'));

        $result = $this->service->import($rows);

        return response()->json([
            'message' => "Import finished. {$result['created']} created, {$result['failed']} failed.",
            ...$result,
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function parseCsv(\Illuminate\Http\UploadedFile $file): array
    {
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle);
        $rows = [];

        while (($line = fgetcsv($handle)) !== false) {
            $rows[] = array_combine($header, $line);
        }

        fclose($handle);

        return $rows;
    }
}
