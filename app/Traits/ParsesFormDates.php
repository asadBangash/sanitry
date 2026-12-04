<?php

namespace App\Traits;

use Carbon\Carbon;

trait ParsesFormDates
{
    /**
     * Normalize dates from bootstrap-datepicker (d-m-Y) or other UI formats.
     */
    protected function parseFormDate(?string $value): string
    {
        if ($value === null || trim($value) === '') {
            return now()->format('Y-m-d H:i:s');
        }

        $value = trim($value);

        foreach (['d-m-Y', 'd/m/Y', 'Y-m-d', 'd-m-y', 'd/m/y'] as $format) {
            try {
                return Carbon::createFromFormat($format, $value)->startOfDay()->format('Y-m-d H:i:s');
            } catch (\Throwable $e) {
                //
            }
        }

        $timestamp = strtotime(str_replace('/', '-', $value));

        return $timestamp
            ? date('Y-m-d H:i:s', $timestamp)
            : now()->format('Y-m-d H:i:s');
    }
}