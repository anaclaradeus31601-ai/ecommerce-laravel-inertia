<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->tipo !== 'administrador') {
            // Se for requisição Inertia
            if ($request->header('X-Inertia')) {
                abort(403, 'Acesso não autorizado');
            }
            
            return redirect()->route('dashboard')
                ->with('error', 'Acesso não autorizado');
        }

        return $next($request);
    }
}