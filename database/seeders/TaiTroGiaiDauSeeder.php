<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TaiTroGiaiDau;

class TaiTroGiaiDauSeeder extends Seeder
{
    public function run(): void
    {
        $taiTros = [
            // Giải 1 - VCS Spring 2025 CS2
            [
                'id_nha_tai_tro' => 1, // Razer
                'id_giai_dau'    => 1,
                'tong_tai_tro'   => 100000000, // 100 triệu
            ],
            [
                'id_nha_tai_tro' => 3, // Red Bull
                'id_giai_dau'    => 1,
                'tong_tai_tro'   => 50000000, // 50 triệu
            ],
            [
                'id_nha_tai_tro' => 5, // Viettel Gaming
                'id_giai_dau'    => 1,
                'tong_tai_tro'   => 30000000, // 30 triệu
            ],
            // Giải 2 - VCS Summer 2025 LoL
            [
                'id_nha_tai_tro' => 2, // Logitech G
                'id_giai_dau'    => 2,
                'tong_tai_tro'   => 150000000, // 150 triệu
            ],
            [
                'id_nha_tai_tro' => 4, // Samsung Việt Nam
                'id_giai_dau'    => 2,
                'tong_tai_tro'   => 200000000, // 200 triệu
            ],
            [
                'id_nha_tai_tro' => 3, // Red Bull
                'id_giai_dau'    => 2,
                'tong_tai_tro'   => 80000000, // 80 triệu
            ],
            // Giải 3 - Vietnam Valorant Open 2025
            [
                'id_nha_tai_tro' => 1, // Razer
                'id_giai_dau'    => 3,
                'tong_tai_tro'   => 70000000, // 70 triệu
            ],
            [
                'id_nha_tai_tro' => 5, // Viettel Gaming
                'id_giai_dau'    => 3,
                'tong_tai_tro'   => 60000000, // 60 triệu
            ],
            // Giải 4 - MPL Vietnam Season 12
            [
                'id_nha_tai_tro' => 2, // Logitech G
                'id_giai_dau'    => 4,
                'tong_tai_tro'   => 120000000, // 120 triệu
            ],
            [
                'id_nha_tai_tro' => 3, // Red Bull
                'id_giai_dau'    => 4,
                'tong_tai_tro'   => 90000000, // 90 triệu
            ],
        ];

        foreach ($taiTros as $tt) {
            TaiTroGiaiDau::create($tt);
        }
    }
}
