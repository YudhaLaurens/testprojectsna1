@extends('layouts.app')

@section('title', $book->title)
@section('page-title', $book->title)

@section('content')
    <div class="mb-6">
        <x-button href="{{ route('books.index') }}" variant="secondary" size="sm">← Back to Books</x-button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <x-card title="Book Details">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">ISBN</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $book->isbn ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Title</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $book->title }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Category</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $book->category->category_name ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Publisher</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $book->publisher->publisher_name ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Publication Year</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $book->publication_year ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Pages</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $book->pages ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Language</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $book->language }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Stock</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <span class="font-semibold">{{ $book->stock_available }}</span> available / 
                            <span>{{ $book->stock_total }}</span> total
                        </dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Authors</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ $book->authors->pluck('author_name')->join(', ') }}
                        </dd>
                    </div>
                    @if($book->description)
                        <div class="md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Description</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $book->description }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="mt-6 flex space-x-3">
                    <x-button href="{{ route('books.edit', $book) }}" variant="primary">Edit Book</x-button>
                </div>
            </x-card>

            <!-- Loan History -->
            <x-card title="Loan History" class="mt-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan Code</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Member</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loan Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($loanHistory as $loan)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $loan->loan_code }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ $loan->full_name }} ({{ $loan->member_code }})</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ \Carbon\Carbon::parse($loan->loan_date)->format('d M Y') }}</td>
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
        </div>
    </div>
@endsection

