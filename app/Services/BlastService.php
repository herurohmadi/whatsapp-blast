<?php

namespace App\Services;

use App\Jobs\SendWhatsAppMessage;
use App\Models\Campaign;
use App\Models\CampaignRecipient;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

class BlastService
{
    /** Batas pesan nyata per hari dari Pengaturan */
    public function dailyLimit(): int
    {
        return max(1, (int) Setting::get('daily_limit'));
    }

    /** Pesan nyata yang benar-benar sudah terkirim hari ini (bukan simulasi) */
    public function sentRealToday(): int
    {
        return CampaignRecipient::where('status', 'sent')
            ->where('simulated', false)
            ->whereDate('sent_at', today())
            ->count();
    }

    /**
     * Pesan nyata yang masih menunggu di antrean (sudah dijadwalkan, belum terkirim).
     * Ikut dihitung agar beberapa campaign tidak melampaui batas harian.
     */
    public function pendingRealCount(): int
    {
        return CampaignRecipient::whereIn('status', ['pending', 'sending'])
            ->where('simulated', false)
            ->whereHas('campaign', fn ($q) => $q->where('status', 'running'))
            ->count();
    }

    /** Sisa kuota untuk campaign baru: batas harian - terkirim hari ini - yang masih antre */
    public function remainingToday(): int
    {
        return max(0, $this->dailyLimit() - $this->sentRealToday() - $this->pendingRealCount());
    }

    /** Dipakai job saat benar-benar mengirim: cukup berdasarkan yang sudah terkirim hari ini */
    public function canSendMoreToday(): bool
    {
        return $this->sentRealToday() < $this->dailyLimit();
    }

    /** Rentang delay acak antar pesan (detik). Minimal 20 detik, maksimal minimal 5 detik di atasnya. */
    public function delayRange(): array
    {
        $min = max(20, (int) Setting::get('delay_min'));
        $max = max($min + 5, (int) Setting::get('delay_max'));

        return [$min, $max];
    }

    public function renderMessage(string $template, string $name, string $phone): string
    {
        return str_ireplace(['{nama}', '{nomor}'], [$name, $phone], $template);
    }

    /**
     * Buat campaign + penerima, lalu jadwalkan pengiriman.
     * Status mode simulasi disimpan per penerima saat pembuatan (snapshot),
     * sehingga perubahan Pengaturan di tengah antrean tidak mengubah perilaku campaign ini.
     */
    public function create(string $title, string $message, Collection $contacts, bool $simulation = false): Campaign
    {
        return DB::transaction(function () use ($title, $message, $contacts, $simulation) {
            $campaign = Campaign::create([
                'title' => $title,
                'message' => $message,
                'status' => 'running',
                'total' => $contacts->count(),
            ]);

            $now = now();
            $rows = $contacts->map(fn ($c) => [
                'campaign_id' => $campaign->id,
                'contact_id' => $c->id,
                'name' => $c->name,
                'phone' => $c->phone,
                'message' => $this->renderMessage($message, $c->name, $c->phone),
                'status' => 'pending',
                'simulated' => $simulation,
                'created_at' => $now,
                'updated_at' => $now,
            ])->all();

            CampaignRecipient::insert($rows);

            // Dispatch job di transaksi yang sama: campaign, penerima, dan job masuk atomik.
            $this->schedule($campaign, $campaign->recipients()->orderBy('id')->get());

            return $campaign;
        });
    }

    /**
     * Jadwalkan job satu per satu dengan delay acak + jeda antar batch.
     * Mengembalikan jumlah penerima yang gagal dijadwalkan (0 jika semua berhasil).
     */
    public function schedule(Campaign $campaign, Collection $recipients): int
    {
        [$min, $max] = $this->delayRange();
        $batch = max(1, (int) Setting::get('batch_size'));
        $pause = max(0, (int) Setting::get('batch_pause')) * 60;

        $offset = 0;
        $items = $recipients->values();

        foreach ($items as $i => $recipient) {
            if ($i > 0) {
                $offset += random_int($min, $max);
                if ($i % $batch === 0) {
                    $offset += $pause;
                }
            }

            try {
                SendWhatsAppMessage::dispatch($recipient->id)->delay(now()->addSeconds($offset));
            } catch (Throwable $e) {
                report($e);

                // Tandai penerima ini dan sisanya gagal agar campaign tidak menggantung selamanya.
                $remainingIds = $items->slice($i)->pluck('id')->all();
                DB::transaction(function () use ($campaign, $remainingIds, $e) {
                    $lockedCampaign = Campaign::whereKey($campaign->id)->lockForUpdate()->first();

                    CampaignRecipient::whereIn('id', $remainingIds)
                        ->whereIn('status', ['pending', 'sending'])
                        ->update([
                            'status' => 'failed',
                            'error' => 'Gagal menjadwalkan pengiriman: '.mb_substr($e->getMessage(), 0, 300),
                            'updated_at' => now(),
                        ]);
                    $lockedCampaign?->refreshStatus();
                });

                return count($remainingIds);
            }
        }

        return 0;
    }
}
