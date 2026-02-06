<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('v_member_statistics')
            ->join('members', 'v_member_statistics.member_id', '=', 'members.member_id')
            ->select('v_member_statistics.*', 'members.status');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('v_member_statistics.full_name', 'like', "%{$search}%")
                  ->orWhere('v_member_statistics.member_code', 'like', "%{$search}%");
            });
        }

        // Filter by member type
        if ($request->filled('member_type')) {
            $query->where('v_member_statistics.member_type', $request->member_type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('members.status', $request->status);
        }

        $members = $query->paginate(15);

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_code' => 'required|string|max:20|unique:members,member_code',
            'full_name' => 'required|string|max:150',
            'email' => 'nullable|email|max:100|unique:members,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:L,P',
            'member_type' => 'required|in:Student,Teacher,Public',
            'join_date' => 'required|date',
            'expired_date' => 'nullable|date|after:join_date',
            'status' => 'required|in:Active,Inactive,Suspended',
        ]);

        Member::create($validated);

        return redirect()->route('members.index')->with('success', 'Member created successfully.');
    }

    public function show(Member $member)
    {
        // Get loan history
        $loanHistory = $member->loans()
            ->orderBy('loan_date', 'desc')
            ->get();

        // Get fines
        $fines = $member->fines()
            ->with('loan')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('members.show', compact('member', 'loanHistory', 'fines'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'member_code' => 'required|string|max:20|unique:members,member_code,' . $member->member_id . ',member_id',
            'full_name' => 'required|string|max:150',
            'email' => 'nullable|email|max:100|unique:members,email,' . $member->member_id . ',member_id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:L,P',
            'member_type' => 'required|in:Student,Teacher,Public',
            'join_date' => 'required|date',
            'expired_date' => 'nullable|date|after:join_date',
            'status' => 'required|in:Active,Inactive,Suspended',
        ]);

        $member->update($validated);

        return redirect()->route('members.index')->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        // Check for active loans
        $activeLoans = $member->loans()
            ->whereIn('status', ['Borrowed', 'Overdue'])
            ->exists();

        if ($activeLoans) {
            return redirect()->route('members.index')->with('error', 'Cannot delete member with active loans.');
        }

        $member->delete();

        return redirect()->route('members.index')->with('success', 'Member deleted successfully.');
    }
}

