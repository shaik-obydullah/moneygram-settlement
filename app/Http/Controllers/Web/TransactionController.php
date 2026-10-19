<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImportTransactionsRequest;
use App\Http\Requests\StoreTransactionRequest;
use App\Models\Agent;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function __construct(private readonly TransactionService $service)
    {
    }

    public function index(Request $request): View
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
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $agents = Agent::query()->orderBy('name')->get(['id', 'name']);

        return view('transactions.index', compact('transactions', 'agents'));
    }

    public function create(): View
    {
        return view('transactions.create', ['agents' => Agent::query()->orderBy('name')->get(['id', 'name', 'code'])]);
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load('agent', 'settlement', 'commissionRecord', 'dispute');

        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction): View
    {
        $transaction->load('agent', 'settlement', 'commissionRecord', 'dispute');

        return view('transactions.edit', [
            'transaction' => $transaction,
            'agents' => Agent::query()->orderBy('name')->get(['id', 'name', 'code']),
        ]);
    }

    public function update(StoreTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->service->update($transaction, $request->validated());

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        if ($transaction->settlement_id !== null) {
            return back()->with('error', 'Cannot delete a transaction that is part of a settlement batch.');
        }

        $this->service->delete($transaction);

        return redirect()->route('transactions.index')->with('success', 'Transaction deleted.');
    }

    public function import(ImportTransactionsRequest $request): RedirectResponse
    {
        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        $rows = [];

        while (($line = fgetcsv($handle)) !== false) {
            $rows[] = array_combine($header, $line);
        }

        fclose($handle);

        $result = $this->service->import($rows);

        return redirect()->route('transactions.index')
            ->with('success', "Import finished: {$result['created']} created, {$result['failed']} failed.");
    }
}
