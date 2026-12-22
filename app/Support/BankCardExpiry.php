<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class BankCardExpiry
{
    /**
     * Normalize user input to MM/YY. Accepts MM/YY, MMYY, or a stored date.
     */
    public static function normalize(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof CarbonInterface) {
            return $value->format('m/y');
        }

        $raw = trim((string) $value);

        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $raw)) {
            return Carbon::parse($raw)->format('m/y');
        }

        $digits = preg_replace('/\D/', '', $raw) ?? '';

        if (strlen($digits) === 4) {
            return substr($digits, 0, 2).'/'.substr($digits, 2, 2);
        }

        if (preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $raw)) {
            return $raw;
        }

        return $raw;
    }

    public static function isValidFormat(?string $value): bool
    {
        $normalized = self::normalize($value);

        return is_string($normalized) && (bool) preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $normalized);
    }

    public static function isExpired(?string $value): bool
    {
        $normalized = self::normalize($value);

        if (! self::isValidFormat($normalized)) {
            return false;
        }

        [$month, $year] = array_map('intval', explode('/', $normalized));
        $expiresAt = Carbon::createFromDate(2000 + $year, $month, 1)->endOfMonth()->startOfDay();

        return $expiresAt->lt(now()->startOfDay());
    }

    /**
     * Store as the last day of the expiry month (card remains valid through that month).
     */
    public static function toStoredDate(?string $value): ?string
    {
        $normalized = self::normalize($value);

        if (! self::isValidFormat($normalized)) {
            return null;
        }

        [$month, $year] = array_map('intval', explode('/', $normalized));

        return Carbon::createFromDate(2000 + $year, $month, 1)->endOfMonth()->toDateString();
    }
}
