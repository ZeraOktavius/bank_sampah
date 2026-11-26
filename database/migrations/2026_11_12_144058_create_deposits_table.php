<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();

            // Relasi dengan nasabah
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Relasi dengan jenis sampah
            $table->foreignId('waste_type_id')
                ->constrained('waste_types')
                ->restrictOnDelete();

            // Berat sampah dalam kilogram
            $table->decimal('weight_kg', 10, 2);

            // Total poin yang diperoleh
            $table->decimal('total_points', 12, 2);

            // Tanggal setoran
            $table->date('deposited_at');

            // Keterangan tambahan
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deposits');
    }
};
