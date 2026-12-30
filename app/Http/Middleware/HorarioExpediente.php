<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HorarioExpediente
{
    public function handle(Request $request, Closure $next): Response
    {
        $hora = now()->hour;
        if ($hora < 9 || $hora >= 18) {
            return redirect()->route('contactos.pagina');
        }

        return $next($request);
    }
}
