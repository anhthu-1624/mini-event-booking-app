<?php

namespace App\Support;

class Env
{
    public static function get(string $key, mixed $default = null): mixed
{
    // Kiểm tra trong $_ENV, nếu không có thì check $_SERVER, vẫn không có thì lấy $default
    if (array_key_exists($key, $_ENV)) {
        return $_ENV[$key];
    }
    if (array_key_exists($key, $_SERVER)) {
        return $_SERVER[$key];
    }
    return $default;
}

    public static function bool(string $key, bool $default = false): bool
{
    $value = self::get($key);
    if ($value === null) return $default;
    
    // Ép kiểu chuẩn: các giá trị này sẽ thành false
    if (in_array(strtolower((string)$value), ['false', '0', 'off', 'no'])) {
        return false;
    }
    return filter_var($value, FILTER_VALIDATE_BOOLEAN);
}

    public static function int(string $key, int $default = 0): int
    {
        return (int) self::get($key, $default);
    }
}