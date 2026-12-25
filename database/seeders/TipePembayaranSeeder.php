<?php

namespace Database\Seeders;

use App\Models\TipePembayaran;
use Illuminate\Database\Seeder;

class TipePembayaranSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Transfer Bank', 'E-Wallet', 'Cash'] as $nama) {
            TipePembayaran::firstOrCreate(['nama' => $nama]);
        }
    }
}
