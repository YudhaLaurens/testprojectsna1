@extends('layouts.app')

@section('title', 'Fines')
@section('page-title', 'Fines')

@section('content')
    <!-- Page Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Fines</h1>
            <p class="mt-1 text-sm text-gray-500">Manage overdue fines and payments</p>
        </div>
        <form method="POST" action="{{ route('fines.generate') }}" onsubmit="return confirm('Generate overdue fines for all overdue loans?');">
            @csrf
            <x-button type="submit" variant="primary">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Generate Overdue Fines
            </x-button>
        </form>
    </div>

    <!-- Filters -->
    <x-card class="mb-6">
        <form method="GET" action="{{ route('fines.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Payment Status</label>
                <select 
                    name="payment_status" 
                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                >
                    <option value="">All Statuses</option>
                    <option value="Unpaid" {{ request('payment_status') == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
                    <option value="Paid" {{ request('payment_status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                    <option value="Waived" {{ request('payment_status') == 'Waived' ? 'selected' : '' }}>Waived</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Date From</label>
                <input 
                    type="date" 
                    name="date_from" 
                    value="{{ request('date_from') }}"
                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                >
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Date To</label>
                <input 
                    type="date" 
                    name="date_to" 
                    value="{{ request('date_to') }}"
                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                >
            </div>
            <div class="flex items-end">
                <x-button type="submit" variant="primary" class="w-full">Filter</x-button>
            </div>
        </form>
    </x-card>

    <!-- Fines Table -->
    <x-card>
        <x-table>
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Loan Code</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Fine Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reason</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Overdue Days</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Date</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($fines as $fine)
                    <tr class="hover:bg-gray-50 transition-colors {{ $fine->payment_status == 'Unpaid' ? 'bg-red-50/50' : '' }}">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $fine->member->full_name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $fine->loan->loan_code ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 text-right">Rp {{ number_format($fine->fine_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $fine->fine_reason }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-right">{{ $fine->overdue_days }} days</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-badge variant="{{ strtolower($fine->payment_status) }}">{{ $fine->payment_status }}</x-badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $fine->payment_date ? $fine->payment_date->format('d M Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                            @if($fine->payment_status == 'Unpaid')
                                <form method="POST" action="{{ route('fines.mark-paid', $fine) }}" class="inline" onsubmit="return confirm('Mark this fine as paid?');">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-900 transition-colors">Mark Paid</button>
                                </form>
                                <form method="POST" action="{{ route('fines.waive', $fine) }}" class="inline" onsubmit="return confirm('Waive this fine?');">
                                    @csrf
                                    <button type="submit" class="text-amber-600 hover:text-amber-900 transition-colors">Waive</button>
                                </form>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="mt-4 text-sm text-gray-500">No fines found</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </x-table>

        @if($fines->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $fines->links() }}
            </div>
        @endif
    </x-card>
@endsection
