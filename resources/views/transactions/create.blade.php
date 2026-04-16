@extends('layouts.dashboard')

@section('title', 'New Transaction')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold text-gray-900">Transaction Management</h1>
            <p class="text-xl text-gray-600 mt-2">Total Transactions: <span class="font-bold text-emerald-600">₱{{ number_format($totalTransactions ?? 0, 2) }}</span></p>
        </div>
    </div>

    <!-- Transaction Form -->
    <div class="bg-white/80 backdrop-blur-md rounded-3xl shadow-2xl border border-white/50 p-8 lg:p-12 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-400 to-teal-500 opacity-10 rounded-3xl -m-px"></div>
        <div class="relative z-10">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Transaction Entry</h2>
            <form method="POST" action="{{ route('transactions.store') }}" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                @csrf
                
                <div class="lg:col-span-2">
                    <label for="description" class="block text-sm font-bold text-gray-700 mb-3">Description *</label>
                    <input type="text" name="description" id="description" value="{{ old('description') }}" required
                           placeholder="e.g. Salary payment, Office supplies"
                           class="w-full px-6 py-4 border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-emerald-500/30 focus:border-emerald-500 shadow-lg transition-all">
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="block text-sm font-bold text-gray-700 mb-3">Category (Optional)</label>
                    <input type="text" name="category" id="category" value="{{ old('category') }}"
                           class="w-full px-6 py-4 border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-emerald-500/30 focus:border-emerald-500 shadow-lg transition-all">
                    @error('category')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="type" class="block text-sm font-bold text-gray-700 mb-3">Type *</label>
                    <select name="type" id="type" required class="w-full px-6 py-4 border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-emerald-500/30 focus:border-emerald-500 shadow-lg transition-all">
                        <option value="">Select type</option>
                        <option value="income" {{ old('type') == 'income' ? 'selected' : '' }}>Income</option>
                        <option value="expense" {{ old('type') == 'expense' ? 'selected' : '' }}>Expense</option>
                    </select>
                    @error('type')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="amount" class="block text-sm font-bold text-gray-700 mb-3">Amount *</label>
                    <input type="number" name="amount" id="amount" value="{{ old('amount') }}" step="0.01" min="0" required
                           placeholder="0.00"
                           class="w-full px-6 py-4 border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-emerald-500/30 focus:border-emerald-500 text-right text-2xl font-bold shadow-lg transition-all text-gray-900">
                    @error('amount')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="date" class="block text-sm font-bold text-gray-700 mb-3">Transaction Date *</label>
                    <input type="date" name="date" id="date" value="{{ old('date') }}" required
                           class="w-full px-6 py-4 border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-emerald-500/30 focus:border-emerald-500 shadow-lg transition-all">
                    @error('date')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2 flex items-center justify-end gap-4 pt-8 border-t border-gray-100">
                    <a href="{{ route('records.index') }}" class="px-8 py-4 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-bold text-lg rounded-2xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                        Cancel
                    </a>
                    <button type="submit" class="px-16 py-6 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-bold text-xl rounded-3xl shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all duration-300 uppercase tracking-wide">
                        <svg class="w-7 h-7 inline mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        SAVE
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
