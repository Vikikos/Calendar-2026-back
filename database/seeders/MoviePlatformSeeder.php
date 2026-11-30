<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MoviePlatformSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $moviePlatform = [
            [
                'movie_id' => 1, // Home Alone
                'platform_id' => 1, // Disney+
                'url' => 'https://www.disneyplus.com/es-es/browse/entity-45e4a68f-d9df-45f7-8e81-01b4ca5524e9',
            ],
            [
                'movie_id' => 2, // Noelle
                'platform_id' => 1, // Disney+
                'url' => 'https://www.disneyplus.com/es-es/browse/entity-6458da6b-6e9c-4507-87bf-0d8a3e04997d',
            ],
            [
                'movie_id' => 3, // Grinch
                'platform_id' => 1, // Disney+
                'url' => 'https://www.disneyplus.com/es-es/browse/entity-68346369-413b-4a07-b468-a539745f2ec7',
            ],
            [
                'movie_id' => 3, // Grinch
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/dp/amzn1.dv.gti.27a64f34-cff8-4707-90a1-cedd72e1b1ca?ref_=atv_cf_strg_wb',
            ],
            [
                'movie_id' => 3, // Grinch
                'platform_id' => 4, // SkyShowTime
                'url' => 'https://www.skyshowtime.com/watch/asset/movies/dr.-seuss-how-the-grinch-stole-christmas/3a5361e7-6d03-320d-8abb-823525e9f1f0?orig_ref=https://www.google.com/',
            ],
            [
                'movie_id' => 3, // Grinch
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/60000901?source=35&fromWatch=true',
            ],
            [
                'movie_id' => 4, // Last Christmas
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/dp/amzn1.dv.gti.9cb702a9-fea3-17e4-0571-289b976f3964?ref_=atv_cf_strg_wb',
            ],
            [
                'movie_id' => 4, // Last Christmas
                'platform_id' => 4, // SkyShowTime
                'url' => 'https://www.skyshowtime.com/watch/asset/movies/last-christmas/24908b90-a6aa-373e-afab-55c77c007194?orig_ref=https://www.google.com/',
            ],
            [
                'movie_id' => 5, // The Knight Before Christmas
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/81026188?source=35&fromWatch=true',
            ],
            [
                'movie_id' => 6, // A Christmas Prince
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/80160759?source=35&fromWatch=true',
            ],
            [
                'movie_id' => 7, // The Princess Switch
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/80242926?source=35&fromWatch=true',
            ],
            [
                'movie_id' => 8, // Falling for Christmas
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/81416312?source=35&fromWatch=true',
            ],
            [
                'movie_id' => 9, // Jingle Bell Heist
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/81928353?source=35&fromWatch=true',
            ],
            [
                'movie_id' => 10, // No Ritmo do Natal
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/81766198',
            ],
            [
                'movie_id' => 11, // Our Little Secret
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/81498404?source=35&fromWatch=true',
            ],
            [
                'movie_id' => 12, // Christmas Inheritance
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/80177441?source=35&fromWatch=true',
            ],
            [
                'movie_id' => 13, // The Holiday Calendar
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/80242446?source=35&fromWatch=true',
            ],
            [
                'movie_id' => 14, // Dashing Through the Snow
                'platform_id' => 1, // Disney+
                'url' => 'https://www.disneyplus.com/es-es/browse/entity-5ba6e611-e63d-45fe-bbcc-df5caf5158e3',
            ],
            [
                'movie_id' => 15, // Klaus
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/80183187',
            ],
            [
                'movie_id' => 16, // Holidate
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/81034553',
            ],
            [
                'movie_id' => 17, // Champagne Problems
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/81628146',
            ],
            [
                'movie_id' => 19, // Oh. What. Fun.
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/-/es/detail/0N6B8ETAPVIVT2P07E4I33QMVP',
            ],
            [
                'movie_id' => 20, // Hot Frosty
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/81764579?source=35&fromWatch=true',
            ],
            [
                'movie_id' => 21, // Something from Tiffany's
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/-/es/detail/0FMVVN35282618K61YWR5P3O3J',
            ],
            [
                'movie_id' => 22, // The Holiday
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/dp/amzn1.dv.gti.98a9f772-e3d7-5f3f-a440-71a33b7a05f7?ref_=atv_cf_strg_wb',
            ],
            [
                'movie_id' => 22, // The Holiday
                'platform_id' => 4, // SkyShowTime
                'url' => 'https://www.skyshowtime.com/watch/asset/movies/the-holiday/bbe4b1ae-0ba6-370f-a7a5-4982a52a17f7?orig_ref=https://www.google.com/',
            ],
            [
                'movie_id' => 23, // Jingle All the Way
                'platform_id' => 1, // Disney+
                'url' => 'https://www.disneyplus.com/es-es/browse/entity-8acc90ea-088e-4366-a7ec-7fbaa55b727d',
            ],
            [
                'movie_id' => 23, // Jingle All the Way
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/dp/amzn1.dv.gti.66a9f6b6-a88c-3d84-588c-f6606616c537?ref_=atv_cf_strg_wb',
            ],
            [
                'movie_id' => 24, // Deck the Halls
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/dp/amzn1.dv.gti.fca9f721-1abc-dd16-742d-cbd701bc27e3?ref_=atv_cf_strg_wb',
            ],
            [
                'movie_id' => 25, // Four Christmas
                'platform_id' => 1, // Disney+
                'url' => 'https://www.disneyplus.com/es-es/browse/entity-18a0b7a5-20df-4b78-ba9c-0f97b7c760b0',
            ],
            [
                'movie_id' => 26, // The 12 Dates of Christmas
                'platform_id' => 1, // Disney+
                'url' => 'https://www.disneyplus.com/es-es/browse/entity-da3e1c5d-3fce-4244-9a65-299f0af118cc',
            ],
            [
                'movie_id' => 27, // Guarding Stars
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/81749470?source=35&fromWatch=true',
            ],
            [
                'movie_id' => 28, // Clashing Through the Snow
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/detail/0TWROLY7CIQMYP2WBPM7XKZI6E',
            ],
            [
                'movie_id' => 29, // A Dog's Perfect Christmas
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/82090597',
            ],
            [
                'movie_id' => 18, // The Polar Express
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/70011200?source=35&fromWatch=true',
            ],
            [
                'movie_id' => 18, // The Polar Express
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/dp/amzn1.dv.gti.71df62ca-d7a1-4626-aa07-27836d37e8d9?ref_=atv_cf_strg_wb',
            ],
            [
                'movie_id' => 18, // The Polar Express
                'platform_id' => 5, // HBO
                'url' => 'https://www.hbomax.com/es/es/movie/f98c234d-660a-417e-9732-0d920d4b40f8',
            ],
            [
                'movie_id' => 18, // The Polar Express
                'platform_id' => 1, // Disney+
                'url' => 'https://www.disneyplus.com/es-es/browse/entity-9f3d33e9-e50e-4603-9218-5654b9982757',
            ],
            [
                'movie_id' => 30, // A Christmas Story Christmas
                'platform_id' => 5, // HBO
                'url' => 'https://www.hbomax.com/movie/4b7839b1-4ff5-4d69-8fee-b0f6798abf89',
            ],
            [
                'movie_id' => 31, // 8-Bit Christmas
                'platform_id' => 5, // HBO
                'url' => 'https://www.hbomax.com/movie/01d3fe24-a0ec-432f-bdd5-4c513472b528',
            ],
            [
                'movie_id' => 32, // A Hollywood Christmas
                'platform_id' => 5, // HBO
                'url' => 'https://www.hbomax.com/movie/f3fcc6df-5bc8-49c1-8a34-e01334b71aa9',
            ],
            [
                'movie_id' => 33, // Holiday Harmony
                'platform_id' => 5, // HBO
                'url' => 'https://www.hbomax.com/movie/96211448-5436-4047-b067-cad059edfc1a',
            ],
            [
                'movie_id' => 34, // The Family McMuller
                'platform_id' => 5, // HBO
                'url' => 'https://www.hbomax.com/movie/967569ba-6263-4431-9532-67215bc3288f',
            ],
            [
                'movie_id' => 35, // Too Close for Christmas
                'platform_id' => 4, // SkyShowTime
                'url' => 'https://www.skyshowtime.com/watch/asset/movies/sorpresa-en-navidad/fe213507-a778-38d5-8897-9cda7e96c785',
            ],
            [
                'movie_id' => 36, // A Merry Christmas Miracle
                'platform_id' => 4, // SkyShowTime
                'url' => 'https://www.skyshowtime.com/watch/asset/movies/navidad-y-otras-fiestas-a-evitar/9eb1bad7-a7f1-311b-8c31-c6e6ef61efa1',
            ],
            [
                'movie_id' => 37, // The Trouble with Mistletoe
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/detail/0QJSCRZNRDC7AO1QL8C5RAB0DW?ref_=atv_dp_amz_c_pZqpc5_1_2',
            ],
            [
                'movie_id' => 38, // Christmas is Cancelled
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/detail/0QS9ZP9NSNHS38CINS6BQKMSGM?ref_=atv_sr_fle_c_sra70a76_pvsearchresults_1_11',
            ],
            [
                'movie_id' => 39, // Your Christmas or Mine?
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/detail/0QMB2H9UMGKGMUI0HLPU4RX9ZX?ref_=atv_sr_fle_c_sra70a76_pvsearchresults_1_50',
            ],
            [
                'movie_id' => 40, // The Nine Kittens of Christmas
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/detail/0NV5INI4XQ4I8XRXE17A0L7O7L?ref_=atv_sr_fle_c_sra70a76_pvsearchresults_1_118',
            ],
            [
                'movie_id' => 41, // Santa Claus & Cia
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/detail/0JCC1F6S5SOCO4GL90XBPP08XL?ref_=atv_sr_fle_c_sra70a76_pvsearchresults_1_142',
            ],
            [
                'movie_id' => 42, // Red One
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/detail/0O5JW1U6LD332U8YHEMUUNPRKF?ref_=atv_sr_fle_c_sra70a76_pvsearchresults_1_187',
            ],
            [
                'movie_id' => 43, // Santa tell Me
                'platform_id' => 3, // Prime Video
                'url' => 'https://www.primevideo.com/detail/0IGQPDSSCE7BXQY3YYZCBBMB9X?ref_=atv_dp_amz_c_pZqpc5_1_4',
            ],
            [
                'movie_id' => 45, // My Secret Santa
                'platform_id' => 2, // Netflix
                'url' => 'https://www.netflix.com/es/title/81734567',
            ],
        ];

        foreach ($moviePlatform as $row) {
            DB::table('movie_platform')->updateOrInsert(
                [
                    'movie_id' => $row['movie_id'],
                    'platform_id' => $row['platform_id'],
                ],
                [
                    'url' => $row['url'],
                ]
            );
        }
    }
}