<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'registration_status')) {
            Schema::table('users', function (Blueprint $table) {
                // Akun lama dianggap sudah disetujui. Pendaftaran online baru berstatus pending.
                $table->string('registration_status', 20)->default('approved');
            });
        }

        DB::table('users')
            ->whereNull('registration_status')
            ->update(['registration_status' => 'approved']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'registration_status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('registration_status');
            });
        }
    }
};
