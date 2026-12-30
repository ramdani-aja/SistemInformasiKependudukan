<?php

namespace Database\Seeders;

use App\Models\Komplek;
use App\Models\Peta;
use Illuminate\Database\Seeder;

class PetaSeeder extends Seeder
{
    public function run(): void
    {
        $batasArea = [
            [-6.731752, 106.807851],
            [-6.732381, 106.808948],
            [-6.733204, 106.808517],
            [-6.732576, 106.807402],
        ];

        $centerLat = -6.73247825;
        $centerLng = 106.80817950;

        foreach (['E1', 'E2', 'E3'] as $namaKomplek) {
            $komplek = Komplek::firstOrCreate([
                'nama_komplek' => $namaKomplek,
            ]);

            Peta::updateOrCreate(
                ['komplek_id' => $komplek->id],
                [
                    'center_latitude' => $centerLat,
                    'center_longitude' => $centerLng,
                    'zoom_level' => 18,
                    'batas_area' => $batasArea,
                ]
            );
        }
    }
}
