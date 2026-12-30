<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');
        $generated = false;

        if (! $password) {
            $password = Str::random(20);
            $generated = true;
        }

        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@wablast.test')],
            [
                'name' => 'Administrator',
                'password' => $password,
                'role' => 'admin',
            ]
        );

        if ($generated) {
            $this->command?->warn('Password admin dibuat acak (tidak disimpan di kode): '.$password);
            $this->command?->warn('Segera login dan ganti password melalui menu Ganti Password.');
        }
    }
}
