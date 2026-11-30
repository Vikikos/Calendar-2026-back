<?php

namespace Database\Seeders;

use App\Models\Platform;
use Illuminate\Database\Seeder;

class PlatformSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $platforms = [
            [
                'name' => 'Disney+',
                'url' => 'https://www.disneyplus.com/',
            ],
            [
                'name' => 'Netflix',
                'url' => 'https://www.netflix.com/es',
            ],
            [
                'name' => 'Prime Video',
                'url' => 'https://www.primevideo.com/',
            ],
            [
                'name' => 'SkyShowTime',
                'url' => 'https://www.skyshowtime.com/',
            ],
            [
                'name' => 'HBO',
                'url' => 'https://www.hbomax.com/',
            ],
        ];

        foreach ($platforms as $platform) {
            Platform::updateOrCreate(
                ['name' => $platform['name']],
                $platform
            );
        }
    }
}
