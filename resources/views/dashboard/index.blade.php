@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <!-- Stats Overview Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-8">
        <x-stat-card
            label="Total Books"
            :value="number_format($totalBooks)"
            iconBg="bg-indigo-100"
            iconColor="text-indigo-600"
        >
            <x-slot name="icon">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </x-slot>
        </x-stat-card>

        <x-stat-card
            label="Active Members"
            :value="number_format($totalMembers)"
            iconBg="bg-emerald-100"
            iconColor="text-emerald-600"
        >
            <x-slot name="icon">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </x-slot>
        </x-stat-card>

        <x-stat-card
            label="Active Loans"
            :value="number_format($totalActiveLoans)"
            iconBg="bg-blue-100"
            iconColor="text-blue-600"
        >
            <x-slot name="icon">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
            </x-slot>
        </x-stat-card>

        <x-stat-card
            label="Overdue Loans"
            :value="number_format($totalOverdueLoans)"
            iconBg="bg-red-100"
            iconColor="text-red-600"
        >
            <x-slot name="icon">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </x-slot>
        </x-stat-card>

        <x-stat-card
            label="Unpaid Fines"
            :value="'Rp ' . number_format($totalUnpaidFines, 0, ',', '.')"
            iconBg="bg-amber-100"
            iconColor="text-amber-600"
        >
            <x-slot name="icon">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </x-slot>
        </x-stat-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Active Loans Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden" x-data="{ showOverdueOnly: false }">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Active Loans</h3>
                        <p class="mt-0.5 text-xs text-slate-500">Borrowed & Overdue loans</p>
                    </div>
                    <button 
                        @click="showOverdueOnly = !showOverdueOnly"
                        class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors whitespace-nowrap"
                        :class="showOverdueOnly ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    >
                        <span x-show="!showOverdueOnly">Show Overdue</span>
                        <span x-show="showOverdueOnly">Show All</span>
                    </button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Loan Code</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Member</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Due Date</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-200">
                        @forelse($activeLoans as $loan)
                            @php
                                $loanId = is_object($loan) ? $loan->loan_id : $loan['loan_id'];
                                $isOverdue = ($loan->days_overdue ?? 0) > 0 || strtolower($loan->status ?? '') === 'overdue';
                            @endphp
                            <tr 
                                x-show="!showOverdueOnly || {{ $isOverdue ? 'true' : 'false' }}"
                                class="hover:bg-slate-50 transition-colors {{ $isOverdue ? 'bg-red-50 border-l-4 border-red-500' : '' }}"
                            >
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="text-sm font-medium text-slate-900">{{ $loan->loan_code }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="text-sm font-medium text-slate-900">{{ $loan->member_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $loan->member_code ?? '' }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="text-sm text-slate-600">{{ \Carbon\Carbon::parse($loan->due_date)->format('d M Y') }}</div>
                                    @if($isOverdue)
                                        <div class="text-xs text-red-600 font-medium mt-0.5">Overdue</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <x-badge variant="{{ strtolower($loan->status ?? 'borrowed') }}">{{ $loan->status ?? 'Borrowed' }}</x-badge>
                                        @if($isOverdue && isset($loan->days_overdue) && $loan->days_overdue > 0)
                                            <x-badge variant="danger" class="font-semibold">{{ $loan->days_overdue }} days</x-badge>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right">
                                    <a 
                                        href="{{ route('loans.show', $loanId) }}" 
                                        class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors"
                                    >
                                        View
                                        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center">
                                    <div class="text-sm text-slate-500">No active loans</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
                <a 
                    href="{{ route('loans.index') }}" 
                    class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors"
                >
                    View all loans
                    <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Recent Reservations Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Recent Reservations</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Latest 5 reservations</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Member</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Book</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-200">
                        @forelse($recentReservations as $reservation)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="text-sm font-medium text-slate-900">{{ $reservation->member->full_name }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-sm text-slate-600 max-w-xs truncate">{{ $reservation->book->title }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="text-sm text-slate-600">{{ $reservation->reservation_date->format('d M Y') }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <x-badge variant="{{ strtolower($reservation->status) }}">{{ $reservation->status }}</x-badge>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center">
                                    <div class="text-sm text-slate-500">No recent reservations</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
                <a 
                    href="{{ route('reservations.index') }}" 
                    class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors"
                >
                    View all reservations
                    <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Top Books Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">Top 5 Most Borrowed Books</h3>
                <p class="mt-0.5 text-xs text-slate-500">Most popular books in the library</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Rank</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Book Title</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Borrow Count</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @foreach($topBooks as $index => $book)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    @if($index === 0)
                                        <span class="flex items-center justify-center w-8 h-8 rounded-full bg-amber-100 text-amber-700 font-bold text-sm">#1</span>
                                    @else
                                        <span class="text-sm font-semibold text-slate-600">#{{ $index + 1 }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-slate-900">{{ $book->title }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="text-sm text-slate-600">{{ $book->borrow_count }} times</div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
