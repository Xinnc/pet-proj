<?php

namespace App\Http\Middleware;

use App\Exceptions\ApiException;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if($request->expectsJson() || $request->is('api/*')) {
            throw new ApiException(
                401,
                'Требуется авторизация',
                ['auth' => ['Отсутствует действительный токен доступа']]
            );
        }

        return route('login');
    }
}
