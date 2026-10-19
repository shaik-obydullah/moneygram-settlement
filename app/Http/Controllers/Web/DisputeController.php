<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDisputeRequest;
use App\Models\Agent;
use App\Models\Dispute;
use App\Models\Transaction;
use App\Services\DisputeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisputeController extends Controller
{
    public function __construct(private readonly DisputeService $service)
    {
    }

    public function index(Request $request): View
    {
        $disputes = Dispute::query()
            ->with('transaction', 'agent')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('disputes.index', compact('disputes'));
    }

    public function create(): View
    {
        return view('disputes.create', [
            'agents' => Agent::query()->orderBy('name')->get(['id', 'name', 'code']),
            'transactions' => Transaction::query()
                ->with('agent')
                ->latest()
                ->limit(200)
                ->get(['id', 'reference', 'sender_name', 'receiver_name', 'agent_id', 'transaction_date']),
        ]);
    }

    public function store(StoreDisputeRequest $request): RedirectResponse
    {
        $transaction = Transaction::query()->with('agent')->findOrFail($request->transaction_id);

        $data = $request->safe()->except(['attachments']);
        $data['agent_id'] = $transaction->agent_id;

        $dispute = $this->service->create($data);

        foreach ($request->file('attachments', []) as $file) {
            $path = $file->store('disputes', 'public');
            $this->service->addAttachment($dispute, $path);
        }

        return redirect()->route('disputes.show', $dispute)->with('success', 'Dispute created.');
    }

    public function show(Dispute $dispute): View
    {
        $dispute->load('transaction.agent', 'agent', 'resolver', 'attachments');

        return view('disputes.show', compact('dispute'));
    }

    public function resolve(Request $request, Dispute $dispute): RedirectResponse
    {
        $validated = $request->validate([
            'resolution' => ['required', 'string', 'max:2000'],
            'status' => ['required', 'in:resolved,rejected'],
        ]);

        $this->service->resolve($dispute, $validated['resolution'], $validated['status']);

        return back()->with('success', 'Dispute '.$validated['status'].'.');
    }
}
