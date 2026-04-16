<?php

namespace App\Http\Controllers;

use App\Models\CheckTransaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        // Secondary safety check
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $query = CheckTransaction::query();

        // Multi-field search implementation
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('check_no', 'like', "%{$search}%")
                  ->orWhere('payee_name', 'like', "%{$search}%")
                  ->orWhere('nature_of_payment', 'like', "%{$search}%")
                  ->orWhere('office', 'like', "%{$search}%")
                  ->orWhere('amount', 'like', "%{$search}%")
                  ->orWhere('date', 'like', "%{$search}%");
            });
        }

        $transactions = $query->latest('date')->paginate(15)->withQueryString();
        $totalAmount = CheckTransaction::sum('amount');

        return view('transactions.index', compact('transactions', 'totalAmount'));
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function store(Request $request)
    {
        // Secondary safety check
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'check_no' => 'required|string|max:100|unique:check_transactions,check_no',
            'nature_of_payment' => 'required|string|max:255',
            'specific_fund' => 'required|in:GENERAL FUND PROPER,TRUST FUND,OTHER',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'office' => 'required|string|max:255',
            'account_code' => 'required|string|max:100',
            'fund_type' => 'required|in:CURRENT,PRIOR',
            'payee_name' => 'required|string|max:255'
        ]);

        $transaction = CheckTransaction::create(array_merge($validated, [
            'user_id' => auth()->id()
        ]));

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Transaction added successfully!',
                'transaction' => $transaction
            ]);
        }

        return redirect()->route('admin.transactions.index')->with('success', 'Transaction added successfully!');
    }

    public function edit($id)
    {
        $transaction = CheckTransaction::findOrFail($id);
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, $id)
    {
        $transaction = CheckTransaction::findOrFail($id);

        $validated = $request->validate([
            'check_no' => 'required|string|max:100|unique:check_transactions,check_no,' . $id,
            'nature_of_payment' => 'required|string|max:255',
            'specific_fund' => 'required|in:GENERAL FUND PROPER,TRUST FUND,OTHER',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'office' => 'required|string|max:255',
            'account_code' => 'required|string|max:100',
            'fund_type' => 'required|in:CURRENT,PRIOR',
            'payee_name' => 'required|string|max:255'
        ]);

        $transaction->update($validated);

        return redirect()->route('admin.transactions.index')->with('success', 'Transaction updated successfully!');
    }

    public function destroy($id)
    {
        $transaction = CheckTransaction::findOrFail($id);
        $transaction->delete();

        return redirect()->route('admin.transactions.index')->with('success', 'Transaction deleted successfully!');
    }
}
