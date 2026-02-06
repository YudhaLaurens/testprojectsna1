<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FineController extends Controller
{
    public function index(Request $request)
    {
        $query = Fine::with(['member', 'loan']);

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }

        $fines = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('fines.index', compact('fines'));
    }

    public function markAsPaid(Fine $fine)
    {
        $fine->update([
            'payment_status' => 'Paid',
            'payment_date' => Carbon::now(),
        ]);

        return redirect()->route('fines.index')->with('success', 'Fine marked as paid.');
    }

    public function waive(Fine $fine)
    {
        $fine->update([
            'payment_status' => 'Waived',
        ]);

        return redirect()->route('fines.index')->with('success', 'Fine waived.');
    }

    public function generateOverdueFines()
    {
        try {
            DB::statement('CALL calculate_overdue_fines()');
            return redirect()->route('fines.index')->with('success', 'Overdue fines generated successfully.');
        } catch (\Exception $e) {
            return redirect()->route('fines.index')->with('error', 'Failed to generate fines: ' . $e->getMessage());
        }
    }
}

