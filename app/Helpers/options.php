<?php

use App\Models\Option;

if (!function_exists('get_option')) {
    function get_option($option_key, $default = null)
    {
        $option = Option::where('key', $option_key)->first();
        if (!$option) {
            return $default;
        }

        if ($option->value === null || $option->value === '') {
            return $default;
        }

        return maybe_json_decode($option->value);
    }
}

if (!function_exists('get_options_by_prefix')) {
    function get_options_by_prefix($prefix, $prefix2 = null)
    {
        return Option::where(function ($query) use ($prefix, $prefix2) {
            $query->where('key', 'like', $prefix . '%');
            if ($prefix2) {
                $query->orWhere('key', 'like', $prefix2 . '%');
            }
        })
            ->pluck('value', 'key')
            ->map(fn($value) => maybe_json_decode($value));
    }
}

if (!function_exists('update_option')) {
    function update_option($option_key, $value)
    {
        $checkCurrent = array('key' => $option_key);
        $data = array('value' => maybe_json_encode($value));
        return Option::updateOrCreate($checkCurrent, $data);
    }
}

if (!function_exists('maybe_json_encode')) {
    function maybe_json_encode($value)
    {
        if (is_array($value) || is_object($value)) {
            return json_encode($value);
        }
        return $value;
    }
}

if (!function_exists('maybe_json_decode')) {
    function maybe_json_decode($value)
    {
        $decoded_value = json_decode($value, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded_value;
        }

        return $value;
    }
}

if (!function_exists('is_json')) {
    function is_json($value)
    {
        json_decode($value);
        return json_last_error() === JSON_ERROR_NONE;
    }
}
