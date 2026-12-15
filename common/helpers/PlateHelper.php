<?php

namespace common\helpers;

/**
 * UK number plate helpers. The same rules are implemented in the bridge (PlateMatcher.cs) -
 * keep them in sync.
 */
class PlateHelper
{
    /** "ab12 xyz" -> "AB12XYZ" */
    public static function normalise(?string $plate): string
    {
        return preg_replace('/[^A-Z0-9]/', '', strtoupper((string)$plate));
    }

    /**
     * Folds characters ANPR cameras commonly confuse, so "AB12 XYZ" read as "A812XYZ" or
     * "OV18ABC" read as "0V18ABC" still match.
     */
    public static function matchKey(?string $plate): string
    {
        return strtr(self::normalise($plate), [
            'O' => '0', 'Q' => '0', 'D' => '0',
            'I' => '1', 'L' => '1',
            'Z' => '2',
            'S' => '5',
            'B' => '8',
            'G' => '6',
        ]);
    }

    /** Loose UK plate sanity check (current, prefix, suffix, dateless and NI formats). */
    public static function isValid(?string $plate): bool
    {
        $p = self::normalise($plate);
        return strlen($p) >= 2 && strlen($p) <= 8;
    }
}
