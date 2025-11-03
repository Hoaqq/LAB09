<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // TÔI ĐÃ THÊM CODE BÀI 08 VÀO ĐÂY
        'webhook/*', // Miễn CSRF cho mọi route bắt đầu bằng /webhook/
    ];
}