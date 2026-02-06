<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('v_books_complete');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhere('authors', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_name', $request->category_id);
        }

        // Filter by language
        if ($request->filled('language')) {
            $query->where('language', $request->language);
        }

        $books = $query->paginate(15);
        $categories = Category::all();

        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $publishers = Publisher::all();
        $authors = Author::all();

        return view('books.create', compact('categories', 'publishers', 'authors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'isbn' => 'nullable|string|max:20|unique:books,isbn',
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,category_id',
            'publisher_id' => 'nullable|exists:publishers,publisher_id',
            'publication_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'pages' => 'nullable|integer|min:1',
            'language' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'stock_total' => 'required|integer|min:0',
            'authors' => 'required|array|min:1',
            'authors.*' => 'exists:authors,author_id',
        ]);

        $book = Book::create([
            'isbn' => $validated['isbn'],
            'title' => $validated['title'],
            'category_id' => $validated['category_id'] ?? null,
            'publisher_id' => $validated['publisher_id'] ?? null,
            'publication_year' => $validated['publication_year'] ?? null,
            'pages' => $validated['pages'] ?? null,
            'language' => $validated['language'] ?? 'Indonesian',
            'description' => $validated['description'] ?? null,
            'stock_total' => $validated['stock_total'],
            'stock_available' => $validated['stock_total'],
        ]);

        // Attach authors
        $book->authors()->attach($validated['authors']);

        return redirect()->route('books.index')->with('success', 'Book created successfully.');
    }

    public function show(Book $book)
    {
        $book->load(['category', 'publisher', 'authors']);
        
        // Loan history for this book
        $loanHistory = DB::table('loan_details')
            ->join('loans', 'loan_details.loan_id', '=', 'loans.loan_id')
            ->join('members', 'loans.member_id', '=', 'members.member_id')
            ->where('loan_details.book_id', $book->book_id)
            ->select('loans.*', 'members.full_name', 'members.member_code')
            ->orderBy('loans.loan_date', 'desc')
            ->limit(10)
            ->get();

        return view('books.show', compact('book', 'loanHistory'));
    }

    public function edit(Book $book)
    {
        $book->load('authors');
        $categories = Category::all();
        $publishers = Publisher::all();
        $authors = Author::all();

        return view('books.edit', compact('book', 'categories', 'publishers', 'authors'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'isbn' => 'nullable|string|max:20|unique:books,isbn,' . $book->book_id . ',book_id',
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,category_id',
            'publisher_id' => 'nullable|exists:publishers,publisher_id',
            'publication_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'pages' => 'nullable|integer|min:1',
            'language' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'stock_total' => 'required|integer|min:0',
            'authors' => 'required|array|min:1',
            'authors.*' => 'exists:authors,author_id',
        ]);

        // Calculate new stock_available
        $currentLoaned = $book->stock_total - $book->stock_available;
        $newStockAvailable = max(0, $validated['stock_total'] - $currentLoaned);

        $book->update([
            'isbn' => $validated['isbn'],
            'title' => $validated['title'],
            'category_id' => $validated['category_id'] ?? null,
            'publisher_id' => $validated['publisher_id'] ?? null,
            'publication_year' => $validated['publication_year'] ?? null,
            'pages' => $validated['pages'] ?? null,
            'language' => $validated['language'] ?? 'Indonesian',
            'description' => $validated['description'] ?? null,
            'stock_total' => $validated['stock_total'],
            'stock_available' => $newStockAvailable,
        ]);

        // Sync authors
        $book->authors()->sync($validated['authors']);

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        // Check if book is currently loaned
        $activeLoans = DB::table('loan_details')
            ->join('loans', 'loan_details.loan_id', '=', 'loans.loan_id')
            ->where('loan_details.book_id', $book->book_id)
            ->whereIn('loans.status', ['Borrowed', 'Overdue'])
            ->exists();

        if ($activeLoans) {
            return redirect()->route('books.index')->with('error', 'Cannot delete book with active loans.');
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}

