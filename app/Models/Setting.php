<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /** Nilai bawaan jika belum pernah disimpan */
    public static function defaults(): array
    {
        return [
            'gateway_url' => 'http://127.0.0.1:3000',
            'api_key' => '',
            'sender_number' => '',   // nomor WA pengirim (untuk referensi/tampilan)
            'delay_min' => '20',   // detik (minimal 20)
            'delay_max' => '60',   // detik
            'batch_size' => '20',   // jumlah pesan sebelum jeda panjang
            'batch_pause' => '5',    // menit jeda antar batch
            'daily_limit' => '200',  // maks pesan per hari
            'simulation_mode' => '0',    // 1 = tidak benar-benar kirim
            'auto_start' => '0',    // 1 = jalankan gateway & antrian otomatis (opsional, default nonaktif)
        ];
    }

    public static function get(string $key, $default = null)
    {
        $value = static::where('key', $key)->value('value');

        if ($value !== null) {
            return $value;
        }

        return $default ?? (static::defaults()[$key] ?? null);
    }

    public static function put(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
    }

    /** Semua pengaturan (default + yang tersimpan) */
    public static function allValues(): array
    {
        return array_merge(static::defaults(), static::pluck('value', 'key')->toArray());
    }
}
