<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('checkPermission')) {
    function checkPermission($permission)
    {
        if (!Auth::user() || !Auth::user()->hasPermission($permission)) {
            abort(403, 'Unauthorized.');
        }
    }
}
