<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'companies';

    public function up(): void
    {
        Schema::connection('companies')->table('comissoner_office', function (Blueprint $table): void {
            $table->string('gazette_number')->nullable();
            $table->date('gazette_date')->nullable();
            $table->date('appointed_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::connection('companies')->table('comissoner_office', function (Blueprint $table): void {
            $table->dropColumn(['gazette_number', 'gazette_date', 'appointed_date']);
        });
    }
};
