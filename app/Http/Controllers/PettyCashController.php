<?php

namespace App\Http\Controllers;

use App\Models\{PettyCash, PettyCashItem};
use Illuminate\Http\Request;

class PettyCashController extends Controller
{
    public function index(Request $request)
    {
        $query = PettyCash::with('submitter', 'approver');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $pettyCashes = $query->latest()->paginate(15)->withQueryString();
        return view('petty-cash.index', compact('pettyCashes'));
    }

    public function create()
    {
        return view('petty-cash.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'               => 'required|string|max:200',
            'items'               => 'required|array|min:1',
            'items.*.description' => 'required|string|max:200',
            'items.*.amount'      => 'required|numeric|min:1',
        ], [
            'title.required'              => 'Request title is required.',
            'items.required'              => 'At least one item is required.',
            'items.min'                   => 'At least one item is required.',
            'items.*.description.required'=> 'Each item must have a description.',
            'items.*.amount.required'     => 'Each item must have an amount.',
            'items.*.amount.min'          => 'Item amount must be greater than zero.',
        ]);

        $total = collect($data['items'])->sum(fn($i) => (float) $i['amount']);

        $pettyCash = PettyCash::create([
            'submitted_by' => auth()->id(),
            'title'        => $data['title'],
            'status'       => 'pending',
            'total_amount' => $total,
        ]);

        foreach ($data['items'] as $item) {
            $pettyCash->items()->create([
                'description' => $item['description'],
                'amount'      => (float) $item['amount'],
            ]);
        }

        return redirect()
            ->route('petty-cash.show', $pettyCash)
            ->with('success', "Petty cash request \"{$pettyCash->title}\" submitted successfully.");
    }

    public function show(PettyCash $pettyCash)
    {
        $pettyCash->load('submitter', 'approver', 'items');
        return view('petty-cash.show', compact('pettyCash'));
    }

    public function approve(PettyCash $pettyCash)
    {
        if (!$pettyCash->isPending()) {
            return redirect()
                ->route('petty-cash.show', $pettyCash)
                ->with('error', 'This request has already been processed.');
        }

        $pettyCash->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()
            ->route('petty-cash.show', $pettyCash)
            ->with('success', "\"{$pettyCash->title}\" has been approved.");
    }

    public function reject(Request $request, PettyCash $pettyCash)
    {
        if (!$pettyCash->isPending()) {
            return redirect()
                ->route('petty-cash.show', $pettyCash)
                ->with('error', 'This request has already been processed.');
        }

        $data = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ], [
            'rejection_reason.required' => 'A rejection reason is required.',
        ]);

        $pettyCash->update([
            'status'           => 'rejected',
            'approved_by'      => auth()->id(),
            'approved_at'      => now(),       // ← was missing
            'rejection_reason' => $data['rejection_reason'],
        ]);

        return redirect()
            ->route('petty-cash.show', $pettyCash)
            ->with('success', "\"{$pettyCash->title}\" has been rejected.");
    }

    public function review(Request $request, PettyCash $pettyCash)
    {
        // Delegates to approve/reject to avoid duplicated logic
        if ($request->action === 'approve') {
            return $this->approve($pettyCash);
        }

        return $this->reject($request, $pettyCash);
    }

    public function destroy(PettyCash $pettyCash)
    {
        if (!$pettyCash->isPending()) {
            return back()->with('error', 'Only pending requests can be deleted.');
        }

        if ($pettyCash->submitted_by !== auth()->id()) {
            return back()->with('error', 'You cannot delete someone else\'s request.');
        }

        // Delete items first if no cascade set in migration
        $pettyCash->items()->delete();
        $pettyCash->delete();

        return redirect()
            ->route('petty-cash.index')
            ->with('success', "\"{$pettyCash->title}\" has been deleted.");
    }
}