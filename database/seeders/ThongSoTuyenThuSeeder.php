<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ThongSoTuyenThu;

class ThongSoTuyenThuSeeder extends Seeder
{
    public function run(): void
    {
        $thongSos = [
            // Bie - Team Flash - CS2
            [
                'id_doi_tuyen'  => 1,
                'id_game'       => 3, // Counter-Strike 2
                'id_tuyen_thu'  => 1, // Bie
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 3,
                'so_tran_thang' => 18,
                'so_tran_hoa'   => 0,
                'so_mvp'        => 6,
            ],
            // Kati - Team Flash - CS2
            [
                'id_doi_tuyen'  => 1,
                'id_game'       => 3,
                'id_tuyen_thu'  => 2, // Kati
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 3,
                'so_tran_thang' => 18,
                'so_tran_hoa'   => 0,
                'so_mvp'        => 4,
            ],
            // Celebrities - Team Flash - CS2
            [
                'id_doi_tuyen'  => 1,
                'id_game'       => 3,
                'id_tuyen_thu'  => 3, // Celebrities
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 3,
                'so_tran_thang' => 18,
                'so_tran_hoa'   => 0,
                'so_mvp'        => 8,
            ],
            // Artifact - SBTC - CS2
            [
                'id_doi_tuyen'  => 2,
                'id_game'       => 3,
                'id_tuyen_thu'  => 4, // Artifact
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 7,
                'so_tran_thang' => 12,
                'so_tran_hoa'   => 0,
                'so_mvp'        => 5,
            ],
            // Shogun - SBTC - CS2
            [
                'id_doi_tuyen'  => 2,
                'id_game'       => 3,
                'id_tuyen_thu'  => 5, // Shogun
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 7,
                'so_tran_thang' => 12,
                'so_tran_hoa'   => 0,
                'so_mvp'        => 3,
            ],
            // Kiaya - GAM Esports - LoL
            [
                'id_doi_tuyen'  => 4,
                'id_game'       => 1, // League of Legends
                'id_tuyen_thu'  => 6, // Kiaya
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 10,
                'so_tran_thang' => 25,
                'so_tran_hoa'   => 0,
                'so_mvp'        => 9,
            ],
            // Kicdo - GAM Esports - LoL
            [
                'id_doi_tuyen'  => 4,
                'id_game'       => 1,
                'id_tuyen_thu'  => 7, // Kicdo
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 10,
                'so_tran_thang' => 25,
                'so_tran_hoa'   => 0,
                'so_mvp'        => 12,
            ],
            // Palette - GAM Esports - LoL
            [
                'id_doi_tuyen'  => 4,
                'id_game'       => 1,
                'id_tuyen_thu'  => 8, // Palette
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 10,
                'so_tran_thang' => 25,
                'so_tran_hoa'   => 0,
                'so_mvp'        => 7,
            ],
            // SofM - Burst The Sky - CS2
            [
                'id_doi_tuyen'  => 3,
                'id_game'       => 3,
                'id_tuyen_thu'  => 9, // SofM
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 9,
                'so_tran_thang' => 8,
                'so_tran_hoa'   => 0,
                'so_mvp'        => 2,
            ],
            // LanStrike - Burst The Sky - CS2
            [
                'id_doi_tuyen'  => 3,
                'id_game'       => 3,
                'id_tuyen_thu'  => 10, // LanStrike
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 9,
                'so_tran_thang' => 8,
                'so_tran_hoa'   => 0,
                'so_mvp'        => 1,
            ],
        ];

        foreach ($thongSos as $ts) {
            ThongSoTuyenThu::create($ts);
        }
    }
}
