<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi rute untuk peran tertentu, contoh: ->middleware('peran:admin').
 * Dipasang setelah middleware 'auth', jadi user di sini pasti sudah login.
 */
class CekPeran
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        abort_unless(in_array($request->user()?->role, $peran, true), 403);

        return $next($request);
    }
}
