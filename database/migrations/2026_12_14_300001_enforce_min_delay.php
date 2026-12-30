<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Pastikan delay yang sudah tersimpan memenuhi batas baru (minimal 20 detik) */
    public function up(): void
    {
        // Portable untuk semua driver database (tanpa CAST ... AS UNSIGNED khas MySQL).
        $delayMin = DB::table('settings')->where('key', 'delay_min')->value('value');
        if ($delayMin !== null && (int) $delayMin < 20) {
            DB::table('settings')->where('key', 'delay_min')->update(['value' => '20']);
        }

        $delayMax = DB::table('settings')->where('key', 'delay_max')->value('value');
        if ($delayMax !== null && (int) $delayMax < 25) {
            DB::table('settings')->where('key', 'delay_max')->update(['value' => '40']);
        }
    }

    public function down(): void
    {
        //
    }
};
