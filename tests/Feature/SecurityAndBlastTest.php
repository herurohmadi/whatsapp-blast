<?php

namespace Tests\Feature;

use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingController;
use App\Jobs\SendWhatsAppMessage;
use App\Models\Campaign;
use App\Models\CampaignRecipient;
use App\Models\Contact;
use App\Models\ContactGroup;
use App\Models\Setting;
use App\Models\User;
use App\Services\BlastService;
use App\Services\WhatsAppGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FakeGateway extends WhatsAppGateway
{
    public array $calls = [];

    public $onSend = null;

    public function __construct(private string $state = 'ready')
    {
    }

    public function status(float $timeout = 6): array
    {
        return ['status' => $this->state, 'name' => 'Test', 'number' => '628'];
    }

    public function send(string $phone, string $message): array
    {
        $this->calls[] = [$phone, $message];
        if ($this->onSend) {
            ($this->onSend)($phone, $message);
        }

        return ['success' => true, 'message' => 'OK', 'id' => 'fake-1'];
    }
}

class SecurityAndBlastTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'admin'): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $role.'@example.test',
            'password' => Hash::make('secret-password'),
            'role' => $role,
        ]);
    }

    private function campaign(string $status = 'running'): Campaign
    {
        return Campaign::create(['title' => 'Uji', 'message' => 'Halo', 'status' => $status, 'total' => 1]);
    }

    private function recipient(Campaign $campaign, array $attrs = []): CampaignRecipient
    {
        return $campaign->recipients()->create(array_merge([
            'contact_id' => null,
            'name' => 'Uji',
            'phone' => '628111111111',
            'message' => 'Halo',
            'status' => 'pending',
            'simulated' => false,
        ], $attrs));
    }

    public function test_role_membatasi_halaman_sensitif(): void
    {
        $operator = $this->user('operator');
        $this->actingAs($this->user('admin'))->get('/settings')->assertOk();
        $this->actingAs($operator)->get('/settings')->assertForbidden();
        $this->actingAs($operator)->get('/users')->assertForbidden();
    }

    public function test_login_dibatasi_setelah_lima_percobaan(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'admin@wablast.test', 'password' => 'salah'])->assertRedirect();
        }

        $this->post('/login', ['email' => 'admin@wablast.test', 'password' => 'salah'])->assertStatus(429);
    }

    public function test_job_simulasi_tidak_memanggil_gateway(): void
    {
        $campaign = $this->campaign();
        $recipient = $this->recipient($campaign, ['simulated' => true]);
        $gateway = new FakeGateway();

        (new SendWhatsAppMessage($recipient->id))->handle($gateway, app(BlastService::class));

        $recipient->refresh();
        $this->assertSame('sent', $recipient->status);
        $this->assertCount(0, $gateway->calls);
        $this->assertSame('completed', $campaign->fresh()->status);
    }

    public function test_pembatalan_saat_pengiriman_tidak_ditimpa_status_sent(): void
    {
        $campaign = $this->campaign();
        $recipient = $this->recipient($campaign);
        $gateway = new FakeGateway();
        $gateway->onSend = function () use ($campaign, $recipient) {
            Campaign::whereKey($campaign->id)->update(['status' => 'cancelled']);
            CampaignRecipient::whereKey($recipient->id)->update(['status' => 'cancelled', 'updated_at' => now()]);
        };

        (new SendWhatsAppMessage($recipient->id))->handle($gateway, app(BlastService::class));

        $this->assertSame('cancelled', $recipient->fresh()->status);
    }

    public function test_kuota_menghitung_pending_dan_sending_nyata(): void
    {
        Setting::put('daily_limit', 5);
        $blast = app(BlastService::class);
        $this->assertSame(5, $blast->remainingToday());

        $campaign = $this->campaign();
        $a = $this->recipient($campaign);
        $this->recipient($campaign, ['simulated' => true]);
        $this->assertSame(4, $blast->remainingToday());

        $a->update(['status' => 'sending']);
        $this->assertSame(4, $blast->remainingToday());
    }

    public function test_import_csv_aman_dan_mime_excel_diterima(): void
    {
        $csv = "nama;nomor;grup\n"
            .'Budi;081234500001;'.str_repeat('G', 120)."\n"
            .str_repeat('N', 101).";081234500002;Grup\n"
            ."Duplikat;081234500001;Grup\n"
            ."Invalid;123;Grup\n";
        $tmp = tempnam(sys_get_temp_dir(), 'csv');
        file_put_contents($tmp, $csv);
        $file = new UploadedFile($tmp, 'kontak.csv', 'application/vnd.ms-excel', null, true);

        $request = Request::create('/contacts/import', 'POST', [], [], ['file' => $file]);
        app(ContactController::class)->import($request);

        $this->assertSame(1, Contact::count());
        $this->assertTrue(ContactGroup::where('name', str_repeat('G', 100))->exists());
        @unlink($tmp);
    }

    public function test_dashboard_dan_api_key_tidak_bocor(): void
    {
        Setting::put('api_key', 'rahasia-sekali');
        $campaign = $this->campaign('completed');
        $this->recipient($campaign, ['status' => 'sent', 'simulated' => true, 'sent_at' => now()]);
        $this->recipient($campaign, ['status' => 'sent', 'sent_at' => now()]);

        $gateway = new FakeGateway('offline');
        $stats = app(DashboardController::class)->index($gateway)->getData()['stats'];
        $this->assertSame(1, $stats['terkirim']);

        $html = $this->actingAs($this->user('admin'))->get('/settings')->assertOk()->getContent();
        $this->assertStringNotContainsString('rahasia-sekali', $html);
    }

    public function test_update_setting_api_key_kosong_mempertahankan_nilai_lama(): void
    {
        Setting::put('api_key', 'kunci-lama');

        $request = Request::create('/settings', 'POST', [
            'gateway_url' => 'http://127.0.0.1:3000',
            'api_key' => '',
            'delay_min' => 20,
            'delay_max' => 60,
            'batch_size' => 20,
            'batch_pause' => 5,
            'daily_limit' => 200,
        ]);
        $request->setLaravelSession(app('session.store'));
        app(SettingController::class)->update($request);

        $this->assertSame('kunci-lama', Setting::get('api_key'));
    }

    public function test_hapus_riwayat_terfilter_tanpa_tanggal_ditolak(): void
    {
        $campaign = $this->campaign('completed');

        $request = Request::create('/campaigns', 'DELETE', ['filtered' => 1]);
        $request->setLaravelSession(app('session.store'));
        $request->setUserResolver(fn () => $this->user('admin'));

        app(CampaignController::class)->destroyAll($request);

        $this->assertDatabaseHas('campaigns', ['id' => $campaign->id]);
        $this->assertSame(0, DB::table('jobs')->count());
    }
}
