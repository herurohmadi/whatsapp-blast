<?php

namespace App\Jobs;

use App\Models\Campaign;
use App\Models\CampaignRecipient;
use App\Services\BlastService;
use App\Services\WhatsAppGateway;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Throwable;

class SendWhatsAppMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Jangan diulang otomatis supaya tidak terkirim dobel */
    public int $tries = 1;

    public function __construct(public int $recipientId) {}

    public function handle(WhatsAppGateway $wa, BlastService $blast): void
    {
        // Klaim atomik pending -> sending di dalam transaksi + lock baris.
        // Jika campaign dibatalkan sebelum klaim, job tidak mengirim apa pun.
        $recipient = DB::transaction(function () {
            $recipient = CampaignRecipient::with('campaign')->lockForUpdate()->find($this->recipientId);

            if (! $recipient || $recipient->status !== 'pending') {
                return null;
            }

            $campaign = $recipient->campaign;
            if (! $campaign || $campaign->status !== 'running') {
                return null; // campaign dibatalkan
            }

            $recipient->update(['status' => 'sending']);

            return $recipient;
        });

        if (! $recipient) {
            return;
        }

        // Cek ulang sesaat sebelum memanggil gateway untuk menutup celah pembatalan.
        $fresh = CampaignRecipient::with('campaign')->find($recipient->id);
        if (! $fresh || $fresh->status !== 'sending' || ! $fresh->campaign || $fresh->campaign->status !== 'running') {
            return;
        }

        $recipient = $fresh;

        // Snapshot mode simulasi diambil dari recipient (ditetapkan saat campaign dibuat),
        // bukan dari Pengaturan saat job berjalan.
        if ($recipient->simulated) {
            $this->finish($recipient, 'sent', 'Mode simulasi (pesan tidak dikirim)', now());
        } elseif (! $blast->canSendMoreToday()) {
            $this->finish($recipient, 'failed', 'Batas pesan harian tercapai');
        } else {
            $result = $wa->send($recipient->phone, $recipient->message);

            if ($result['success']) {
                $this->finish($recipient, 'sent', null, now());
            } else {
                $this->finish($recipient, 'failed', mb_substr($result['message'], 0, 500));
            }
        }
    }

    /**
     * Finalisasi hanya jika status masih 'sending'. Jika user sudah membatalkan
     * (status menjadi 'cancelled'), update tidak menimpa status pembatalan.
     */
    private function finish(CampaignRecipient $recipient, string $status, ?string $error, mixed $sentAt = null): void
    {
        DB::transaction(function () use ($recipient, $status, $error, $sentAt) {
            // Kunci campaign lebih dulu (urutan lock sama dengan cancel/retry) untuk menghindari deadlock.
            $campaign = Campaign::whereKey($recipient->campaign_id)->lockForUpdate()->first();

            $updated = CampaignRecipient::where('id', $recipient->id)
                ->where('status', 'sending')
                ->update([
                    'status' => $status,
                    'error' => $error,
                    'sent_at' => $sentAt,
                    'updated_at' => now(),
                ]);

            if ($updated && $campaign) {
                $campaign->refreshStatus();
            }
        });
    }

    public function failed(Throwable $e): void
    {
        $recipient = CampaignRecipient::with('campaign')->find($this->recipientId);

        if (! $recipient || ! in_array($recipient->status, ['pending', 'sending'], true)) {
            return;
        }

        DB::transaction(function () use ($recipient, $e) {
            $campaign = Campaign::whereKey($recipient->campaign_id)->lockForUpdate()->first();

            $updated = CampaignRecipient::where('id', $recipient->id)
                ->whereIn('status', ['pending', 'sending'])
                ->update([
                    'status' => 'failed',
                    'error' => mb_substr($e->getMessage(), 0, 500),
                    'sent_at' => null,
                    'updated_at' => now(),
                ]);

            if ($updated && $campaign) {
                $campaign->refreshStatus();
            }
        });
    }
}
