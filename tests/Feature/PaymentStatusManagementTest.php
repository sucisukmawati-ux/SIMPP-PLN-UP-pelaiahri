<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\PaymentStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentStatusManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_a_status_and_use_it_for_a_customer(): void
    {
        $user = User::factory()->create();
        $pelanggan = Pelanggan::factory()->create();

        $this->actingAs($user)
            ->post(route('payment-statuses.store'), ['name' => 'Menunggu Konfirmasi'])
            ->assertRedirect(route('pengaturan.index', ['tab' => 'status']))
            ->assertSessionHas('status', 'Status pembayaran berhasil ditambahkan.');

        $this->assertDatabaseHas('payment_statuses', ['name' => 'Menunggu Konfirmasi']);

        $this->get(route('pelanggan.index'))
            ->assertOk()
            ->assertSee('<option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>', false);

        $this->post(route('pelanggan.payment-status', $pelanggan), [
            'status_pembayaran' => 'Menunggu Konfirmasi',
        ])->assertRedirect(route('pelanggan.index'));

        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'status_pembayaran' => 'Menunggu Konfirmasi',
        ]);
    }

    public function test_user_cannot_add_a_duplicate_status(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('pengaturan.index', ['tab' => 'status']))
            ->post(route('payment-statuses.store'), ['name' => 'Belum Bayar'])
            ->assertSessionHasErrors([
                'name' => 'Status tersebut sudah tersedia.',
            ]);

        $this->assertDatabaseCount('payment_statuses', 3);
    }

    public function test_user_can_delete_an_unused_status(): void
    {
        $status = PaymentStatus::query()->where('name', 'Belum Lunas')->firstOrFail();

        $this->actingAs(User::factory()->create())
            ->delete(route('payment-statuses.destroy', $status))
            ->assertRedirect(route('pengaturan.index', ['tab' => 'status']))
            ->assertSessionHas('status', 'Status pembayaran berhasil dihapus.');

        $this->assertDatabaseMissing('payment_statuses', ['id' => $status->id]);
    }

    public function test_user_cannot_delete_a_status_used_by_a_customer(): void
    {
        $status = PaymentStatus::query()->where('name', 'Belum Lunas')->firstOrFail();
        $pelanggan = Pelanggan::factory()->create(['status_pembayaran' => $status->name]);

        $this->actingAs(User::factory()->create())
            ->delete(route('payment-statuses.destroy', $status))
            ->assertRedirect(route('pengaturan.index', ['tab' => 'status']))
            ->assertSessionHasErrors([
                'status' => 'Status ini masih digunakan pelanggan. Ubah status pelanggan terlebih dahulu.',
            ]);

        $this->assertModelExists($status);
        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'status_pembayaran' => 'Belum Lunas',
        ]);
    }

    public function test_user_cannot_delete_the_last_remaining_status(): void
    {
        PaymentStatus::query()
            ->whereIn('name', ['Belum Bayar', 'Belum Lunas'])
            ->delete();
        $lastStatus = PaymentStatus::query()->firstOrFail();

        $this->actingAs(User::factory()->create())
            ->delete(route('payment-statuses.destroy', $lastStatus))
            ->assertRedirect(route('pengaturan.index', ['tab' => 'status']))
            ->assertSessionHasErrors([
                'status' => 'Minimal satu status pembayaran harus tersedia.',
            ]);

        $this->assertModelExists($lastStatus);
    }
}
