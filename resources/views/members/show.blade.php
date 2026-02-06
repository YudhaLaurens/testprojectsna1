@extends('layouts.app')

@section('title', $member->full_name)
@section('page-title', $member->full_name)

@section('content')
    <div class="mb-6">
        <x-button href="{{ route('members.index') }}" variant="secondary" size="sm">← Back to Members</x-button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <x-card title="Member Details">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Member Code</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $member->member_code }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $member->full_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $member->email ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Phone</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $member->phone ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Gender</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $member->gender == 'L' ? 'Male' : 'Female' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Member Type</dt>
                        <dd class="mt-1">
                            <x-badge variant="info">{{ $member->member_type }}</x-badge>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1">
                            <x-badge variant="{{ strtolower($member->status) }}">{{ $member->status }}</x-badge>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Join Date</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $member->join_date->format('d M Y') }}</dd>
                    </div>
                    @if($member->expired_date)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Expired Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $member->expired_date->format('d M Y') }}</dd>
                        </div>
                    @endif
                    @if($member->address)
                        <div class="md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Address</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $member->address }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="mt-6 flex space-x-3">
                    <x-button href="{{ route('members.edit', $member) }}" variant="primary">Edit Member</x-button>
                </div>
            </x-card>

            <!-- Loan History -->
            <x-card title="Loan History" class="mt-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan Code</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($loanHistory as $loan)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $loan->loan_code }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $loan->loan_date->format('d M Y') }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $loan->due_date->format('d M Y') }}</td>
                                    <td class="px-4 py-3">
                                        <x-badge variant="{{ strtolower($loan->status) }}">{{ $loan->status }}</x-badge>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-3 text-center text-sm text-gray-500">No loan history</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>

            <!-- Fines -->
            <x-card title="Fines" class="mt-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan Code</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reason</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($fines as $fine)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $fine->loan->loan_code ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($fine->fine_amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $fine->fine_reason }}</td>
                                    <td class="px-4 py-3">
                                        <x-badge variant="{{ strtolower($fine->payment_status) }}">{{ $fine->payment_status }}</x-badge>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-3 text-center text-sm text-gray-500">No fines</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>
    </div>
@endsection

