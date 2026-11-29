<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $addTarif = ! Schema::hasColumn('pelanggan', 'tarif');
        $addDaya = ! Schema::hasColumn('pelanggan', 'daya');
        $addTotalTagihan = ! Schema::hasColumn('pelanggan', 'total_tagihan');

        Schema::table('pelanggan', function (Blueprint $table) use ($addTarif, $addDaya, $addTotalTagihan): void {
            if ($addTarif) {
                $table->string('tarif', 32)->nullable();
            }

            if ($addDaya) {
                $table->unsignedInteger('daya')->nullable();
            }

            if ($addTotalTagihan) {
                $table->decimal('total_tagihan', 15, 2)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        throw new RuntimeException('This migration cannot be rolled back because it may contain imported customer billing data.');
    }
};
