<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignRecipient;
use App\Services\BlastService;
use App\Services\CampaignExport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $base = $this->query($filters);

        $summary = ['campaigns' => (clone $base)->count()];

        $recipients = CampaignRecipient::query()
            ->whereIn('campaign_id', (clone $base)->select('id'));
        if ($filters['active']) {
            $recipients->activityBetween($filters);
        }
        $counts = $recipients->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        $summary['total'] = (int) $counts->sum();
        $summary['sent'] = (int) ($counts['sent'] ?? 0);
        $summary['failed'] = (int) ($counts['failed'] ?? 0);
        $summary['pending'] = (int) (($counts['pending'] ?? 0) + ($counts['sending'] ?? 0));
        $summary['rate'] = ($summary['sent'] + $summary['failed']) > 0
            ? (int) round($summary['sent'] / ($summary['sent'] + $summary['failed']) * 100)
            : 0;

        $campaigns = (clone $base)
            ->latest()
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('campaigns.index', compact('campaigns', 'filters', 'summary'));
    }

    public function export(Request $request, CampaignExport $exporter)
    {
        $filters = $this->filters($request);
        $campaigns = $this->query($filters)->latest()->orderByDesc('id')->get();

        if ($campaigns->isEmpty()) {
            return back()->with('error', 'Tidak ada riwayat pesan pada filter tanggal tersebut.');
        }

        // Batasi jumlah baris detail agar proses ekspor tidak kehabisan memori/timeout.
        $detailCount = (int) $campaigns->sum('filtered_count');
        if ($detailCount > CampaignExport::MAX_DETAIL_ROWS) {
            return back()->with('error', 'Data terlalu banyak untuk diekspor ('.$detailCount.' baris; maksimal '
                .CampaignExport::MAX_DETAIL_ROWS.'). Persempit rentang tanggal, lalu coba lagi.');
        }

        return $exporter->download($campaigns, $filters);
    }

    public function show(Campaign $campaign)
    {
        $counts = $campaign->recipients()
            ->selectRaw('status, count(*) as c')
            ->groupBy('status')
            ->pluck('c', 'status');

        $recipients = $campaign->recipients()->orderBy('id')->paginate(50);

        return view('campaigns.show', compact('campaign', 'counts', 'recipients'));
    }

    public function cancel(Campaign $campaign)
    {
        DB::transaction(function () use ($campaign) {
            $locked = Campaign::whereKey($campaign->id)->lockForUpdate()->first();

            if (! $locked || $locked->status !== 'running') {
                return;
            }

            $locked->update(['status' => 'cancelled']);
            $locked->recipients()->whereIn('status', ['pending', 'sending'])->update([
                'status' => 'cancelled',
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Campaign dibatalkan.');
    }

    public function retry(Campaign $campaign, BlastService $blast)
    {
        $result = DB::transaction(function () use ($campaign, $blast) {
            $locked = Campaign::whereKey($campaign->id)->lockForUpdate()->first();

            if (! $locked) {
                return ['error' => 'Tidak ada pesan gagal.'];
            }
            if ($locked->status === 'running') {
                return ['error' => 'Campaign masih berjalan.'];
            }

            $failed = $locked->recipients()
                ->where('status', 'failed')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($failed->isEmpty()) {
                return ['error' => 'Tidak ada pesan gagal.'];
            }

            $locked->recipients()
                ->whereIn('id', $failed->pluck('id')->all())
                ->update([
                    'status' => 'pending',
                    'error' => null,
                    'sent_at' => null,
                    'updated_at' => now(),
                ]);
            $locked->update(['status' => 'running']);

            // Dispatch job dalam transaksi yang sama agar status & antrean konsisten.
            $notScheduled = $blast->schedule($locked, $failed);

            return ['count' => $failed->count(), 'notScheduled' => $notScheduled];
        });

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        if ($result['notScheduled'] > 0) {
            return back()->with('error', $result['notScheduled'].' pesan gagal dijadwalkan ulang karena kendala antrean. Periksa riwayat/log.');
        }

        return back()->with('success', $result['count'].' pesan gagal dijadwalkan ulang.');
    }

    public function destroy(Campaign $campaign)
    {
        $title = $campaign->title;
        $campaign->delete();

        return back()->with('success', 'Riwayat "'.$title.'" berhasil dihapus.');
    }

    public function destroyAll(Request $request)
    {
        $filters = $this->filters($request);
        $filteredRequested = $request->boolean('filtered');

        if ($filteredRequested && ! $filters['active']) {
            return back()->with('error', 'Pilih rentang tanggal terlebih dahulu untuk menghapus riwayat terfilter.');
        }

        $onlyFiltered = $filteredRequested && $filters['active'];

        $query = $onlyFiltered
            ? $this->scopeCampaignSentDate(Campaign::query(), $filters)
            : Campaign::query();

        $count = $query->count();

        if ($count === 0) {
            return back()->with('error', 'Tidak ada riwayat yang bisa dihapus.');
        }

        $query->delete();

        return back()->with('success', $count.' riwayat pesan berhasil dihapus.'
            .($onlyFiltered ? ' (sesuai filter tanggal).' : '.'));
    }

    /** Validasi dan normalisasi filter tanggal kirim. */
    private function filters(Request $request): array
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
        ], [
            'date_from.date_format' => 'Tanggal awal tidak valid.',
            'date_to.date_format' => 'Tanggal akhir tidak valid.',
            'date_to.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $filters = [
            'date_from' => $validated['date_from'] ?? null,
            'date_to' => $validated['date_to'] ?? null,
        ];
        $filters['active'] = (bool) ($filters['date_from'] || $filters['date_to']);

        return $filters;
    }

    /** Query ringkasan campaign beserta agregat status dan waktu kirim sesuai filter. */
    private function query(array $filters): Builder
    {
        $scoped = fn ($q) => $this->scopeRecipientSentDate($q, $filters);

        $query = Campaign::query()
            ->withCount([
                'recipients as filtered_count' => $scoped,
                'recipients as sent_count' => fn ($q) => $scoped($q)->where('status', 'sent'),
                'recipients as failed_count' => fn ($q) => $scoped($q)->where('status', 'failed'),
            ])
            ->withMin(['recipients as first_sent_at' => $scoped], 'sent_at')
            ->withMax(['recipients as last_sent_at' => $scoped], 'sent_at')
            ->withCasts([
                'first_sent_at' => 'datetime',
                'last_sent_at' => 'datetime',
            ]);

        return $this->scopeCampaignSentDate($query, $filters);
    }

    /** Campaign yang memiliki pesan dengan waktu kirim di dalam rentang. */
    private function scopeCampaignSentDate(Builder $query, array $filters): Builder
    {
        if (! $filters['active']) {
            return $query;
        }

        return $query->whereHas('recipients', function ($q) use ($filters) {
            $this->scopeRecipientSentDate($q, $filters);
        });
    }

    /**
     * Batasi baris penerima berdasarkan tanggal aktivitas: sent_at bila sudah terkirim,
     * atau updated_at untuk status gagal/menunggu/dibatalkan (sent_at masih NULL).
     */
    private function scopeRecipientSentDate(Builder|Relation $query, array $filters): Builder|Relation
    {
        $query->activityBetween($filters);

        return $query;
    }
}
