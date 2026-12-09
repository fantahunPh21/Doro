<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class NamingSeries
{
    public static function next(string $table, string $prefix, int $digits = 5, string $column = 'name'): string
    {
        $yearPrefix = $prefix . '-' . now()->format('Y') . '-';
        $latest = DB::table($table)
            ->where($column, 'like', $yearPrefix . '%')
            ->orderByDesc($column)
            ->value($column);

        $nextNumber = 1;
        if ($latest) {
            $tail = substr($latest, strlen($yearPrefix));
            if (is_numeric($tail)) {
                $nextNumber = ((int) $tail) + 1;
            }
        }

        return $yearPrefix . str_pad((string) $nextNumber, $digits, '0', STR_PAD_LEFT);
    }
}
