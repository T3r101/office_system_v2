@extends('layouts.dashboard')
@section('title', 'Edit Transaction')
@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div>
            <h1 class="text-4xl font-bold text-gray-900">Transaction Management (Edit / Update)</h1>
            <p class="text-xl text-gray-600 mt-2">Total Transactions: <span class="font-bold text-emerald-600">₱{{ number_format($totalAmount ?? 0, 2) }}</span></p>
        </div>
    </div>

    <!-- Edit Section -->
    <div class="bg-white/80 backdrop-blur-md rounded-3xl shadow-2xl border border-white/50 p-8 lg:p-12 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-400 to-teal-500 opacity-10 rounded-3xl -m-px"></div>
        <div class="relative z-10">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Edit Transaction Entry</h2>
            <form method="POST" action="{{ route('admin.transactions.update', $transaction->id) }}" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @csrf @method('PUT')
            
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Check No *</label>
                <input type="text" name="check_no" value="{{ old('check_no', $transaction->check_no) }}" class="w-full px-6 py-4 border-2 rounded-2xl bg-gray-50" readonly>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Amount *</label>
                <input type="number" step="0.01" name="amount" value="{{ old('amount', $transaction->amount) }}" class="w-full px-6 py-4 border-2 rounded-2xl text-right font-bold text-xl focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Payee Name *</label>
                <input type="text" name="payee_name" value="{{ old('payee_name', $transaction->payee_name) }}" class="w-full px-6 py-4 border-2 rounded-2xl focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Nature of Payment *</label>
                <input type="text" name="nature_of_payment" value="{{ old('nature_of_payment', $transaction->nature_of_payment) }}" class="w-full px-6 py-4 border-2 rounded-2xl">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Office *</label>
                <input type="text" name="office" value="{{ old('office', $transaction->office) }}" class="w-full px-6 py-4 border-2 rounded-2xl">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Account Code *</label>
                <input type="text" name="account_code" value="{{ old('account_code', $transaction->account_code) }}" class="w-full px-6 py-4 border-2 rounded-2xl">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Specific Fund *</label>
                <select name="specific_fund" class="w-full px-6 py-4 border-2 rounded-2xl">
                    <option value="GENERAL FUND PROPER" {{ $transaction->specific_fund == 'GENERAL FUND PROPER' ? 'selected' : '' }}>GENERAL FUND PROPER</option>
                    <option value="TRUST FUND" {{ $transaction->specific_fund == 'TRUST FUND' ? 'selected' : '' }}>TRUST FUND</option>
                    <option value="OTHER" {{ $transaction->specific_fund == 'OTHER' ? 'selected' : '' }}>OTHER</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Fund Type *</label>
                <select name="fund_type" class="w-full px-6 py-4 border-2 rounded-2xl">
                    <option value="CURRENT" {{ $transaction->fund_type == 'CURRENT' ? 'selected' : '' }}>CURRENT</option>
                    <option value="PRIOR" {{ $transaction->fund_type == 'PRIOR' ? 'selected' : '' }}>PRIOR</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2">Transaction Date *</label>
                <input type="datetime-local" name="date" value="{{ old('date', \Carbon\Carbon::parse($transaction->date)->format('Y-m-d\TH:i')) }}" class="w-full px-6 py-4 border-2 rounded-2xl">
            </div>

            <div class="md:col-span-2 flex justify-end gap-4 mt-8">
                <a href="{{ route('admin.transactions.index') }}" class="px-8 py-4 bg-gray-200 rounded-2xl font-bold">Cancel</a>
                <button type="submit" class="px-12 py-4 bg-emerald-600 text-white rounded-2xl font-bold shadow-xl">Update Transaction</button>
            </div>
            </form>
        </div>
    </div>
</div>
@endsection