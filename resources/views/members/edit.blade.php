@extends('layouts.app')

@section('title', 'Edit Member')
@section('page-title', 'Edit Member')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <x-button href="{{ route('members.index') }}" variant="secondary" size="sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Members
            </x-button>
        </div>

        <x-card>
            <form method="POST" action="{{ route('members.update', $member) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-form-input label="Member Code" name="member_code" required>
                        <input 
                            type="text" 
                            name="member_code" 
                            id="member_code"
                            value="{{ old('member_code', $member->member_code) }}"
                            required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('member_code') border-red-500 @enderror"
                        >
                    </x-form-input>

                    <x-form-input label="Full Name" name="full_name" required>
                        <input 
                            type="text" 
                            name="full_name" 
                            id="full_name"
                            value="{{ old('full_name', $member->full_name) }}"
                            required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('full_name') border-red-500 @enderror"
                        >
                    </x-form-input>

                    <x-form-input label="Email" name="email">
                        <input 
                            type="email" 
                            name="email" 
                            id="email"
                            value="{{ old('email', $member->email) }}"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('email') border-red-500 @enderror"
                        >
                    </x-form-input>

                    <x-form-input label="Phone" name="phone">
                        <input 
                            type="text" 
                            name="phone" 
                            id="phone"
                            value="{{ old('phone', $member->phone) }}"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        >
                    </x-form-input>

                    <x-form-input label="Address" name="address">
                        <textarea 
                            name="address" 
                            id="address"
                            rows="3"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none"
                        >{{ old('address', $member->address) }}</textarea>
                    </x-form-input>

                    <x-form-input label="Date of Birth" name="date_of_birth">
                        <input 
                            type="date" 
                            name="date_of_birth" 
                            id="date_of_birth"
                            value="{{ old('date_of_birth', $member->date_of_birth?->format('Y-m-d')) }}"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        >
                    </x-form-input>

                    <x-form-input label="Gender" name="gender" required>
                        <select 
                            name="gender" 
                            id="gender"
                            required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('gender') border-red-500 @enderror"
                        >
                            <option value="L" {{ old('gender', $member->gender) == 'L' ? 'selected' : '' }}>Male</option>
                            <option value="P" {{ old('gender', $member->gender) == 'P' ? 'selected' : '' }}>Female</option>
                        </select>
                    </x-form-input>

                    <x-form-input label="Member Type" name="member_type" required>
                        <select 
                            name="member_type" 
                            id="member_type"
                            required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('member_type') border-red-500 @enderror"
                        >
                            <option value="Student" {{ old('member_type', $member->member_type) == 'Student' ? 'selected' : '' }}>Student</option>
                            <option value="Teacher" {{ old('member_type', $member->member_type) == 'Teacher' ? 'selected' : '' }}>Teacher</option>
                            <option value="Public" {{ old('member_type', $member->member_type) == 'Public' ? 'selected' : '' }}>Public</option>
                        </select>
                    </x-form-input>

                    <x-form-input label="Join Date" name="join_date" required>
                        <input 
                            type="date" 
                            name="join_date" 
                            id="join_date"
                            value="{{ old('join_date', $member->join_date->format('Y-m-d')) }}"
                            required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('join_date') border-red-500 @enderror"
                        >
                    </x-form-input>

                    <x-form-input label="Expired Date" name="expired_date">
                        <input 
                            type="date" 
                            name="expired_date" 
                            id="expired_date"
                            value="{{ old('expired_date', $member->expired_date?->format('Y-m-d')) }}"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('expired_date') border-red-500 @enderror"
                        >
                    </x-form-input>

                    <x-form-input label="Status" name="status" required>
                        <select 
                            name="status" 
                            id="status"
                            required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('status') border-red-500 @enderror"
                        >
                            <option value="Active" {{ old('status', $member->status) == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ old('status', $member->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="Suspended" {{ old('status', $member->status) == 'Suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </x-form-input>
                </div>

                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <x-button type="button" variant="secondary" href="{{ route('members.index') }}">Cancel</x-button>
                    <x-button type="submit" variant="primary">Update Member</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
