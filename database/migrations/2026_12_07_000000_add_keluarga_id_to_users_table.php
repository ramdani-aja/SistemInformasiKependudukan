<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicateFamilyId = DB::table('users')
            ->join('warga', 'users.warga_id', '=', 'warga.id')
            ->where('users.role', 'warga')
            ->select('warga.keluarga_id')
            ->groupBy('warga.keluarga_id')
            ->havingRaw('COUNT(users.id) > 1')
            ->value('warga.keluarga_id');

        if ($duplicateFamilyId !== null) {
            throw new RuntimeException(
                "Cannot assign one account per family: family ID {$duplicateFamilyId} has multiple existing accounts. Resolve duplicate accounts before migrating."
            );
        }

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('keluarga_id')->nullable()->after('warga_id');
            $table->unique('keluarga_id');
            $table->foreign('keluarga_id')
                ->references('id')
                ->on('keluarga')
                ->nullOnDelete();
        });

        DB::table('users')
            ->where('role', 'warga')
            ->whereNotNull('warga_id')
            ->select(['id', 'warga_id'])
            ->chunkById(100, function ($users): void {
                foreach ($users as $user) {
                    $keluargaId = DB::table('warga')
                        ->where('id', $user->warga_id)
                        ->value('keluarga_id');

                    if ($keluargaId !== null) {
                        DB::table('users')
                            ->where('id', $user->id)
                            ->update(['keluarga_id' => $keluargaId]);
                    }
                }
            });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['keluarga_id']);
            $table->dropUnique(['keluarga_id']);
            $table->dropColumn('keluarga_id');
        });
    }
};
