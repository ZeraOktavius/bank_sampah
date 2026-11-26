<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('redemptions', function (Blueprint $table) {
            $table->id();

            // Nasabah yang menukarkan poin
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Hadiah yang ditukarkan
            $table->foreignId('reward_id')
                ->constrained('rewards')
                ->restrictOnDelete();

            // Jumlah hadiah
            $table->unsignedInteger('quantity')->default(1);

            // Total poin yang digunakan
            $table->unsignedInteger('total_points');

            // Status penukaran
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'completed'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('redemptions');
    }
};
