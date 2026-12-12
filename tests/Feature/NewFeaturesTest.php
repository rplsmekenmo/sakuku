<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NewFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_receives_unique_10_digit_public_id_on_creation(): void
    {
        $userA = User::factory()->create(['email' => 'usera@gmail.com']);
        $userB = User::factory()->create(['email' => 'userb@gmail.com']);

        $this->assertMatchesRegularExpression('/^\d{10}$/', $userA->public_id);
        $this->assertMatchesRegularExpression('/^\d{10}$/', $userB->public_id);
        $this->assertNotEquals($userA->public_id, $userB->public_id);
    }

    public function test_user_can_view_and_update_settings_profile_and_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'settings@gmail.com',
            'password' => Hash::make('OldPassword123!'),
        ]);

        $this->actingAs($user);

        $this->get(route('user.settings.index'))
            ->assertOk()
            ->assertSee($user->public_id);

        $this->put(route('user.settings.profile'), [
            'name' => 'Nama Baru',
        ])->assertRedirect(route('user.settings.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
        ]);

        $this->put(route('user.settings.password'), [
            'current_password' => 'OldPassword123!',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertRedirect(route('user.settings.index'));

        $this->assertTrue(Hash::check('NewPassword123!', $user->fresh()->password));
    }

    public function test_user_can_view_own_wallet_detail_and_not_others(): void
    {
        $userA = User::factory()->create(['email' => 'a@gmail.com']);
        $userB = User::factory()->create(['email' => 'b@gmail.com']);

        $walletA = Wallet::create([
            'user_id' => $userA->id,
            'name' => 'Dompet Pribadi A',
            'type' => 'bank',
            'initial_balance' => 250000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        $walletB = Wallet::create([
            'user_id' => $userB->id,
            'name' => 'Dompet Pribadi B',
            'type' => 'cash',
            'initial_balance' => 100000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        $this->actingAs($userA)
            ->get(route('user.wallets.show', $walletA))
            ->assertOk()
            ->assertSee('Dompet Pribadi A')
            ->assertSee('250.000');

        $this->actingAs($userA)
            ->get(route('user.wallets.show', $walletB))
            ->assertNotFound();
    }

    public function test_header_notifications_detect_over_budget_alerts(): void
    {
        $user = User::factory()->create(['email' => 'notif@gmail.com']);

        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Dompet Utama',
            'type' => 'cash',
            'initial_balance' => 500000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        Budget::create([
            'user_id' => $user->id,
            'name' => 'Makan Bulanan',
            'amount' => 100000,
            'period' => 'monthly',
            'start_date' => now()->startOfMonth()->toDateString(),
            'is_active' => true,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'type' => 'expense',
            'title' => 'Belanja Besar',
            'amount' => 120000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('user.dashboard'));

        $response->assertOk();
        $response->assertSee('Over Budget: Makan Bulanan');
    }

    public function test_user_can_export_report_to_pdf_and_excel(): void
    {
        $user = User::factory()->create(['email' => 'export@gmail.com']);
        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Dompet Export',
            'type' => 'cash',
            'initial_balance' => 100000,
            'currency' => 'IDR',
            'is_active' => true,
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'type' => 'income',
            'title' => 'Gaji Export',
            'amount' => 500000,
            'transaction_date' => now()->toDateString(),
        ]);

        $this->actingAs($user);

        $pdfResponse = $this->get(route('user.reports.export.pdf', ['period' => 'month']));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        $excelResponse = $this->get(route('user.reports.export.excel', ['period' => 'month']));
        $excelResponse->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $excelResponse->headers->get('content-disposition'));
    }

    public function test_report_supports_day_week_month_year_periods_and_calendar_renders(): void
    {
        $user = User::factory()->create(['email' => 'insights@gmail.com']);
        $this->actingAs($user);

        foreach (['day', 'week', 'month', 'year'] as $period) {
            $this->get(route('user.reports.index', ['period' => $period]))
                ->assertOk()
                ->assertSee('Tingkat Tabungan');
        }

        $this->get(route('user.financial-calendar.index'))
            ->assertOk()
            ->assertSee('Ringkasan Tanggal Terpilih');
    }

    public function test_pwa_assets_and_dashboard_install_trigger_are_configured(): void
    {
        $this->assertFileExists(public_path('manifest.webmanifest'));
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('icons/icon-192.png'));
        $this->assertFileExists(public_path('icons/icon-512.png'));

        $manifest = json_decode((string) file_get_contents(public_path('manifest.webmanifest')), true);
        $this->assertIsArray($manifest);
        $this->assertSame('SakuKu', $manifest['short_name']);

        $user = User::factory()->create(['email' => 'pwa@gmail.com']);

        $response = $this->actingAs($user)->get(route('user.dashboard'));

        $response->assertOk();
        $response->assertSee('manifest.webmanifest', false);
        $response->assertSee('id="pwaInstallBtn"', false);
        $response->assertSee('Pasang Aplikasi');
        $response->assertSee('aurora-bg-layer', false);
        $response->assertSee('id="pwaInstallGuideModal"', false);
    }
}
