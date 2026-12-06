<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TrimStrings as Middleware;

class TrimStrings extends Middleware
{
    /**
     * The names of the attributes that should not be trimmed.
     *
     * @param  ?string  $key
     * @return bool
     */
    protected function shouldTrim(?string $key): bool
    {
        return ! in_array($key, ['password', 'password_confirmation']);
    }
}
