<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Atur jarak acak antar pesan menjadi 20-60 detik */
    public function up(): void
    {
        $now = now();

        foreach (['delay_min' => '20', 'delay_max' => '60'] as $key => $value) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'created_at' => $now, 'updated_at' => $now]
            );
        }
    }

    public function down(): void
    {
        //
    }
};
