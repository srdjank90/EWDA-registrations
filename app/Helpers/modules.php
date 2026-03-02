<?php

use App\Services\ModuleManager;

if (!function_exists('module_active')) {
    function module_active(string $slug): bool
    {
        try {
            return app(ModuleManager::class)->isActive($slug);
        } catch (\Throwable $e) {
            return false;
        }
    }
}

