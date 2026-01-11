<?php
use App\Models\Content;

if (!function_exists('cms')) {
    function cms($key, $default = '')
    {
        return Content::where('key', $key)->value('value') ?? $default;
    }
}