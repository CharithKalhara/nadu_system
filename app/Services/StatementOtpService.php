<?php

namespace App\Services;

use App\Models\Company;

class StatementOtpService
{
    public function generateUnique(): string
    {
        do {
            $otp = (string) random_int(100_000, 999_999);
        } while (Company::query()->where('statement_otp', $otp)->exists());

        return $otp;
    }
}
