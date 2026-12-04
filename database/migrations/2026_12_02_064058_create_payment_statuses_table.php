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
        Schema::create('payment_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 20)->unique();
        });

        $defaultStatuses = ['Belum Bayar', 'Belum Lunas', 'Sudah Lunas'];
        $existingStatuses = DB::table('pelanggan')
            ->whereNotNull('status_pembayaran')
            ->distinct()
            ->pluck('status_pembayaran')
            ->filter(static fn (mixed $status): bool => is_string($status) && trim($status) !== '')
            ->all();

        DB::table('payment_statuses')->insert(
            array_map(
                static fn (string $name): array => ['name' => $name],
                array_values(array_unique([...$defaultStatuses, ...$existingStatuses])),
            ),
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_statuses');
    }
};
