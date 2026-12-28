<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Masjid;
use App\Models\User;
use App\Models\ZisTransaction;
use Database\Seeders\ZisMasjidSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ZisMobileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ZisMasjidSeeder::class);
    }

    private function createAmilForMasjid(Masjid $masjid, string $role = 'Amil'): User
    {
        $user = User::factory()->create([
            'role' => $role,
            'status' => 'Active',
        ]);
        $masjid->users()->attach($user->id);

        return $user;
    }

    public function test_root_route_renders_zis_home_screen_without_redirecting_to_admin(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('zis-mobile.css', false);
        $response->assertDontSee('style.bundle.css', false);

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Zis/HomeScreen')
            ->has('masjid')
            ->has('summary')
            ->where('rates.fitrahUangPerJiwa', 45000)
            ->where('rates.fitrahBerasKgPerJiwa', 2.5)
            ->has('printerConfig')
        );
    }

    public function test_beranda_uses_isolated_zis_mobile_layout_and_returns_expected_inertia_props(): void
    {
        $masjidA = Masjid::where('code', 'AIK-BDG')->firstOrFail();
        $amil = $this->createAmilForMasjid($masjidA);

        $response = $this->actingAs($amil)->get('/zis/beranda');

        $response->assertStatus(200);
        $response->assertSee('zis-mobile.css', false);
        $response->assertDontSee('style.bundle.css', false);

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Zis/HomeScreen')
            ->where('masjid.id', $masjidA->id)
            ->has('summary', fn (Assert $s) => $s
                ->has('fitrahUang')
                ->has('fitrahJiwa')
                ->has('fitrahBerasKg')
                ->has('infakSedekah')
                ->has('txCount')
                ->has('mustahikTarget')
            )
            ->has('rates', fn (Assert $r) => $r
                ->where('fitrahUangPerJiwa', 45000)
                ->where('fitrahBerasKgPerJiwa', 2.5)
                ->has('receiptConfig')
                ->etc()
            )
            ->has('printerConfig', fn (Assert $p) => $p
                ->where('paperWidthMm', 58)
                ->has('deviceName')
                ->has('connected')
            )
            ->has('transactions')
        );
    }

    public function test_amil_is_strictly_scoped_to_assigned_masjid_and_cannot_access_other_masjid(): void
    {
        $masjidA = Masjid::where('code', 'AIK-BDG')->firstOrFail();
        $masjidB = Masjid::where('code', 'MAB-BDG')->firstOrFail();
        $amil = $this->createAmilForMasjid($masjidA);

        // Cannot switch to unassigned masjid
        $this->actingAs($amil)
            ->post('/zis/switch-masjid', ['masjidId' => $masjidB->id])
            ->assertStatus(403);

        // Cannot reprint transaction belonging to Masjid B
        $txB = ZisTransaction::where('masjid_id', $masjidB->id)->firstOrFail();
        $this->actingAs($amil)
            ->post("/zis/transactions/{$txB->id}/reprint")
            ->assertStatus(403);

        // Riwayat only returns Masjid A transactions
        $this->actingAs($amil)
            ->get('/zis/riwayat')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Zis/ReceiptScreen')
                ->where('masjid.id', $masjidA->id)
                ->where('transactions', function ($txs) use ($masjidA) {
                    foreach ($txs as $tx) {
                        if ($tx['masjidId'] !== $masjidA->id) {
                            return false;
                        }
                    }

                    return count($txs) > 0;
                })
            );
    }

    public function test_store_transaction_calculates_rates_scopes_masjid_and_writes_audit_log(): void
    {
        $masjidA = Masjid::where('code', 'AIK-BDG')->firstOrFail();
        $amil = $this->createAmilForMasjid($masjidA);

        $response = $this->actingAs($amil)->post('/zis/transactions', [
            'muzakkiName' => 'Budi Santoso',
            'phone' => '081234567890',
            'category' => 'fitrah_uang',
            'jiwaCount' => 4,
            'infakAmount' => 20000,
            'paymentMethod' => 'QRIS',
        ]);

        $response->assertRedirect('/zis/input');
        $response->assertSessionHas('lastTransaction');

        $this->assertDatabaseHas('zis_transactions', [
            'masjid_id' => $masjidA->id,
            'muzakki_name' => 'Budi Santoso',
            'jiwa_count' => 4,
            'zakat_uang_amount' => 180000,
            'infak_amount' => 20000,
            'total_uang' => 200000,
            'payment_method' => 'QRIS',
            'status' => 'LUNAS',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $amil->id,
            'action' => 'create',
            'module' => 'zis_mobile',
        ]);
    }

    public function test_reprint_and_settings_updates_persist_and_write_audit_logs(): void
    {
        $masjidA = Masjid::where('code', 'AIK-BDG')->firstOrFail();
        $amil = $this->createAmilForMasjid($masjidA);
        $txA = ZisTransaction::where('masjid_id', $masjidA->id)->firstOrFail();

        $this->actingAs($amil)
            ->postJson("/zis/transactions/{$txA->id}/reprint")
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'receiptNo' => $txA->receipt_no]);

        $this->actingAs($amil)
            ->put('/zis/settings/rates', [
                'fitrahUangPerJiwa' => 50000,
                'fitrahBerasKgPerJiwa' => 2.8,
            ])
            ->assertRedirect();

        $this->actingAs($amil)
            ->put('/zis/settings/receipt', [
                'headerTitle' => 'PANITIA ZIS AL-IKHLAS 1447H',
                'headerSubtitle' => 'Bandung Utara',
                'footerDua' => 'Barakallahu fiikum',
                'footerNote' => 'Terima kasih',
            ])
            ->assertRedirect();

        $this->actingAs($amil)
            ->put('/zis/settings/printer', [
                'deviceName' => 'BT-58-PRO',
                'connected' => true,
                'paperWidthMm' => 58,
            ])
            ->assertRedirect();

        $masjidA->refresh();
        $this->assertSame(50000, $masjidA->fitrah_uang_per_jiwa);
        $this->assertSame(2.8, $masjidA->fitrah_beras_kg_per_jiwa);
        $this->assertSame('PANITIA ZIS AL-IKHLAS 1447H', $masjidA->receipt_header_title);
        $this->assertSame('BT-58-PRO', $masjidA->printer_device_name);

        $this->assertSame(4, AuditLog::where('module', 'zis_mobile')->count());
    }
}
