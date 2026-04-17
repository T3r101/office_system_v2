<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use Illuminate\Http\Request;

class DepositController extends Controller
{
    public function create()
    {
        return view('deposits.create');
    }

    public function index()
    {
        $totalDeposits = Deposit::where('user_id', auth()->id())->sum('amount');
        return view('deposits.index', compact('totalDeposits'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'cheque_number' => 'required|string|max:100',
            'payee_name' => 'required|string|max:255',
            'nature_of_payment' => 'required|string|max:255',
            'fund_id' => 'required|string|max:100',
            'date_of_deposit' => 'required|date'
        ]);

$validated['specific_fund'] = $validated['fund_id'];
        unset($validated['fund_id']);
        $deposit = Deposit::create(array_merge($validated, [
            'user_id' => auth()->id()
        ]));

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Deposit added successfully!',
                'deposit' => $deposit,
                'total_deposits' => Deposit::where('user_id', auth()->id())->sum('amount')
            ]);
        }

        return redirect()->route('deposits.index')->with('success', 'Deposit recorded successfully!');
    }

    public function fetchDeposits(Request $request)
    {
        $deposits = Deposit::where('user_id', auth()->id())
            ->orderBy('date_of_deposit', 'desc')
            ->limit(50)
            ->get();

        return response()->json($deposits);
    }
}
?>

