<?php

namespace App\Http\Middleware\Backend;

use App\Services\ModuleManager;
use Closure;
use Illuminate\Http\Request;

class ModuleIsActiveMiddleware
{
    public function __construct(private readonly ModuleManager $moduleManager) {}

    public function handle(Request $request, Closure $next, string $slug)
    {
        if (!$this->moduleManager->isActive($slug)) {
            abort(404);
        }

        return $next($request);
    }
}

