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
        Schema::create('notifikasis', function (Blueprint $table) {
            $table->id();

            // Referensi ke pelanggan.id_pelanggan (string unik), bukan surrogate id
            // pada tabel pelanggan maupun alias legacy idpel.
            $table->string('pelanggan_id', 32);

            // Snapshot status pembayaran saat notifikasi tercatat, merujuk ke
            // payment_statuses.name (Belum Bayar/Belum Lunas/Sudah Lunas, dst.).
            // Bukan tabel transaksi pembayaran; tidak ada tabel payments.
            $table->string('payment_status', 20)->nullable();

            $table->string('judul');
            $table->text('pesan');
            $table->string('tipe', 32)->default('pengingat_tagihan');

            // belum_terkirim | terkirim | gagal. Status terbaca ditandai
            // terpisah lewat dibaca_pada (null = belum_dibaca).
            $table->string('status', 20)->default('belum_terkirim');

            $table->timestamp('dikirim_pada')->nullable();
            $table->timestamp('dibaca_pada')->nullable();
            $table->timestamps();

            $table->index('pelanggan_id');
            $table->index('payment_status');
            $table->index('tipe');
            $table->index('status');

            $table->foreign('pelanggan_id')
                ->references('id_pelanggan')
                ->on('pelanggan')
                ->cascadeOnDelete();

            $table->foreign('payment_status')
                ->references('name')
                ->on('payment_statuses')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasis');
    }
};
