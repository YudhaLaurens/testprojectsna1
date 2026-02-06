@extends('layouts.app')

@section('title', 'Edit Book')
@section('page-title', 'Edit Book')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="mb-6">
            <x-button href="{{ route('books.index') }}" variant="secondary" size="sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Books
            </x-button>
        </div>

        <x-card>
            <form method="POST" action="{{ route('books.update', $book) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-form-input label="ISBN" name="isbn">
                        <input 
                            type="text" 
                            name="isbn" 
                            id="isbn"
                            value="{{ old('isbn', $book->isbn) }}"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('isbn') border-red-500 @enderror"
                        >
                    </x-form-input>

                    <x-form-input label="Title" name="title" required>
                        <input 
                            type="text" 
                            name="title" 
                            id="title"
                            value="{{ old('title', $book->title) }}"
                            required
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('title') border-red-500 @enderror"
                        >
                    </x-form-input>

                    <x-form-input label="Category" name="category_id">
                        <select 
                            name="category_id" 
                            id="category_id"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        >
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->category_id }}" {{ old('category_id', $book->category_id) == $category->category_id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </x-form-input>

                    <x-form-input label="Publisher" name="publisher_id">
                        <select 
                            name="publisher_id" 
                            id="publisher_id"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        >
                            <option value="">Select Publisher</option>
                            @foreach($publishers as $publisher)
                                <option value="{{ $publisher->publisher_id }}" {{ old('publisher_id', $book->publisher_id) == $publisher->publisher_id ? 'selected' : '' }}>
                                    {{ $publisher->publisher_name }}
                                </option>
                            @endforeach
                        </select>
                    </x-form-input>

                    <x-form-input label="Publication Year" name="publication_year">
                        <input 
                            type="number" 
                            name="publication_year" 
                            id="publication_year"
                            value="{{ old('publication_year', $book->publication_year) }}"
                            min="1000"
                            max="{{ date('Y') }}"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        >
                    </x-form-input>

                    <x-form-input label="Pages" name="pages">
                        <input 
                            type="number" 
                            name="pages" 
                            id="pages"
                            value="{{ old('pages', $book->pages) }}"
                            min="1"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        >
                    </x-form-input>

                    <x-form-input label="Language" name="language">
                        <select 
                            name="language" 
                            id="language"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        >
                            <option value="Indonesian" {{ old('language', $book->language) == 'Indonesian' ? 'selected' : '' }}>Indonesian</option>
                            <option value="English" {{ old('language', $book->language) == 'English' ? 'selected' : '' }}>English</option>
                        </select>
                    </x-form-input>

                    <x-form-input label="Stock Total" name="stock_total" required>
                        <input 
                            type="number" 
                            name="stock_total" 
                            id="stock_total"
                            value="{{ old('stock_total', $book->stock_total) }}"
                            required
                            min="0"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('stock_total') border-red-500 @enderror"
                        >
                    </x-form-input>

                    <x-form-input label="Authors" name="authors" required help="Hold Ctrl (Windows) or Cmd (Mac) to select multiple authors">
                        <select 
                            name="authors[]" 
                            id="authors"
                            multiple
                            required
                            size="5"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('authors') border-red-500 @enderror"
                        >
                            @foreach($authors as $author)
                                <option value="{{ $author->author_id }}" {{ in_array($author->author_id, old('authors', $book->authors->pluck('author_id')->toArray())) ? 'selected' : '' }}>
                                    {{ $author->author_name }}
                                </option>
                            @endforeach
                        </select>
                    </x-form-input>

                    <x-form-input label="Description" name="description">
                        <textarea 
                            name="description" 
                            id="description"
                            rows="4"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none"
                        >{{ old('description', $book->description) }}</textarea>
                    </x-form-input>
                </div>

                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <x-button type="button" variant="secondary" href="{{ route('books.index') }}">Cancel</x-button>
                    <x-button type="submit" variant="primary">Update Book</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection
