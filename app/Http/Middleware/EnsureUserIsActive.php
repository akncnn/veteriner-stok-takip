<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Bunu eklemeyi unutma

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next)
    {
        // Auth Facade kullanarak Intelephense hatalarını gideriyoruz
        if (Auth::check() && !Auth::user()->is_active) {
            Auth::logout();
            
            // Oturumu sonlandırıp mesajla yönlendiriyoruz
            return redirect()->route('login')->with('error', 'Hesabınız henüz yönetici tarafından onaylanmamış.');
        }

        return $next($request);
    }
}