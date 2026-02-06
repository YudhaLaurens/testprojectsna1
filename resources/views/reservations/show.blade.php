@extends('layouts.app')

@section('title', 'Reservation Details')
@section('page-title', 'Reservation Details')

@section('content')
    <div class="mb-6">
        <x-button href="{{ route('reservations.index') }}" variant="secondary" size="sm">← Back to Reservations</x-button>
    </div>

    <x-card>
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm font-medium text-gray-500">Member</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $reservation->member->full_name }} ({{ $reservation->member->member_code }})</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Book</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $reservation->book->title }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Reservation Date</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $reservation->reservation_date->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Expiry Date</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $reservation->expiry_date->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd class="mt-1">
                    <x-badge variant="{{ strtolower($reservation->status) }}">{{ $reservation->status }}</x-badge>
                </dd>
            </div>
            @if($reservation->notes)
                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Notes</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $reservation->notes }}</dd>
                </div>
            @endif
        </dl>

        <div class="mt-6">
            <form method="POST" action="{{ route('reservations.update-status', $reservation) }}" class="flex items-center space-x-3">
                @csrf
                <label class="text-sm font-medium text-gray-700">Change Status:</label>
                <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="Pending" {{ $reservation->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Ready" {{ $reservation->status == 'Ready' ? 'selected' : '' }}>Ready</option>
                    <option value="Collected" {{ $reservation->status == 'Collected' ? 'selected' : '' }}>Collected</option>
                    <option value="Cancelled" {{ $reservation->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="Expired" {{ $reservation->status == 'Expired' ? 'selected' : '' }}>Expired</option>
                </select>
                <x-button type="submit" variant="primary" size="sm">Update</x-button>
            </form>
        </div>
    </x-card>
@endsection

