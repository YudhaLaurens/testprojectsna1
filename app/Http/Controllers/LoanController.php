<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Member;
use App\Models\Staff;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index()
    {
        $loans = DB::table('v_active_loans')
            ->orderBy('loan_date', 'desc')
            ->paginate(15);

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $members = Member::where('status', 'Active')->orderBy('full_name')->get();
        $staff = Staff::where('status', 'Active')->orderBy('full_name')->get();
        
        // Get available books (stock_available > 0)
        $books = DB::table('v_books_complete')
            ->where('stock_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('loans.create', compact('members', 'staff', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,member_id',
            'staff_id' => 'nullable|exists:staff,staff_id',
            'loan_date' => 'required|date',
            'due_date' => 'required|date|after:loan_date',
            'books' => 'required|array|min:1',
            'books.*' => 'exists:books,book_id',
        ]);

        DB::beginTransaction();
        try {
            // Generate loan code
            $loanCode = 'LN-' . date('Y') . '-' . str_pad(Loan::max('loan_id') + 1, 3, '0', STR_PAD_LEFT);

            // Create loan
            $loan = Loan::create([
                'loan_code' => $loanCode,
                'member_id' => $validated['member_id'],
                'staff_id' => $validated['staff_id'] ?? 1, // Default to first staff if not provided
                'loan_date' => $validated['loan_date'],
                'due_date' => $validated['due_date'],
                'status' => 'Borrowed',
            ]);

            // Create loan details and decrease stock
            foreach ($validated['books'] as $bookId) {
                DB::table('loan_details')->insert([
                    'loan_id' => $loan->loan_id,
                    'book_id' => $bookId,
                    'condition_borrowed' => 'Good',
                ]);

                // Decrease stock_available
                Book::where('book_id', $bookId)->decrement('stock_available');
            }

            DB::commit();

            return redirect()->route('loans.index')->with('success', 'Loan created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to create loan: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Loan $loan)
    {
        $loan->load(['member', 'staff', 'loanDetails.book', 'fine']);

        // Calculate days overdue if applicable
        $daysOverdue = 0;
        if ($loan->status == 'Overdue' && $loan->due_date < Carbon::now()) {
            $daysOverdue = Carbon::now()->diffInDays($loan->due_date);
        }

        return view('loans.show', compact('loan', 'daysOverdue'));
    }

    public function return(Loan $loan)
    {
        if ($loan->status == 'Returned') {
            return redirect()->route('loans.show', $loan)->with('error', 'Loan already returned.');
        }

        DB::beginTransaction();
        try {
            // Update loan
            $loan->update([
                'return_date' => Carbon::now(),
                'status' => 'Returned',
            ]);

            // Increase stock_available for each book
            foreach ($loan->loanDetails as $detail) {
                Book::where('book_id', $detail->book_id)->increment('stock_available');
            }

            // If overdue, generate fine using stored procedure
            if ($loan->status == 'Overdue' || $loan->due_date < Carbon::now()) {
                DB::statement('CALL calculate_overdue_fines()');
            }

            DB::commit();

            return redirect()->route('loans.show', $loan)->with('success', 'Loan returned successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('loans.show', $loan)->with('error', 'Failed to return loan: ' . $e->getMessage());
        }
    }
}

