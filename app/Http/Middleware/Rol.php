<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Autorización: solo deja pasar al rol indicado (trabajador o contratista). */
class Rol
{
    public function handle(Request $request, Closure $next, string $rol)
    {
        abort_unless($request->user()?->rol === $rol, 403, 'No tienes permiso para esta sección.');

        return $next($request);
    }
}
