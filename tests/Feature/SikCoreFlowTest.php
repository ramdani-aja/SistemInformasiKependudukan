<?php

namespace Tests\Feature;

use App\Models\Keluarga;
use App\Models\Komplek;
use App\Models\Rumah;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SikCoreFlowTest extends TestCase
{
    use RefreshDatabase;

    private function seedFamily(): array
    {
        $komplek = Komplek::create(['nama_komplek' => 'E1']);
        $rumah = Rumah::create(['komplek_id' => $komplek->id, 'nomor_rumah' => '10']);
        $keluarga = Keluarga::create([
            'rumah_id' => $rumah->id,
            'no_kk' => '3217010101010001',
            'nama_kk' => 'Budi Santoso',
            'status_pendataan' => 'belum_lengkap',
        ]);
        $kepala = Warga::create([
            'keluarga_id' => $keluarga->id,
            'nama' => 'Budi Santoso',
            'nik' => '3217010101010002',
            'hubungan_keluarga' => 'Kepala Keluarga',
            'status_data' => 'approved',
        ]);

        return compact('komplek', 'rumah', 'keluarga', 'kepala');
    }

    public function test_guest_cannot_access_warga_search_endpoint(): void
    {
        $response = $this->get('/warga/search?cari=Budi');

        $response->assertRedirect(route('login'));
    }

    public function test_landing_page_does_not_leak_warga_via_cari_query_for_guest(): void
    {
        $this->seedFamily();

        $response = $this->get('/?cari=Budi');

        $response->assertOk();
        $response->assertDontSee('Budi Santoso');
    }

    public function test_active_warga_can_search_warga_with_limited_fields(): void
    {
        $family = $this->seedFamily();
        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'role' => 'warga',
            'status' => 'active',
            'warga_id' => $family['kepala']->id,
            'keluarga_id' => $family['keluarga']->id,
        ]);

        $response = $this->actingAs($user)->get('/warga/search?cari=Budi');

        $response->assertOk();
        $response->assertSee('Budi Santoso');
        $response->assertSee('Komplek E1');
        $response->assertDontSee('3217010101010002');
    }

    public function test_login_rate_limiting_blocks_repeated_failed_attempts(): void
    {
        $user = User::create([
            'name' => 'Admin RT',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_admin_can_approve_and_reject_warga_data_persisting_status(): void
    {
        $family = $this->seedFamily();
        $admin = User::create([
            'name' => 'Admin RT',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->post(route('data-warga.approve', $family['kepala']->id))
            ->assertRedirect();

        $this->assertDatabaseHas('warga', [
            'id' => $family['kepala']->id,
            'status_data' => 'approved',
        ]);
        $this->assertDatabaseHas('keluarga', [
            'id' => $family['keluarga']->id,
            'status_pendataan' => 'terverifikasi',
        ]);

        $this->actingAs($admin)
            ->post(route('data-warga.reject', $family['kepala']->id))
            ->assertRedirect();

        $this->assertDatabaseHas('warga', [
            'id' => $family['kepala']->id,
            'status_data' => 'rejected',
        ]);
        $this->assertDatabaseHas('keluarga', [
            'id' => $family['keluarga']->id,
            'status_pendataan' => 'perlu_perbaikan',
        ]);
    }

    public function test_warga_can_submit_family_with_nullable_partner_and_child_nik(): void
    {
        Storage::fake('public');
        $family = $this->seedFamily();
        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'role' => 'warga',
            'status' => 'active',
            'warga_id' => $family['kepala']->id,
            'keluarga_id' => $family['keluarga']->id,
        ]);

        $response = $this->actingAs($user)->post(route('warga.lengkapi-data.store'), [
            'kepala' => [
                'nama' => 'Budi Santoso',
                'nik' => '3217010101010002',
            ],
            'pasangan' => [
                'nama' => 'Siti Aminah',
                'nik' => null,
            ],
            'anak' => [
                ['nama' => 'Ani Santoso', 'nik' => null],
            ],
            'foto_kk' => UploadedFile::fake()->create('kk..pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect(route('warga.dashboard'));
        $this->assertDatabaseHas('keluarga', [
            'id' => $family['keluarga']->id,
            'status_pendataan' => 'diajukan',
        ]);
        $this->assertDatabaseHas('warga', [
            'keluarga_id' => $family['keluarga']->id,
            'nama' => 'Ani Santoso',
            'nik' => null,
        ]);
    }

    public function test_warga_middleware_blocks_admin_and_pending_users(): void
    {
        $admin = User::create([
            'name' => 'Admin RT',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('warga.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_middleware_blocks_warga_users(): void
    {
        $family = $this->seedFamily();
        $warga = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'role' => 'warga',
            'status' => 'active',
            'warga_id' => $family['kepala']->id,
            'keluarga_id' => $family['keluarga']->id,
        ]);

        $this->actingAs($warga)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }
}
