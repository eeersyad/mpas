<?php

namespace App\Http\Middleware;

use App\Support\Akses;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Contoh: ->middleware('akses:bangunan.lihat') atau 'akses:laporan.*'.
 * Beberapa kebenaran = mana-mana satu mencukupi.
 */
class AksesMiddleware
{
    public function handle(Request $request, Closure $next, string ...$kebenaran): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        foreach ($kebenaran as $kunci) {
            if (Akses::boleh($user, $kunci)) {
                return $next($request);
            }
        }

        return response()->view('ralat.terhad', [], 403);
    }
}
