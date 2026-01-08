<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // عرض صفحة تسجيل الدخول
    public function showLoginForm()
    {
        return view('login');
    }

    // تنفيذ تسجيل الدخول
public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        $user = Auth::user();

        // توجيه حسب الدور
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'doctor') {
            return redirect()->route('doctor.dashboard');
        }

        // إذا Patient (مستقبلاً)
        // if ($user->role === 'patient') {
        //     return redirect()->route('patient.dashboard');
        // }

        // أي دور غير معروف أو غير مصرح به
        Auth::logout();
        return back()->withErrors([
            'email' => 'Unauthorized role.',
        ]);
    }

    return back()->withErrors([
        'email' => 'Invalid login credentials.',
    ]);
}



    // تسجيل الخروج
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
