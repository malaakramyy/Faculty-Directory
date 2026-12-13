<?php
/** Simple input validation helpers (the "Validatable" part of the design). */
class Validator
{
    public static function clean($value): string
    {
        return trim((string) $value);
    }

    public static function required(string $value): bool
    {
        return $value !== '';
    }

    public static function maxLength(string $value, int $max): bool
    {
        // counts characters (works for Arabic too) without needing the mbstring extension
        return (int) preg_match_all('/./us', $value) <= $max;
    }

    public static function email(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function phone(string $value): bool
    {
        return $value === '' || preg_match('/^[0-9+\-\s()]{5,30}$/', $value) === 1;
    }

    public static function url(string $value): bool
    {
        return $value === '' || filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    /** Positive integer from user input, or 0 when invalid. */
    public static function id($value): int
    {
        return (is_numeric($value) && (int) $value > 0) ? (int) $value : 0;
    }
}
