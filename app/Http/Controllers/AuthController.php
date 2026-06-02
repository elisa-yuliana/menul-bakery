<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\LoginHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    // login dan register untuk staff
    public function showLoginForm() {
        return view('auth.login');
    }

   public function login(Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        LoginHistory::create([
            'user_id'    => Auth::id(),
            'name'       => Auth::user()->name,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'login_at'   => now(),
        ]);

        return redirect()->intended(route('dashboard.index'));
    }

    return back()->withErrors(['email' => 'Email atau password salah.']);
}

    public function showRegisterForm() {
        return view('auth.register');
    }

   public function register(Request $request) {
    $validated = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|confirmed|min:2',
    ]);

    $validated['password'] = Hash::make($validated['password']);
    $validated['role'] = 'staff'; 

    User::create($validated);

    return redirect()->route('login')->with('success', 'Pendaftaran berhasil, silakan login.');
}

    // login dan register untuk admin
    public function showAdminLoginForm() {
        return view('auth.admin-login'); 
    }

    public function adminLogin(Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        if (Auth::user()->role === 'admin') {
            $request->session()->regenerate();

            LoginHistory::create([
                'user_id'    => Auth::id(),
                'name'       => Auth::user()->name,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'login_at'   => now(),
            ]);

            return redirect()->intended(route('dashboard.index'));
        }

        Auth::logout();
        return back()->withErrors(['email' => 'Anda tidak memiliki hak akses Admin.']);
    }

    return back()->withErrors(['email' => 'Email atau password salah.']);
}

    public function showAdminRegisterForm() {
        return view('auth.admin-register');
    }

    public function adminRegister(Request $request) {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:2',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'admin';

        User::create($validated);

        return redirect()->route('admin.login')->with('success', 'Akun admin berhasil dibuat. Silakan login.');
    }

    // LOGOUT
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

public function index()
{
    $users = User::all();   
    // 20 histori login terbaru 
    $histories = LoginHistory::orderBy('login_at', 'desc')->take(20)->get();

    return view('admin.kelola-staff', compact('users', 'histories'));
}

public function destroyStaff($id)
{
    $user = User::findOrFail($id);

    // Mencegah admin menghapus dirinya sendiri
    if ($user->id == Auth::id()) { 
        return back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
    }

    $user->delete();
    return back()->with('success', 'Akses staff berhasil dicabut.');
}
}