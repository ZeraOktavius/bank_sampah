<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();

            // Nama hadiah
            $table->string('name');

            // Deskripsi hadiah
            $table->text('description')->nullable();

            // Jumlah poin yang diperlukan
            $table->unsignedInteger('points_required');

            // Stok hadiah
            $table->unsignedInteger('stock')->default(0);

            // Status hadiah
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rewards');
    }
};
