<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password tidak sesuai.']);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(): View
    {
        $kecamatans = [
            'Pamekasan', 'Pademawu', 'Galis', 'Larangan', 'Tlanakan',
            'Proppo', 'Palengaan', 'Pegantenan', 'Kadur', 'Pakong',
            'Waru', 'Batumarmar', 'Pasean',
        ];

        return view('auth.register', [
            'roles' => User::PUBLIC_ROLES,
            'kecamatans' => $kecamatans,
        ]);
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->string('name')->trim()->toString(),
                'email' => $request->string('email')->lower()->trim()->toString(),
                'phone' => $request->string('phone')->trim()->toString(),
                'password' => Hash::make($request->string('password')->toString()),
                'role' => $request->string('role')->toString(),
                'can_sell' => $request->string('role')->toString() === User::ROLE_PETANI,
                'verification_status' => 'pending',
            ]);

            $user->profile()->create([
                'business_name' => $request->string('business_name')->trim()->toString() ?: $user->name,
                'whatsapp_number' => $user->phone,
                'kecamatan' => $request->string('kecamatan')->toString(),
                'kabupaten' => 'Kabupaten Pamekasan',
                'address' => $request->string('address')->trim()->toString(),
            ]);

            return $user;
        });

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Registrasi berhasil! Akun Anda terdaftar sebagai ' . $user->roleLabel() . ' dan menunggu verifikasi Admin.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari sistem.');
    }
}
