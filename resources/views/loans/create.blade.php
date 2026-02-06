@extends('layouts.app')

@section('title', 'New Loan')
@section('page-title', 'New Loan')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <x-button href="{{ route('loans.index') }}" variant="secondary" size="sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Loans
            </x-button>
        </div>

        <x-card>
            <form method="POST" action="{{ route('loans.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-form-input label="Member" name="member_id" required>
                        <select 
                            name="member_id" 
                            id="member_id"
                            required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('member_id') border-red-500 @enderror"
                        >
                            <option value="">Select Member</option>
                            @foreach($members as $member)
                                <option value="{{ $member->member_id }}" {{ old('member_id') == $member->member_id ? 'selected' : '' }}>
                                    {{ $member->member_code }} - {{ $member->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </x-form-input>

                    <x-form-input label="Staff" name="staff_id">
                        <select 
                            name="staff_id" 
                            id="staff_id"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        >
                            <option value="">Select Staff</option>
                            @foreach($staff as $s)
                                <option value="{{ $s->staff_id }}" {{ old('staff_id') == $s->staff_id ? 'selected' : '' }}>
                                    {{ $s->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </x-form-input>

                    <x-form-input label="Loan Date" name="loan_date" required>
                        <input 
                            type="date" 
                            name="loan_date" 
                            id="loan_date"
                            value="{{ old('loan_date', date('Y-m-d')) }}"
                            required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('loan_date') border-red-500 @enderror"
                        >
                    </x-form-input>

                    <x-form-input label="Due Date" name="due_date" required>
                        <input 
                            type="date" 
                            name="due_date" 
                            id="due_date"
                            value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}"
                            required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('due_date') border-red-500 @enderror"
                        >
                    </x-form-input>

                    <x-form-input label="Books" name="books" required help="Hold Ctrl (Windows) or Cmd (Mac) to select multiple books">
                        <select 
                            name="books[]" 
                            id="books"
                            multiple
                            required
                            size="8"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('books') border-red-500 @enderror"
                        >
                            @foreach($books as $book)
                                <option value="{{ $book->book_id }}" {{ in_array($book->book_id, old('books', [])) ? 'selected' : '' }}>
                                    {{ $book->title }} (Available: {{ $book->stock_available }})
                                </option>
                            @endforeach
                        </select>
                    </x-form-input>
                </div>

                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <x-button type="button" variant="secondary" href="{{ route('loans.index') }}">Cancel</x-button>
                    <x-button type="submit" variant="primary">Create Loan</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
