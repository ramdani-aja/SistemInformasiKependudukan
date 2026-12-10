<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('komplek_id')
                ->unique()
                ->constrained('komplek')
                ->cascadeOnDelete();
            $table->decimal('center_latitude', 10, 8);
            $table->decimal('center_longitude', 11, 8);
            $table->integer('zoom_level')->default(18);
            $table->json('batas_area')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peta');
    }
};
