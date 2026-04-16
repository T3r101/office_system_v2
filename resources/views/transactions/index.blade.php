@extends('layouts.dashboard')

@section('title', 'Check Transactions')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header --}}
    <div class="mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-4xl font-bold text-gray-900">Check Transactions</h1>
                <p class="mt-2 text-xl text-gray-600">Manage all check disbursements and payments</p>
            </div>
            <a href="{{ route('admin.transactions.create') }}" class="gradient-button">
                + New Transaction
            </a>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                <div class="text-3xl font-bold text-gray-900">{{ $transactions->total() }}</div>
                <div class="text-sm font-medium text-gray-500 uppercase tracking-wide mt-1">Total Transactions</div>
            </div>
            <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-2xl shadow-xl p-8">
                <div class="text-3xl font-bold">₱{{ number_format($totalAmount, 2) }}</div>
                <div class="text-sm font-medium opacity-90 uppercase tracking-wide mt-1">Total Amount</div>
            </div>
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                <div class="text-3xl font-bold text-blue-600">{{ $transactions->count() }}</div>
                <div class="text-sm font-medium text-gray-500 uppercase tracking-wide mt-1">On This Page</div>
            </div>
        </div>
    </div>

    {{-- Search Form --}}
    <div class="mb-8">
        <form method="GET" action="{{ route('transactions.index') }}" class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
            <div class="flex flex-col sm:flex-row gap-4">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search Transactions</label>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Search by check no, payee, nature, office..." 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="gradient-button px-8">Search</button>
                    @if(request('search'))
                        <a href="{{ route('transactions.index') }}" class="px-8 py-3 bg-gray-500 text-white rounded-xl hover:bg-gray-600 transition-all font-medium">Clear</a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Transactions Table --}}
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Check No</th>
                        <th class="px-6 py-5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Payee</th>
                        <th class="px-6 py-5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nature of Payment</th>
                        <th class="px-6 py-5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Office</th>
                        <th class="px-6 py-5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Account</th>
                        <th class="px-6 py-5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($transactions as $transaction)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-5 whitespace-nowrap">
                            <div class="text-sm font-bold text-gray-900 bg-emerald-100 px-3 py-1 rounded-full inline-flex items-center gap-2 text-emerald-800">
                                {{ $transaction->check_no }}
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="text-sm font-semibold text-gray-900">{{ Str::limit($transaction->payee_name ?? '', 30) }}</div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="text-sm text-gray-900">{{ Str::limit($transaction->nature_of_payment ?? '', 40) }}</div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="text-sm font-medium text-gray-900">{{ Str::limit($transaction->office ?? '', 25) }}</div>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <div class="text-lg font-bold text-emerald-600">₱{{ number_format($transaction->amount ?? 0, 2) }}</div>
                        </td>
                        <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-900">
                            {{ $transaction->date ? $transaction->date->format('M d, Y') : 'N/A' }}
                        </td>
                        <td class="px-6 py-5 whitespace-nowrap">
                            <div class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-700">
                                {{ $transaction->account_code ?? 'N/A' }} / {{ $transaction->fund_type ?? 'N/A' }}
                            </div>
                        </td>
                        <td class="px-6 py-5 text-right space-x-2">
                            <a href="{{ route('admin.transactions.edit', $transaction->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white text-sm font-bold rounded-xl hover:bg-blue-600 transition-all shadow-md">
                                Edit
                            </a>
                            <form action="{{ route('admin.transactions.destroy', $transaction->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this transaction?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-500 text-white text-sm font-bold rounded-xl hover:bg-red-600 transition-all shadow-md">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="mx-auto h-16 w-16 text-gray-400 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <h3 class="text-xl font-bold text-gray-900 mb-2">No transactions found</h3>
                                <p class="text-gray-500">{{ request('search') ? 'Try adjusting your search terms.' : 'Get started by creating your first transaction.' }}</p>
                                @if(!request('search'))
                                    <a href="{{ route('admin.transactions.create') }}" class="gradient-button mt-6">Create First Transaction</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($transactions->hasPages())
        <div class="px-6 py-6 bg-gray-50 border-t border-gray-200">
            {{ $transactions->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

@if(session('success'))
<div class="fixed top-20 right-6 max-w-sm bg-emerald-500 text-white p-6 rounded-2xl shadow-2xl transform translate-y-0 transition-all">
    <div class="flex items-start">
        <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        {{ session('success') }}
    </div>
</div>
@endif
@endsection

