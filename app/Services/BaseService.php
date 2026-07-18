<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

abstract class BaseService
{
    protected function beginTransaction(): void
    {
        DB::beginTransaction();
    }

    protected function commitTransaction(): void
    {
        DB::commit();
    }

    protected function rollbackTransaction(): void
    {
        DB::rollBack();
    }

    protected function generateUniqueReference(string $prefix, string $model, string $column): string
    {
        do {
            $reference = $prefix . '-' . strtoupper(substr(uniqid(), -8));
        } while ($model::where($column, $reference)->exists());

        return $reference;
    }

    protected function calculateNights($checkIn, $checkOut): int
    {
        if (is_string($checkIn)) {
            $checkIn = Carbon::parse($checkIn);
        }
        if (is_string($checkOut)) {
            $checkOut = Carbon::parse($checkOut);
        }
        return $checkIn->diffInDays($checkOut);
    }

    protected function calculateTotalPrice($pricePerNight, $nights, $quantity = 1): float
    {
        return $pricePerNight * $nights * $quantity;
    }
}