<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para acceder.');
        }

        $user = auth()->user();

        // Verificar si el usuario está activo
        if (!$user->is_active) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Tu cuenta está desactivada. Contacta al administrador.');
        }

        // Verificar roles específicos
        $allowedRoles = explode('|', $role);

        if (!in_array($user->role, $allowedRoles)) {
            // Redirigir según el rol del usuario
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'supervisor':
                    return redirect()->route('supervisor.dashboard');
                case 'conductor':
                    return redirect()->route('conductor.dashboard');
                default:
                    return redirect()->route('usuario.dashboard');
            }
        }

        return $next($request);
    }
}
