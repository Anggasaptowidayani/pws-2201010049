<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        // kode kota => daftar [kode kecamatan, nama kecamatan]
        $data = [
            '32.71' => [
                ['32.71.01', 'Bogor Selatan'],
                ['32.71.02', 'Bogor Timur'],
            ],
            '32.73' => [
                ['32.73.01', 'Bandung Kulon'],
                ['32.73.02', 'Babakan Ciparay'],
            ],
            '32.75' => [
                ['32.75.01', 'Pondok Gede'],
                ['32.75.02', 'Jatiasih'],
            ],
            '32.76' => [
                ['32.76.01', 'Pancoran Mas'],
                ['32.76.02', 'Cimanggis'],
            ],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as [$code, $name]) {
                District::create([
                    'city_id' => $city->id,
                    'code'    => $code,
                    'name'    => $name,
                ]);
            }
        }
    }
}