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
            $table->renameColumn('commissioner_name', 'comasaris_karyalaya_name');
        });

        Schema::connection('companies')->table('comissoner_office', function (Blueprint $table): void {
            $table->string('comasaris_name')->nullable()->after('comasaris_karyalaya_name');
        });
    }

    public function down(): void
    {
        Schema::connection('companies')->table('comissoner_office', function (Blueprint $table): void {
            $table->dropColumn('comasaris_name');
        });

        Schema::connection('companies')->table('comissoner_office', function (Blueprint $table): void {
            $table->renameColumn('comasaris_karyalaya_name', 'commissioner_name');
        });
    }
};
