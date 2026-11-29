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
        $addNomorKwh = ! Schema::hasColumn('pelanggan', 'nomor_kwh');
        $addKddk = ! Schema::hasColumn('pelanggan', 'kddk');

        Schema::table('pelanggan', function (Blueprint $table) use ($addNomorKwh, $addKddk): void {
            if ($addNomorKwh) {
                $table->string('nomor_kwh', 32)->nullable();
            }

            if ($addKddk) {
                $table->string('kddk', 32)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        throw new RuntimeException('This migration cannot be rolled back because it may contain imported meter data.');
    }
};
