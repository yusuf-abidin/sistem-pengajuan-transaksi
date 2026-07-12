<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SubmissionNumberService
{
    public static function generateSubmissionNumber()
    {
        $prefix = 'REQ';
        $today = Carbon::now()->format('Ymd');

        return DB::transaction(function () use ($prefix, $today) {
            $lastSubmission = DB::table('submissions')
                ->whereDate('created_at', Carbon::today())
                ->lockForUpdate()
                ->latest('id')
                ->first();

            $nextSequence = 1;
            if ($lastSubmission) {
                $lastNumber = $lastSubmission->submission_number;
                $lastSequence = (int) substr($lastNumber, -4);
                $nextSequence = $lastSequence + 1;
            }

            $paddedSequence = str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
            return "{$prefix}/{$today}/{$paddedSequence}";
        });
    }

}
