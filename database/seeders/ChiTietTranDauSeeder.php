<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ChiTietTranDau;

class ChiTietTranDauSeeder extends Seeder
{
    public function run(): void
    {
        $chiTiets = [
            // Trận 1 - Vòng bảng Giải 1 (id_tran_dau = 1)
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 1,
                'id_tran_dau'       => 1,
                'id_doi_tuyen'      => 1, // Team Flash
                'diem_so_tran_dau'  => 16,
                'trang_thai'        => 'Thắng',
            ],
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 1,
                'id_tran_dau'       => 1,
                'id_doi_tuyen'      => 2, // SBTC
                'diem_so_tran_dau'  => 10,
                'trang_thai'        => 'Thua',
            ],
            // Trận 2 - Vòng bảng Giải 1 (id_tran_dau = 2)
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 1,
                'id_tran_dau'       => 2,
                'id_doi_tuyen'      => 3, // Burst The Sky
                'diem_so_tran_dau'  => 16,
                'trang_thai'        => 'Thắng',
            ],
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 1,
                'id_tran_dau'       => 2,
                'id_doi_tuyen'      => 4, // GAM Esports
                'diem_so_tran_dau'  => 12,
                'trang_thai'        => 'Thua',
            ],
            // Trận 3 - Vòng bảng Giải 1 (id_tran_dau = 3)
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 1,
                'id_tran_dau'       => 3,
                'id_doi_tuyen'      => 5, // Team Secret VN
                'diem_so_tran_dau'  => 13,
                'trang_thai'        => 'Thua',
            ],
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 1,
                'id_tran_dau'       => 3,
                'id_doi_tuyen'      => 6, // Dplus KIA VN
                'diem_so_tran_dau'  => 16,
                'trang_thai'        => 'Thắng',
            ],
            // Tứ kết (id_tran_dau = 4) - Team Flash vs Dplus KIA VN
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 2,
                'id_tran_dau'       => 4,
                'id_doi_tuyen'      => 1, // Team Flash
                'diem_so_tran_dau'  => 2,
                'trang_thai'        => 'Thắng',
            ],
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 2,
                'id_tran_dau'       => 4,
                'id_doi_tuyen'      => 6, // Dplus KIA VN
                'diem_so_tran_dau'  => 1,
                'trang_thai'        => 'Thua',
            ],
            // Tứ kết (id_tran_dau = 5) - Burst The Sky vs SBTC
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 2,
                'id_tran_dau'       => 5,
                'id_doi_tuyen'      => 3, // Burst The Sky
                'diem_so_tran_dau'  => 1,
                'trang_thai'        => 'Thua',
            ],
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 2,
                'id_tran_dau'       => 5,
                'id_doi_tuyen'      => 2, // SBTC
                'diem_so_tran_dau'  => 2,
                'trang_thai'        => 'Thắng',
            ],
            // Bán kết (id_tran_dau = 6) - Team Flash vs SBTC
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 3,
                'id_tran_dau'       => 6,
                'id_doi_tuyen'      => 1, // Team Flash
                'diem_so_tran_dau'  => 2,
                'trang_thai'        => 'Thắng',
            ],
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 3,
                'id_tran_dau'       => 6,
                'id_doi_tuyen'      => 2, // SBTC
                'diem_so_tran_dau'  => 0,
                'trang_thai'        => 'Thua',
            ],
            // Chung kết (id_tran_dau = 7) - Team Flash vs GAM Esports
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 4,
                'id_tran_dau'       => 7,
                'id_doi_tuyen'      => 1, // Team Flash - Vô địch
                'diem_so_tran_dau'  => 3,
                'trang_thai'        => 'Thắng',
            ],
            [
                'id_giai_dau'       => 1,
                'id_vong_dau'       => 4,
                'id_tran_dau'       => 7,
                'id_doi_tuyen'      => 4, // GAM Esports
                'diem_so_tran_dau'  => 1,
                'trang_thai'        => 'Thua',
            ],
        ];

        foreach ($chiTiets as $ct) {
            ChiTietTranDau::create($ct);
        }
    }
}
