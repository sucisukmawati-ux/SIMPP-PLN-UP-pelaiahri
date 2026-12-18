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
        Schema::create('template_notifikasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('jadwal', 20)->default('Bulanan');
            $table->string('keterangan', 255)->nullable();
            $table->text('isi');
            $table->unsignedInteger('urutan')->default(1);
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->unique('nama');
            $table->index(['aktif', 'urutan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_notifikasis');
    }
};
