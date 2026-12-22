<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Заблокированный пользователь может только смотреть страницы (GET),
// менять данные нельзя. Исключение: обращения в поддержку и уведомления.
class NotBlocked
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if ($user && $user->is_blocked && !$request->isMethod('get')) {
            $route = (string) $request->route()->getName();
            if (!str_starts_with($route, 'tickets.') && !str_starts_with($route, 'notices.')) {
                return back()->withErrors(['blocked' => 'Ваш аккаунт заблокирован, изменять данные нельзя. Напишите в поддержку.']);
            }
        }
        return $next($request);
    }
}
