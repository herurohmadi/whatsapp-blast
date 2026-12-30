<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = ['title', 'message', 'status', 'total'];

    protected $casts = [
        'last_sent_at' => 'datetime',
        'first_sent_at' => 'datetime',
    ];

    public function recipients()
    {
        return $this->hasMany(CampaignRecipient::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return ['running' => 'Berjalan', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return ['running' => 'primary', 'completed' => 'success', 'cancelled' => 'secondary'][$this->status] ?? 'secondary';
    }

    /** Tandai selesai jika tidak ada lagi penerima yang menunggu */
    public function refreshStatus(): void
    {
        $this->refresh();

        if ($this->status === 'running' && ! $this->recipients()->whereIn('status', ['pending', 'sending'])->exists()) {
            $this->update(['status' => 'completed']);
        }
    }
}
