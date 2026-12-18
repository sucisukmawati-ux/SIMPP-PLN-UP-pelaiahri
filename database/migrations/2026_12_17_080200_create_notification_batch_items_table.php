<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_batch_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('batch_id')
                ->constrained('notification_batches')
                ->cascadeOnDelete();
            $table->string('pelanggan_id', 32);
            $table->string('nama_pelanggan', 160)->nullable();
            $table->string('payment_status', 20)->nullable();
            $table->string('nomor_telepon', 32)->nullable();
            $table->string('nomor_tujuan', 20)->nullable();
            $table->text('pesan')->nullable();
            $table->string('status', 20)->default('pending');
            $table->string('alasan', 500)->nullable();
            $table->unsignedSmallInteger('percobaan')->default(1);
            $table->timestamp('diproses_pada')->nullable();
            $table->foreignId('notifikasi_id')
                ->nullable()
                ->constrained('notifikasis')
                ->nullOnDelete();
            $table->timestamps();

            $table->unique(['batch_id', 'pelanggan_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_batch_items');
    }
};
