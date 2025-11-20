<?php

namespace Database\Seeders;

use App\Models\Diskon;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DiskonSeeder extends Seeder
{
    public function run(): void
    {
        $diskons = [
            [
                'nama_diskon' => 'Diskon Tahun Baru 10%',
                'persentase_diskon' => 10,
                'minimum_belanja' => 50000,
                'tanggal_mulai' => Carbon::now()->subDays(5),
                'tanggal_berakhir' => Carbon::now()->addDays(30)
            ],
            [
                'nama_diskon' => 'Member Setia 15%',
                'persentase_diskon' => 15,
                'minimum_belanja' => 100000,
                'tanggal_mulai' => Carbon::now()->subDays(10),
                'tanggal_berakhir' => Carbon::now()->addDays(60)
            ],
            [
                'nama_diskon' => 'Flash Sale 20%',
                'persentase_diskon' => 20,
                'minimum_belanja' => 75000,
                'tanggal_mulai' => Carbon::now(),
                'tanggal_berakhir' => Carbon::now()->addDays(15)
            ],
        ];

        foreach ($diskons as $diskon) {
            Diskon::create($diskon);
        }
    }
}
