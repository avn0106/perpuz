<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function __construct()
    {
        // Hanya admin yang bisa akses
        if (Auth::check() && Auth::user()->role !== 'admin') {
            abort(403);
        }
    }

    public function index(Request $request)
    {
        $query = User::whereIn('role', ['admin', 'staff']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) =>
                $q->where('name', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%")
            );
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $staff = $query->latest()->paginate(10)->withQueryString();

        $totalAdmin = User::where('role', 'admin')->count();
        $totalStaff = User::where('role', 'staff')->count();
        $totalAktif = User::whereIn('role', ['admin', 'staff'])->where('is_active', true)->count();

        return view('staff.index', compact('staff', 'totalAdmin', 'totalStaff', 'totalAktif'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:8|confirmed',
            'role'      => 'required|in:admin,staff',
            'is_active' => 'boolean',
        ]);

        $validated['password']  = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', true);

        User::create($validated);

        return redirect()->route('staff.index')
            ->with('success', "Petugas \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function update(Request $request, User $user)
    {
        if (!in_array($user->role, ['admin', 'staff'])) {
            return back()->with('error', 'User ini bukan petugas.');
        }

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role'      => 'required|in:admin,staff',
            'is_active' => 'boolean',
        ]);

        // Tidak bisa ubah role/status diri sendiri
        if ($user->id === Auth::id()) {
            $validated['role']      = $user->role;
            $validated['is_active'] = true;
        } else {
            $validated['is_active'] = $request->boolean('is_active');
        }

        $user->update($validated);

        return redirect()->route('staff.index')
            ->with('success', "Data petugas \"{$user->name}\" berhasil diperbarui.");
    }

    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->route('staff.index')
            ->with('success', "Password \"{$user->name}\" berhasil direset.");
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }

        if (!in_array($user->role, ['admin', 'staff'])) {
            return back()->with('error', 'User ini bukan petugas.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('staff.index')
            ->with('success', "Petugas \"{$name}\" berhasil dihapus.");
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat mengubah status akun sendiri.');
        }

        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun \"{$user->name}\" berhasil $status.");
    }
}
