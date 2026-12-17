<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingsActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
        ]);

        $this->actingAs($user)
            ->put(route('pengaturan.profile.update'), [
                'name' => 'Nama Baru',
                'email' => 'baru@example.com',
                'password' => 'password-baru',
                'password_confirmation' => 'password-baru',
            ])
            ->assertRedirect(route('pengaturan.index', ['tab' => 'profile']))
            ->assertSessionHas('status', 'Profil berhasil diperbarui.');

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@example.com', $user->email);
        $this->assertTrue(Hash::check('password-baru', $user->password));
    }

    public function test_user_cannot_update_profile_with_mismatched_password_confirmation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('pengaturan.index', ['tab' => 'profile']))
            ->put(route('pengaturan.profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'password' => 'password-baru',
                'password_confirmation' => 'password-lain',
            ])
            ->assertRedirect(route('pengaturan.index', ['tab' => 'profile']))
            ->assertSessionHasErrors([
                'password' => 'Konfirmasi kata sandi tidak cocok.',
            ]);
    }

    public function test_user_can_delete_customer_by_idpel_from_settings(): void
    {
        $pelanggan = Pelanggan::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('pengaturan.pelanggan.destroy'), [
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'confirmation' => 'HAPUS',
            ])
            ->assertRedirect(route('pengaturan.index', ['tab' => 'delete']))
            ->assertSessionHas('status', 'Pelanggan berhasil dihapus.');

        $this->assertDatabaseMissing('pelanggan', ['id_pelanggan' => $pelanggan->id_pelanggan]);
    }

    public function test_delete_customer_requires_exact_confirmation_and_existing_idpel(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('pengaturan.index', ['tab' => 'delete']))
            ->delete(route('pengaturan.pelanggan.destroy'), [
                'id_pelanggan' => 'IDPEL-TIDAK-ADA',
                'confirmation' => 'hapus',
            ])
            ->assertRedirect(route('pengaturan.index', ['tab' => 'delete']))
            ->assertSessionHasErrors(['id_pelanggan', 'confirmation']);
    }

    public function test_profile_update_is_recorded_and_visible_in_history(): void
    {
        $user = User::factory()->create();

        $this->withHeader('User-Agent', 'Mozilla/5.0 (Linux; Android 14; Pixel 8)')
            ->actingAs($user)
            ->put(route('pengaturan.profile.update'), [
                'name' => 'Nama Baru',
                'email' => $user->email,
            ])
            ->assertRedirect(route('pengaturan.index', ['tab' => 'profile']));

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'Perbarui Profil',
            'operating_system' => 'Android',
        ]);

        $this->actingAs($user)
            ->get(route('pengaturan.index', ['tab' => 'history']))
            ->assertOk()
            ->assertSee('Perbarui Profil')
            ->assertSee('Android')
            ->assertSee('Nama dan/atau data profil administrator diperbarui.');
    }

    public function test_user_can_upload_and_replace_profile_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('pengaturan.profile.photo.update'), [
                'profile_photo' => UploadedFile::fake()->image('foto-lama.jpg', 200, 200),
            ])
            ->assertRedirect(route('pengaturan.index', ['tab' => 'profile']))
            ->assertSessionHas('status', 'Foto profil berhasil diperbarui.');

        $user->refresh();
        $firstPath = $user->profile_photo_path;
        $this->assertNotNull($firstPath);
        Storage::disk('public')->assertExists($firstPath);

        $this->actingAs($user)
            ->put(route('pengaturan.profile.photo.update'), [
                'profile_photo' => UploadedFile::fake()->image('foto-baru.png', 200, 200),
            ])
            ->assertRedirect(route('pengaturan.index', ['tab' => 'profile']));

        $user->refresh();
        $secondPath = $user->profile_photo_path;
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);
    }

    public function test_user_can_delete_profile_photo(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('foto.jpg')->store('profile-photos', 'public');
        $user = User::factory()->create(['profile_photo_path' => $path]);

        $this->actingAs($user)
            ->delete(route('pengaturan.profile.photo.destroy'))
            ->assertRedirect(route('pengaturan.index', ['tab' => 'profile']))
            ->assertSessionHas('status', 'Foto profil berhasil dihapus.');

        $this->assertNull($user->refresh()->profile_photo_path);
        Storage::disk('public')->assertMissing($path);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'Hapus Foto Profil',
        ]);
    }

    public function test_profile_photo_must_be_a_valid_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('pengaturan.index', ['tab' => 'profile']))
            ->put(route('pengaturan.profile.photo.update'), [
                'profile_photo' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('pengaturan.index', ['tab' => 'profile']))
            ->assertSessionHasErrors('profile_photo');

        $this->assertNull($user->refresh()->profile_photo_path);
    }
}
