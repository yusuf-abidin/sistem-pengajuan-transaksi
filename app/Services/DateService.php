<?php

namespace App\Services;

use Illuminate\Support\Carbon;

class DateService
{
    public static function getFormattedDate($date): string
    {
        if (!$date) {
            return '-';
        }

        return Carbon::parse($date)
            ->locale('id')
            ->isoFormat('D MMMM YYYY - HH:mm');
    }
}
