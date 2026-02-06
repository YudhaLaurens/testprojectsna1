<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Member;
use App\Models\Book;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['member', 'book']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('reservation_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('reservation_date', '<=', $request->date_to);
        }

        $reservations = $query->orderBy('reservation_date', 'desc')->paginate(15);

        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $members = Member::where('status', 'Active')->orderBy('full_name')->get();
        $books = Book::orderBy('title')->get();

        return view('reservations.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,member_id',
            'book_id' => 'required|exists:books,book_id',
            'reservation_date' => 'required|date',
            'expiry_date' => 'required|date|after:reservation_date',
            'status' => 'required|in:Pending,Ready,Collected,Cancelled,Expired',
            'notes' => 'nullable|string|max:500',
        ]);

        Reservation::create($validated);

        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully.');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['member', 'book']);

        return view('reservations.show', compact('reservation'));
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Ready,Collected,Cancelled,Expired',
        ]);

        $reservation->update(['status' => $validated['status']]);

        return redirect()->route('reservations.index')->with('success', 'Reservation status updated successfully.');
    }
}
