<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PelangganPaymentStatusImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_csv_import_saves_a_registered_payment_status(): void
    {
        $file = UploadedFile::fake()->createWithContent(
            'pelanggan.csv',
            "id_pelanggan,nama,status_pembayaran\n221400000001,Pelanggan Satu,Sudah Lunas\n",
        );

        $this->actingAs(User::factory()->create())
            ->post(route('pelanggan.import'), ['file' => $file])
            ->assertRedirect(route('pelanggan.import.form'))
            ->assertSessionHas('status', '1 pelanggan berhasil diimpor.');

        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => '221400000001',
            'status_pembayaran' => 'Sudah Lunas',
        ]);
    }

    public function test_csv_import_rejects_an_unregistered_payment_status(): void
    {
        $file = UploadedFile::fake()->createWithContent(
            'pelanggan.csv',
            "id_pelanggan,nama,status_pembayaran\n221400000002,Pelanggan Dua,Menunggu Konfirmasi\n",
        );

        $this->actingAs(User::factory()->create())
            ->from(route('pelanggan.import.form'))
            ->post(route('pelanggan.import'), ['file' => $file])
            ->assertSessionHasErrors([
                'file' => 'Baris 2: Status pembayaran tidak terdaftar. Tambahkan status tersebut di Pengaturan > Edit Status terlebih dahulu.',
            ]);

        $this->assertDatabaseMissing('pelanggan', ['id_pelanggan' => '221400000002']);
    }

    public function test_csv_import_defaults_to_belum_bayar_when_payment_status_is_missing(): void
    {
        $file = UploadedFile::fake()->createWithContent(
            'pelanggan.csv',
            "id_pelanggan,nama\n221400000003,Pelanggan Tiga\n",
        );

        $this->actingAs(User::factory()->create())
            ->post(route('pelanggan.import'), ['file' => $file])
            ->assertRedirect(route('pelanggan.import.form'))
            ->assertSessionHas('status', '1 pelanggan berhasil diimpor.');

        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => '221400000003',
            'status_pembayaran' => 'Belum Bayar',
        ]);
    }
}
