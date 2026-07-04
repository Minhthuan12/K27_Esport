<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ThongSoDoiTuyen;

class ThongSoDoiTuyenSeeder extends Seeder
{
    public function run(): void
    {
        $thongSos = [
            // Team Flash (id_doi_tuyen = 1) - CS2 (id_games = 3)
            [
                'id_doi_tuyen'  => 1,
                'id_games'      => 3, // Counter-Strike 2
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 3,
                'so_tran_thang' => 18,
                'so_tran_hoa'   => 0,
                'so_giai_nhat'  => 2,
                'so_giai_nhi'   => 1,
                'so_giai_ba'    => 0,
                'so_giai_thuong' => 3,
            ],
            // SBTC (id_doi_tuyen = 2) - CS2 (id_games = 3)
            [
                'id_doi_tuyen'  => 2,
                'id_games'      => 3,
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 7,
                'so_tran_thang' => 12,
                'so_tran_hoa'   => 0,
                'so_giai_nhat'  => 0,
                'so_giai_nhi'   => 1,
                'so_giai_ba'    => 2,
                'so_giai_thuong' => 3,
            ],
            // Burst The Sky (id_doi_tuyen = 3) - CS2 (id_games = 3)
            [
                'id_doi_tuyen'  => 3,
                'id_games'      => 3,
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 9,
                'so_tran_thang' => 8,
                'so_tran_hoa'   => 0,
                'so_giai_nhat'  => 0,
                'so_giai_nhi'   => 0,
                'so_giai_ba'    => 1,
                'so_giai_thuong' => 1,
            ],
            // GAM Esports (id_doi_tuyen = 4) - LoL (id_games = 1)
            [
                'id_doi_tuyen'  => 4,
                'id_games'      => 1, // League of Legends
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 10,
                'so_tran_thang' => 25,
                'so_tran_hoa'   => 0,
                'so_giai_nhat'  => 3,
                'so_giai_nhi'   => 2,
                'so_giai_ba'    => 1,
                'so_giai_thuong' => 6,
            ],
            // Team Flash (id_doi_tuyen = 1) - Mobile Legends (id_games = 6)
            [
                'id_doi_tuyen'  => 1,
                'id_games'      => 6, // Mobile Legends
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 5,
                'so_tran_thang' => 20,
                'so_tran_hoa'   => 0,
                'so_giai_nhat'  => 4,
                'so_giai_nhi'   => 1,
                'so_giai_ba'    => 0,
                'so_giai_thuong' => 5,
            ],
            // Team Secret VN (id_doi_tuyen = 5) - Valorant (id_games = 4)
            [
                'id_doi_tuyen'  => 5,
                'id_games'      => 4, // Valorant
                'trang_thai'    => 'Hoạt động',
                'so_tran_thua'  => 12,
                'so_tran_thang' => 10,
                'so_tran_hoa'   => 0,
                'so_giai_nhat'  => 0,
                'so_giai_nhi'   => 1,
                'so_giai_ba'    => 0,
                'so_giai_thuong' => 1,
            ],
        ];

        foreach ($thongSos as $ts) {
            ThongSoDoiTuyen::create($ts);
        }
    }
}
