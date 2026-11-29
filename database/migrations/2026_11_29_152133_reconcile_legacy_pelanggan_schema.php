<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('pelanggan')) {
            throw new \RuntimeException('Tabel pelanggan tidak ditemukan.');
        }

        if (Schema::hasColumn('pelanggan', 'id_pelanggan')) {
            $this->addCanonicalAliases();

            return;
        }

        foreach (['idpel', 'unitup', 'kode_kelurahan', 'nama', 'alamat', 'tarif', 'daya', 'latitude', 'longitude', 'no_hp'] as $column) {
            if (! Schema::hasColumn('pelanggan', $column)) {
                throw new \RuntimeException('Skema tabel pelanggan tidak dikenali; kolom '.$column.' tidak ditemukan.');
            }
        }

        $foreignKeys = array_values(array_filter(
            Schema::getForeignKeys('pelanggan'),
            static fn (array $foreignKey): bool => in_array($foreignKey['columns'][0] ?? null, ['unitup', 'kode_kelurahan'], true),
        ));

        Schema::table('pelanggan', function (Blueprint $table) use ($foreignKeys): void {
            foreach ($foreignKeys as $foreignKey) {
                $table->dropForeign($foreignKey['name']);
            }

            $table->string('id_pelanggan', 32)->nullable();
            $table->string('unit', 32)->default('22140');
            $table->string('nomor_telepon', 32)->nullable();
            $table->string('petugas', 160)->nullable();
            $table->string('status', 20)->default('aktif');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->string('unitup', 5)->nullable()->change();
            $table->string('kode_kelurahan', 10)->nullable()->change();
            $table->string('nama', 160)->nullable()->change();
            $table->text('alamat')->nullable()->change();
            $table->string('tarif', 5)->nullable()->change();
            $table->integer('daya')->nullable()->change();
            $table->string('no_hp', 32)->nullable()->change();
        });

        DB::table('pelanggan')->update([
            'id_pelanggan' => DB::raw('idpel'),
            'unit' => DB::raw("COALESCE(NULLIF(TRIM(unitup), ''), '22140')"),
            'nomor_telepon' => DB::raw("NULLIF(TRIM(no_hp), '')"),
        ]);

        if (DB::table('pelanggan')->whereNull('id_pelanggan')->orWhere('id_pelanggan', '')->exists()) {
            throw new \RuntimeException('Sebagian data pelanggan tidak memiliki IDPEL; perbaiki datanya sebelum menjalankan migrasi.');
        }

        if (DB::table('pelanggan')->select('id_pelanggan')->groupBy('id_pelanggan')->havingRaw('COUNT(*) > 1')->exists()) {
            throw new \RuntimeException('Terdapat IDPEL duplikat pada tabel pelanggan; perbaiki datanya sebelum menjalankan migrasi.');
        }

        Schema::table('pelanggan', function (Blueprint $table): void {
            $table->string('id_pelanggan', 32)->nullable(false)->change();
            $table->unique('id_pelanggan');
        });

        if ($foreignKeys !== []) {
            Schema::table('pelanggan', function (Blueprint $table) use ($foreignKeys): void {
                foreach ($foreignKeys as $foreignKey) {
                    $table->foreign($foreignKey['columns'], $foreignKey['name'])
                        ->references($foreignKey['foreign_columns'])
                        ->on($foreignKey['foreign_table'])
                        ->onUpdate($foreignKey['on_update'])
                        ->onDelete($foreignKey['on_delete']);
                }
            });
        }
    }

    private function addCanonicalAliases(): void
    {
        $addedIdpel = ! Schema::hasColumn('pelanggan', 'idpel');
        $addedNoHp = ! Schema::hasColumn('pelanggan', 'no_hp');

        Schema::table('pelanggan', function (Blueprint $table) use ($addedIdpel, $addedNoHp): void {
            if ($addedIdpel) {
                $table->string('idpel', 32)->nullable();
            }

            if ($addedNoHp) {
                $table->string('no_hp', 32)->nullable();
            }
        });

        DB::table('pelanggan')->whereNull('idpel')->update([
            'idpel' => DB::raw('id_pelanggan'),
        ]);
        DB::table('pelanggan')->whereNull('no_hp')->update([
            'no_hp' => DB::raw('nomor_telepon'),
        ]);

        if (! Schema::hasIndex('pelanggan', ['idpel'], 'unique')) {
            Schema::table('pelanggan', function (Blueprint $table): void {
                $table->unique('idpel');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        throw new \RuntimeException('Migrasi rekonsiliasi pelanggan tidak dapat dibatalkan tanpa menghapus data pelanggan.');
    }
};
