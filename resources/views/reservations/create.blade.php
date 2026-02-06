@extends('layouts.app')

@section('title', 'Create Reservation')
@section('page-title', 'Create Reservation')

@section('content')
    <div class="max-w-3xl mx-auto">
        <x-card>
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-slate-900">New Reservation</h2>
                <p class="mt-1 text-sm text-slate-500">Create a new book reservation for a member</p>
            </div>

            <form method="POST" action="{{ route('reservations.store') }}" class="space-y-6">
                @csrf

                <!-- Member Selection -->
                <div>
                    <label for="member_id" class="block text-sm font-medium text-slate-700 mb-2">
                        Member <span class="text-red-500">*</span>
                    </label>
                    <select 
                        id="member_id"
                        name="member_id" 
                        required
                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('member_id') border-red-500 @enderror"
                    >
                        <option value="">Select a member</option>
                        @foreach($members as $member)
                            <option value="{{ $member->member_id }}" {{ old('member_id') == $member->member_id ? 'selected' : '' }}>
                                {{ $member->member_code }} - {{ $member->full_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('member_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Book Selection -->
                <div>
                    <label for="book_id" class="block text-sm font-medium text-slate-700 mb-2">
                        Book <span class="text-red-500">*</span>
                    </label>
                    <select 
                        id="book_id"
                        name="book_id" 
                        required
                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('book_id') border-red-500 @enderror"
                    >
                        <option value="">Select a book</option>
                        @foreach($books as $book)
                            <option value="{{ $book->book_id }}" {{ old('book_id') == $book->book_id ? 'selected' : '' }}>
                                {{ $book->title }} ({{ $book->isbn ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                    @error('book_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Reservation Date -->
                <div>
                    <label for="reservation_date" class="block text-sm font-medium text-slate-700 mb-2">
                        Reservation Date <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="date" 
                        id="reservation_date"
                        name="reservation_date" 
                        value="{{ old('reservation_date', date('Y-m-d')) }}"
                        required
                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('reservation_date') border-red-500 @enderror"
                    >
                    @error('reservation_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Expiry Date -->
                <div>
                    <label for="expiry_date" class="block text-sm font-medium text-slate-700 mb-2">
                        Expiry Date <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="date" 
                        id="expiry_date"
                        name="expiry_date" 
                        value="{{ old('expiry_date', date('Y-m-d', strtotime('+7 days'))) }}"
                        required
                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('expiry_date') border-red-500 @enderror"
                    >
                    @error('expiry_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select 
                        id="status"
                        name="status" 
                        required
                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('status') border-red-500 @enderror"
                    >
                        <option value="Pending" {{ old('status', 'Pending') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Ready" {{ old('status') == 'Ready' ? 'selected' : '' }}>Ready</option>
                        <option value="Collected" {{ old('status') == 'Collected' ? 'selected' : '' }}>Collected</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-slate-700 mb-2">
                        Notes
                    </label>
                    <textarea 
                        id="notes"
                        name="notes" 
                        rows="3"
                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('notes') border-red-500 @enderror"
                        placeholder="Optional notes about this reservation..."
                    >{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                    <a 
                        href="{{ route('reservations.index') }}" 
                        class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors"
                    >
                        Cancel
                    </a>
                    <button 
                        type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors"
                    >
                        Create Reservation
                    </button>
                </div>
            </form>
        </x-card>
    </div>
@endsection

