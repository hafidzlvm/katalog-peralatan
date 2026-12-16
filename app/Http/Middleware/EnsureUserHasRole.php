<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Batasi akses route hanya untuk user dengan role tertentu (mis. role:admin).
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        abort_unless(
            $request->user()?->role === $role,
            403,
            'Anda tidak memiliki hak akses untuk melakukan aksi ini.',
        );

        return $next($request);
    }
}
