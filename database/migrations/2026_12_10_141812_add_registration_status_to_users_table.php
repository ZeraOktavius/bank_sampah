<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Migrasi cadangan untuk database lokal yang sempat membuat migration status
     * pendaftaran kedua. Pemeriksaan kolom mencegah duplicate-column error.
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
        // Status pendaftaran dipertahankan agar tidak mengubah akses akun lama.
    }
};
