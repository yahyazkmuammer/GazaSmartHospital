<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // لو مش Admin
        if ($user->role !== 'admin') {
            // لو Doctor → يحوّله Doctor Dashboard
            if ($user->role === 'doctor') {
                return redirect()->route('doctor.dashboard');
            }
            // أي دور ثاني → login
            return redirect()->route('login');
        }

        // إذا Admin ✔️
        return $next($request);
    }
}
