<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rewards', function (Blueprint $table) {
            $table->boolean('is_system')->default(false);
        });

        Schema::table('redemptions', function (Blueprint $table) {
            $table->string('ewallet_provider', 30)->nullable();
            $table->string('ewallet_number', 25)->nullable();
            $table->unsignedInteger('ewallet_amount')->nullable();
        });

        // Hadiah khusus ini dikelola sistem, bukan admin, dan tidak memakai stok.
        if (! DB::table('rewards')->where('is_system', true)->exists()) {
            $timestamp = now();

            DB::table('rewards')->insert([
                'name' => 'Saldo E-Wallet',
                'description' => 'Tukarkan poin menjadi saldo GoPay, DANA, OVO, atau ShopeePay. Hadiah khusus sistem tanpa batas stok.',
                'points_required' => 0,
                'stock' => 0,
                'is_active' => true,
                'is_system' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }
    }

    public function down(): void
    {
        // Jangan menghapus riwayat penukaran e-wallet secara diam-diam.
        if (DB::table('redemptions')->whereNotNull('ewallet_amount')->exists()) {
            throw new \RuntimeException('Migrasi e-wallet tidak dapat dibatalkan karena sudah terdapat riwayat penukaran e-wallet.');
        }

        $systemReward = DB::table('rewards')->where('is_system', true)->first();
        if ($systemReward) {
            DB::table('rewards')->where('id', $systemReward->id)->delete();
        }

        Schema::table('redemptions', function (Blueprint $table) {
            $table->dropColumn(['ewallet_provider', 'ewallet_number', 'ewallet_amount']);
        });

        Schema::table('rewards', function (Blueprint $table) {
            $table->dropColumn('is_system');
        });
    }
};
