<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // لو مش دكتور
        if ($user->role !== 'doctor') {
            // لو Admin → يحوّله Admin Dashboard
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            // أي دور ثاني → login
            return redirect()->route('login');
        }

        // إذا Doctor ✔️
        return $next($request);
    }
}
