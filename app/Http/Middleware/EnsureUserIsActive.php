<?php
// app/Http/Middleware/EnsureUserIsActive.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && !$user->is_active) {
            // Разрешаем только GET-запросы (просмотр)
            if (!$request->isMethod('GET')) {
                return response()->json([
                    'message' => 'Ваш аккаунт деактивирован. Изменения запрещены.',
                ], 403);
            }
        }

        return $next($request);
    }
}