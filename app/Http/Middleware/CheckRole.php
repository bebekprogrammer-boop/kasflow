<?php
// app/Http/Middleware/CheckRole.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Check role
        if ($user->role !== $role) {
            // Jika ingin redirect ke halaman berdasarkan role
            if ($user->role === 'bos') {
                return redirect()->route('dashboard.bos');
            } else {
                return redirect()->route('dashboard.karyawan');
            }

            // Atau tampilkan error 403
            // abort(403, 'Access denied');
        }

        return $next($request);
    }
}
