<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use App\Models\Fine;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Dashboard metrics
        $totalBooks = Book::count();
        $totalMembers = Member::where('status', 'Active')->count();
        $totalActiveLoans = Loan::whereIn('status', ['Borrowed', 'Overdue'])->count();
        $totalOverdueLoans = Loan::where('status', 'Overdue')->count();
        $totalUnpaidFines = Fine::where('payment_status', 'Unpaid')->sum('fine_amount');

        // Top 5 most borrowed books
        $topBooks = DB::table('loan_details')
            ->join('books', 'loan_details.book_id', '=', 'books.book_id')
            ->select('books.title', DB::raw('COUNT(*) as borrow_count'))
            ->groupBy('books.book_id', 'books.title')
            ->orderBy('borrow_count', 'desc')
            ->limit(5)
            ->get();

        // Active loans using view
        $activeLoans = DB::table('v_active_loans')
            ->orderBy('loan_date', 'desc')
            ->limit(10)
            ->get();

        // Recent reservations
        $recentReservations = Reservation::with(['member', 'book'])
            ->orderBy('reservation_date', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalBooks',
            'totalMembers',
            'totalActiveLoans',
            'totalOverdueLoans',
            'totalUnpaidFines',
            'topBooks',
            'activeLoans',
            'recentReservations'
        ));
    }
}

