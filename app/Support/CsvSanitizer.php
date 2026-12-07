<?php

namespace App\Support;

class CsvSanitizer
{
    /**
     * Neutralize spreadsheet formula injection payloads on exported CSV string cells.
     */
    public static function cell(mixed $v): mixed
    {
        if (! is_string($v) || $v === '') {
            return $v;
        }

        if (in_array($v[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$v;
        }

        return $v;
    }
}
