<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MemberRegisterController extends Controller
{
    public function showForm()
    {
        return view('member.auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email|unique:members,email',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Buat user dengan role member
        $user = User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
            'role'      => 'member',
            'is_active' => true,
        ]);

        // Buat data member yang terhubung
        $memberCode = $this->generateMemberCode();
        Member::create([
            'user_id'     => $user->id,
            'member_code' => $memberCode,
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'phone'       => $validated['phone'] ?? null,
            'address'     => $validated['address'] ?? null,
            'joined_at'   => Carbon::today(),
            'status'      => 'active',
        ]);

        Auth::login($user);

        return redirect()->route('member.dashboard')
            ->with('success', "Selamat datang, {$user->name}! Akun anggota Anda berhasil dibuat.");
    }

    private function generateMemberCode(): string
    {
        $year = Carbon::now()->format('Y');
        $last = Member::whereYear('created_at', $year)->count() + 1;
        return 'MBR-' . $year . '-' . str_pad($last, 4, '0', STR_PAD_LEFT);
    }
}
