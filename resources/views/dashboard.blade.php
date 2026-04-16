@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <!-- Welcome Header: Exclusive to Dashboard -->
    <div class="mb-10">
        <div class="flex items-center gap-4">
            <div class="h-12 w-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Welcome back, {{ auth()->user()->name }}!</h2>
                <p class="text-gray-500 font-medium">Here's what's happening with your system today.</p>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Modules Container -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <x-import-cta />
    </div>
@endsection