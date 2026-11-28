<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'companies';

    public function up(): void
    {
        Schema::connection('companies')->create('comissoner_office', function (Blueprint $table): void {
            $table->id();
            $table->string('commissioner_name');
            $table->enum('commissioner_title', ["\u{0DB8}\u{0DBA}\u{0DCF}", "\u{0DB8}\u{0DD2}\u{0DBA}"]);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('companies')->dropIfExists('comissoner_office');
    }
};
