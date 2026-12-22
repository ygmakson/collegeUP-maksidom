<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Пропускает только пользователя с нужной ролью: ->middleware(Role::class . ':admin')
class Role
{
    public function handle(Request $request, Closure $next, string $role)
    {
        abort_unless($request->user() && $request->user()->role === $role, 403, 'Доступ запрещён');
        return $next($request);
    }
}
