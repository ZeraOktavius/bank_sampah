<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pastikan kolom status pendaftaran tersedia meskipun migrasi awal
     * sebelumnya sudah tercatat selesai pada database yang belum sinkron.
     */
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        if (! Schema::hasColumn('users', 'registration_status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('registration_status', 20)->default('approved');
            });
        }

        DB::table('users')
            ->whereNull('registration_status')
            ->update(['registration_status' => 'approved']);
    }

    public function down(): void
    {
        // Kolom ini dipakai alur login dan persetujuan pendaftaran.
        // Tidak dihapus saat rollback untuk mencegah akun kehilangan statusnya.
    }
};
