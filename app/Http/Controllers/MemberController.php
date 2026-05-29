<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('member_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $members = $query->latest()->paginate(10)->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('members.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:members,email',
            'phone'     => 'nullable|string|max:20',
            'address'   => 'nullable|string',
            'joined_at' => 'required|date',
            'status'    => 'required|in:active,inactive',
        ]);

        $validated['member_code'] = $this->generateMemberCode();
        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(Member $member)
    {
        $member->load(['loans.book']);
        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        $this->authorizeAdmin();
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:members,email,' . $member->id,
            'phone'     => 'nullable|string|max:20',
            'address'   => 'nullable|string',
            'joined_at' => 'required|date',
            'status'    => 'required|in:active,inactive',
        ]);

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        $this->authorizeAdmin();

        if ($member->activeLoans()->exists()) {
            return back()->with('error', 'Anggota tidak dapat dihapus karena masih memiliki pinjaman aktif.');
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }

    private function authorizeAdmin(): void
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }
    }

    private function generateMemberCode(): string
    {
        $year = Carbon::now()->format('Y');
        $last = Member::whereYear('created_at', $year)->count() + 1;
        return 'MBR-' . $year . '-' . str_pad($last, 4, '0', STR_PAD_LEFT);
    }
}
