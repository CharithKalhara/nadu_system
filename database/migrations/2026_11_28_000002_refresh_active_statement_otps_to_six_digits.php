<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('companies')->whereNotNull('statement_otp')->update(['statement_otp' => null]);

        DB::table('companies')
            ->where('status', 'typing_statement')
            ->orderBy('id')
            ->pluck('id')
            ->each(function (int $companyId): void {
                do {
                    $otp = (string) random_int(100_000, 999_999);
                } while (DB::table('companies')->where('statement_otp', $otp)->exists());

                DB::table('companies')->where('id', $companyId)->update(['statement_otp' => $otp]);
            });
    }

    public function down(): void
    {
        // Existing access codes cannot be restored after rotation.
    }
};
