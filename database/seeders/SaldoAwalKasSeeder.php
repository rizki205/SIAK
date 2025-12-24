<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SaldoAwalKas;

class SaldoAwalKasSeeder extends Seeder
{
    public function run()
    {
        SaldoAwalKas::create([
            'tahun' => date('Y'),
            'jumlah' => 215000000
        ]);
    }
}