<?php

namespace Tests\Feature;

use App\Models\PaymentStatus;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PelangganPaymentStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_update_payment_status_from_the_detail_modal(): void
    {
        $pelanggan = Pelanggan::factory()->create();
        PaymentStatus::create(['name' => 'Janji Bayar']);
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('pelanggan.payment-status', $pelanggan), [
                'status_pembayaran' => 'Janji Bayar',
            ]);

        $response->assertRedirect(route('pelanggan.index'))
            ->assertSessionHas('status', 'Status pembayaran berhasil diperbarui.');

        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'status_pembayaran' => 'Janji Bayar',
        ]);
    }

    public function test_customer_detail_contains_the_payment_status_choices(): void
    {
        $pelanggan = Pelanggan::factory()->create([
            'total_tagihan' => 100000,
            'status_pembayaran' => 'Sudah Lunas',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('pelanggan.index'))
            ->assertOk()
            ->assertSee('data-payment-status-form', false)
            ->assertSee('data-tagihan-status', false)
            ->assertSee('data-tagihan-status-label', false)
            ->assertSee('Status Pembayaran')
            ->assertSee('data-status-url="'.route('pelanggan.payment-status', $pelanggan).'"', false)
            ->assertSee('<option value="Belum Bayar">Belum Bayar</option>', false)
            ->assertSee('<option value="Belum Lunas">Belum Lunas</option>', false)
            ->assertSee('<option value="Sudah Lunas">Sudah Lunas</option>', false)
            ->assertSee('data-payment-status-toast', false)
            ->assertSee('data-status-pembayaran="Sudah Lunas"', false);
    }

    public function test_settings_status_tab_renders_customer_action_routes(): void
    {
        $pelanggan = Pelanggan::factory()->create();
        $paymentStatus = PaymentStatus::query()->where('name', 'Belum Bayar')->firstOrFail();

        $this->actingAs(User::factory()->create())
            ->get(route('pengaturan.index', ['tab' => 'status']))
            ->assertOk()
            ->assertSee(route('pelanggan.payment-status', $pelanggan), false)
            ->assertSee(route('pelanggan.destroy', $pelanggan), false)
            ->assertSee(route('payment-statuses.store'), false)
            ->assertSee(route('payment-statuses.destroy', $paymentStatus), false)
            ->assertSee('>Belum Bayar</option>', false)
            ->assertSee('>Belum Lunas</option>', false)
            ->assertSee('>Sudah Lunas</option>', false)
            ->assertSee('Tambah status pembayaran')
            ->assertSee('Edit Status')
            ->assertSee('Hapus');
    }

    public function test_customer_can_save_payment_status_without_leaving_the_detail_page(): void
    {
        $pelanggan = Pelanggan::factory()->create();

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('pelanggan.payment-status', $pelanggan), [
                'status_pembayaran' => 'Sudah Lunas',
            ]);

        $response->assertOk()
            ->assertJson([
                'message' => 'Status pembayaran berhasil diperbarui.',
                'status_pembayaran' => 'Sudah Lunas',
            ]);

        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'status_pembayaran' => 'Sudah Lunas',
        ]);
    }

    public function test_invalid_payment_status_is_rejected_without_changing_the_customer(): void
    {
        $pelanggan = Pelanggan::factory()->create();

        $this->actingAs(User::factory()->create())
            ->post(route('pelanggan.payment-status', $pelanggan), [
                'status_pembayaran' => 'Tidak Dikenal',
            ])
            ->assertSessionHasErrors([
                'status_pembayaran' => 'Status pembayaran tidak valid.',
            ]);

        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'status_pembayaran' => 'Belum Bayar',
        ]);
    }

    public function test_payment_status_update_requires_authentication(): void
    {
        $pelanggan = Pelanggan::factory()->create();

        $this->post(route('pelanggan.payment-status', $pelanggan), [
            'status_pembayaran' => 'Sudah Lunas',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'status_pembayaran' => 'Belum Bayar',
        ]);
    }

    public function test_pelanggan_index_renders_and_binds_when_idpel_is_null(): void
    {
        $pelanggan = Pelanggan::factory()->create();
        $user = User::factory()->create();

        // Data impor lama di database nyata memiliki idpel null. Halaman
        // pelanggan tidak boleh gagal hanya karena route key kosong.
        DB::table('pelanggan')
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->update(['idpel' => null]);

        $this->actingAs($user)
            ->get(route('pelanggan.index'))
            ->assertOk()
            ->assertSee('data-status-url="'.route('pelanggan.payment-status', $pelanggan->id_pelanggan).'"', false);

        $this->actingAs($user)
            ->post(route('pelanggan.payment-status', $pelanggan->id_pelanggan), [
                'status_pembayaran' => 'Sudah Lunas',
            ])
            ->assertRedirect(route('pelanggan.index'));

        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'status_pembayaran' => 'Sudah Lunas',
        ]);
    }
}
