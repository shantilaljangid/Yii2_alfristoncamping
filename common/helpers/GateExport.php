<?php

namespace common\helpers;

/**
 * Small helpers for the Gate events CSV export (kept free of Yii so they are easy to test).
 */
class GateExport
{
    const HEADERS = [
        'ID', 'Read at', 'Gate', 'Plate', 'Decision', 'Reason', 'Confidence %', 'Camera',
        'Booking ID', 'Guest', 'Stay from', 'Stay to','Meeting Status', 'Photo', 'Photo link (admin login needed)',
    ];

    /** "ab12xyz" -> "AB12 XYZ" (same look as the plate badge on screen). */
    public static function plateFormat($plate): string
    {
        $p = PlateHelper::normalise((string)$plate);
        // foreach (['/^([A-Z]{2}[0-9]{2})([A-Z]{3})$/', '/^([A-Z][0-9]{1,3})([A-Z]{3})$/', '/^([A-Z]{3})([0-9]{1,3}[A-Z])$/'] as $re) {
        //     if (preg_match($re, $p, $m)) {
        //         return $m[1] . ' ' . $m[2];
        //     }
        // }
        return $p;
    }

    /** Stops Excel from running a cell that starts with = + - @ as a formula (CSV injection). */
    public static function csvSafe($value): string
    {
        $v = (string)$value;
        return ($v !== '' && strpos("=+-@\t\r", $v[0]) !== false) ? "'" . $v : $v;
    }

    /** One CSV line. */
    public static function putRow($handle, array $cells): void
    {
        fputcsv($handle, array_map([self::class, 'csvSafe'], $cells), ',', '"', '\\');
    }
}
