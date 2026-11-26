<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Hak akses pengguna
            $table->string('role')->default('nasabah');

            // Nomor telepon
            $table->string('phone', 20)->nullable();

            // Alamat nasabah
            $table->text('address')->nullable();

            // Saldo poin nasabah
            $table->unsignedBigInteger('points_balance')->default(0);

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'role',
                'phone',
                'address',
                'points_balance'
            ]);

        });
    }
};
