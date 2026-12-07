<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokumen', function (Blueprint $table) {
            $table->unsignedBigInteger('warga_id')->nullable()->change();
            $table->foreignId('keluarga_id')
                ->nullable()
                ->constrained('keluarga')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        $hasFamilyOwnedDocuments = DB::table('dokumen')
            ->whereNull('warga_id')
            ->orWhereNotNull('keluarga_id')
            ->exists();

        if ($hasFamilyOwnedDocuments) {
            throw new RuntimeException(
                'Cannot reverse document ownership migration while family-owned documents exist.'
            );
        }

        Schema::table('dokumen', function (Blueprint $table) {
            $table->dropForeign(['keluarga_id']);
            $table->dropColumn('keluarga_id');
            $table->unsignedBigInteger('warga_id')->nullable(false)->change();
        });
    }
};
