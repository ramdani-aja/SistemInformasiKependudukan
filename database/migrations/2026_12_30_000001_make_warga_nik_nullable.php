<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('warga', function (Blueprint $table): void {
            $table->string('nik', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        // Safe rollback requires every warga row to have a NIK first.
        if (\DB::table('warga')->whereNull('nik')->exists()) {
            throw new \RuntimeException('Cannot make warga.nik NOT NULL while NULL NIK values exist.');
        }

        Schema::table('warga', function (Blueprint $table): void {
            $table->string('nik', 20)->nullable(false)->change();
        });
    }
};
