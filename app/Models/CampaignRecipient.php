<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignRecipient extends Model
{
    protected $fillable = [
        'campaign_id', 'contact_id', 'name', 'phone', 'message',
        'status', 'error', 'simulated', 'sent_at',
    ];

    protected $casts = [
        'simulated' => 'boolean',
        'sent_at' => 'datetime',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    /**
     * Filter rentang tanggal aktivitas penerima.
     * Tanggal acuan: sent_at bila sudah terkirim; jika belum (gagal/menunggu/dibatalkan),
     * pakai updated_at (waktu terakhir status diproses) agar pesan gagal tidak hilang dari laporan.
     */
    public function scopeActivityBetween($query, array $filters)
    {
        $from = $filters['date_from'] ?? null;
        $to = $filters['date_to'] ?? null;

        if ($from) {
            $query->where(function ($w) use ($from) {
                $w->whereDate('sent_at', '>=', $from)
                    ->orWhere(function ($q) use ($from) {
                        $q->whereNull('sent_at')->whereDate('updated_at', '>=', $from);
                    });
            });
        }

        if ($to) {
            $query->where(function ($w) use ($to) {
                $w->whereDate('sent_at', '<=', $to)
                    ->orWhere(function ($q) use ($to) {
                        $q->whereNull('sent_at')->whereDate('updated_at', '<=', $to);
                    });
            });
        }

        return $query;
    }

    public function getStatusLabelAttribute(): string
    {
        return [
            'pending' => 'Menunggu', 'sending' => 'Mengirim', 'sent' => 'Terkirim', 'failed' => 'Gagal', 'cancelled' => 'Dibatalkan',
        ][$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return [
            'pending' => 'warning', 'sending' => 'info', 'sent' => 'success', 'failed' => 'danger', 'cancelled' => 'secondary',
        ][$this->status] ?? 'secondary';
    }
}
