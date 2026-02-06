@extends('layouts.app')

@section('title', $loan->loan_code)
@section('page-title', $loan->loan_code)

@section('content')
    <div class="mb-6">
        <x-button href="{{ route('loans.index') }}" variant="secondary" size="sm">← Back to Loans</x-button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <x-card title="Loan Details">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Loan Code</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $loan->loan_code }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Member</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $loan->member->full_name }} ({{ $loan->member->member_code }})</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Loan Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $loan->loan_date->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Due Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $loan->due_date->format('d M Y') }}</dd>
                    </div>
                    @if($loan->return_date)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Return Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $loan->return_date->format('d M Y') }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1">
                            <x-badge variant="{{ strtolower($loan->status) }}">{{ $loan->status }}</x-badge>
                            @if($daysOverdue > 0)
                                <x-badge variant="danger" class="ml-2">{{ $daysOverdue }} days overdue</x-badge>
                            @endif
                        </dd>
                    </div>
                    @if($loan->staff)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Processed By</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $loan->staff->full_name }}</dd>
                        </div>
                    @endif
                </dl>
            </x-card>

            <!-- Books in Loan -->
            <x-card title="Books" class="mt-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Condition Borrowed</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Condition Returned</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($loan->loanDetails as $detail)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $detail->book->title }}</td>
                                    <td class="px-4 py-3">
                                        <x-badge variant="info">{{ $detail->condition_borrowed }}</x-badge>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($detail->condition_returned)
                                            <x-badge variant="success">{{ $detail->condition_returned }}</x-badge>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-card>

            <!-- Fine Information -->
            @if($loan->fine)
                <x-card title="Fine Information" class="mt-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Fine Amount</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-semibold">Rp {{ number_format($loan->fine->fine_amount, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Payment Status</dt>
                            <dd class="mt-1">
                                <x-badge variant="{{ strtolower($loan->fine->payment_status) }}">{{ $loan->fine->payment_status }}</x-badge>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Reason</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $loan->fine->fine_reason }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Overdue Days</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $loan->fine->overdue_days }} days</dd>
                        </div>
                    </dl>
                </x-card>
            @endif
        </div>

        <div>
            @if($loan->status != 'Returned')
                <x-card title="Actions">
                    <form method="POST" action="{{ route('loans.return', $loan) }}" onsubmit="return confirm('Are you sure you want to return this loan?');">
                        @csrf
                        <x-button type="submit" variant="success" class="w-full">
                            Return Loan
                        </x-button>
                    </form>
                </x-card>
            @endif
        </div>
    </div>
@endsection

