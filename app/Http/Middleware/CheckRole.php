<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;       
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        if (! in_array($user->role, $roles)) {
            Log::warning('Unauthorized access attempt', [   // ← ganti \Log:: → Log::
                'user_id'        => $user->id,
                'user_role'      => $user->role,
                'required_roles' => $roles,
                'url'            => $request->fullUrl(),
                'ip'             => $request->ip(),
            ]);

            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}