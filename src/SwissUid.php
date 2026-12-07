<?php

declare(strict_types=1);

namespace ArtConstruction\SwissUid;

use InvalidArgumentException;

/**
 * Swiss business identification number (UID / IDE / UID-Nummer): "CHE-123.456.788".
 *
 * Only the format and the modulo 11 check digit are verified. A number that passes
 * is not proven to exist, to be active, or to belong to whoever typed it:
 * use the official UID register for that.
 */
final class SwissUid
{
    private const WEIGHTS = [5, 4, 3, 2, 7, 6, 5, 4];

    /**
     * Returns the canonical form "CHE-123.456.789", or null if the shape is wrong.
     * The check digit is not verified here: see isValid().
     *
     * Accepts upper or lower case, optional "CHE" prefix, spaces, dots or hyphens
     * as separators, and an optional TVA, MWST, IVA, HR or RC suffix.
     */
    public static function normalize(string $input): ?string
    {
        $pattern = '/^(?:CHE)?[\s.\-]*([0-9]{3})[\s.\-]*([0-9]{3})[\s.\-]*([0-9]{3})(?:\s*(?:TVA|MWST|IVA|HR|RC))?\z/';

        if (preg_match($pattern, strtoupper(trim($input)), $m) !== 1) {
            return null;
        }

        return 'CHE-' . $m[1] . '.' . $m[2] . '.' . $m[3];
    }

    /** True if both the shape and the check digit are correct. */
    public static function isValid(string $input): bool
    {
        $uid = self::normalize($input);

        if ($uid === null) {
            return false;
        }

        $digits = str_replace(['CHE-', '.'], '', $uid);

        return self::checkDigit(substr($digits, 0, 8)) === (int) $digits[8];
    }

    /**
     * Check digit of the first eight digits, or null when the computation gives 10
     * (no valid number starts with those eight digits).
     *
     * @throws InvalidArgumentException if the argument is not exactly eight digits
     */
    public static function checkDigit(string $eightDigits): ?int
    {
        if (preg_match('/^[0-9]{8}\z/', $eightDigits) !== 1) {
            throw new InvalidArgumentException('Expected exactly eight digits.');
        }

        $sum = 0;
        foreach (self::WEIGHTS as $i => $weight) {
            $sum += $weight * (int) $eightDigits[$i];
        }

        $digit = (11 - $sum % 11) % 11;

        return $digit === 10 ? null : $digit;
    }
}
