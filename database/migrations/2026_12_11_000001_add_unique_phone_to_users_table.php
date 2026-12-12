<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const INDEX_NAME = 'users_phone_canonical_unique';

    public function up(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'phone')) {
            return;
        }

        $phoneColumn = collect(Schema::getColumns('users'))->firstWhere('name', 'phone');
        $phoneIsNullable = (bool) ($phoneColumn['nullable'] ?? false);
        $rows = DB::table('users')->whereNotNull('phone')->orderBy('id')->get(['id', 'phone']);

        $normalizedRows = [];
        $owners = [];
        $duplicateIds = [];

        foreach ($rows as $row) {
            $original = trim((string) $row->phone);

            if ($original === '') {
                $normalized = $phoneIsNullable ? null : '';
            } else {
                $digits = preg_replace('/\\D+/', '', $original) ?? '';

                if (str_starts_with($digits, '62')) {
                    $digits = '0' . substr($digits, 2);
                }

                // Nomor yang valid disimpan seragam dalam format 08xxxxxxxxxx.
                // Nilai lama yang tidak sesuai format tidak diubah secara paksa.
                $normalized = preg_match('/^08[0-9]{7,11}$/', $digits) ? $digits : $original;
            }

            if ($normalized !== null) {
                $key = (string) $normalized;

                if (isset($owners[$key])) {
                    $duplicateIds[] = $owners[$key];
                    $duplicateIds[] = $row->id;
                } else {
                    $owners[$key] = $row->id;
                }
            }

            $normalizedRows[$row->id] = $normalized;
        }

        if ($duplicateIds !== []) {
            $ids = implode(', ', array_unique($duplicateIds));
            throw new \RuntimeException(
                'Migrasi nomor HP dihentikan karena ditemukan nomor duplikat setelah penyeragaman. Periksa users.id: ' . $ids . '. Rapikan nomor tersebut, lalu jalankan php artisan migrate kembali.'
            );
        }

        foreach ($normalizedRows as $id => $phone) {
            $current = $rows->firstWhere('id', $id)?->phone;
            if ((string) ($current ?? '') !== (string) ($phone ?? '')) {
                DB::table('users')->where('id', $id)->update(['phone' => $phone]);
            }
        }

        $hasUniquePhoneIndex = collect(Schema::getIndexes('users'))->contains(function (array $index): bool {
            $columns = array_map('strtolower', $index['columns'] ?? []);

            return ($index['unique'] ?? false) && $columns === ['phone'];
        });

        if (! $hasUniquePhoneIndex) {
            Schema::table('users', function (Blueprint $table) {
                $table->unique('phone', self::INDEX_NAME);
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        $hasOurIndex = collect(Schema::getIndexes('users'))->contains(
            fn (array $index): bool => ($index['name'] ?? null) === self::INDEX_NAME
        );

        if ($hasOurIndex) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique(self::INDEX_NAME);
            });
        }
    }
};
