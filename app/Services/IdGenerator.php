<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class IdGenerator
{
    /**
     * Generate an ID like PRD-0001 based on the max existing numeric suffix.
     */
    public static function prefixed(string $table, string $prefix, int $pad = 4, string $column = 'id'): string
    {
        $max = DB::table($table)
            ->select($column)
            ->where($column, 'like', $prefix.'-%')
            ->orderByDesc($column)
            ->value($column);

        $next = 1;
        if ($max) {
            $parts = explode('-', $max);
            $num = intval(end($parts));
            $next = $num + 1;
        }

        return sprintf('%s-%0'.$pad.'d', $prefix, $next);
    }

    /**
     * Generate an order id like ORD-YYYYMMDD-001
     */
    public static function daily(string $table, string $prefix, string $dateYmd, int $pad = 3, string $column = 'id'): string
    {
        $like = $prefix.'-'.$dateYmd.'-%';

        $max = DB::table($table)
            ->select($column)
            ->where($column, 'like', $like)
            ->orderByDesc($column)
            ->value($column);

        $next = 1;
        if ($max) {
            $parts = explode('-', $max);
            $num = intval(end($parts));
            $next = $num + 1;
        }

        return sprintf('%s-%s-%0'.$pad.'d', $prefix, $dateYmd, $next);
    }
}
