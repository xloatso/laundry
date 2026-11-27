<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'nama_layanan' => 'Reguler',
                'aliases' => ['Cuci Kering'],
                'harga_per_kg' => 7000,
                'estimasi' => '3-4 hari',
            ],
            [
                'nama_layanan' => 'Ekspres',
                'aliases' => ['Cuci Setrika'],
                'harga_per_kg' => 12000,
                'estimasi' => '1-2 hari',
            ],
            [
                'nama_layanan' => 'Superkilat',
                'aliases' => ['Setrika'],
                'harga_per_kg' => 25000,
                'estimasi' => '5 jam selesai',
            ],
        ];

        foreach ($services as $service) {
            $layanan = Layanan::query()
                ->where('nama_layanan', $service['nama_layanan'])
                ->first();

            if (! $layanan) {
                $layanan = Layanan::query()
                    ->whereIn('nama_layanan', $service['aliases'])
                    ->first();
            }

            $attributes = [
                'nama_layanan' => $service['nama_layanan'],
                'harga_per_kg' => $service['harga_per_kg'],
                'estimasi' => $service['estimasi'],
            ];

            if ($layanan) {
                $layanan->update($attributes);
            } else {
                Layanan::create($attributes);
            }
        }
    }
}
