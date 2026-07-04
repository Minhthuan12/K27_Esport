<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KetQuaGiaiDau;

class KetQuaGiaiDauSeeder extends Seeder
{
    public function run(): void
    {
        $ketQuas = [
            // Kết quả Giải 1 - VCS Spring 2025 CS2 (id_giai_dau = 1)
            [
                'id_giai_dau'   => 1,
                'id_doi_tuyen'  => 1, // Team Flash - Vô địch
                'id_giai_thuong' => 1, // Quán quân
                'hang'          => 1,
                'diem_tong'     => 42,
                'trang_thai'    => 'Xác nhận',
            ],
            [
                'id_giai_dau'   => 1,
                'id_doi_tuyen'  => 4, // GAM Esports - Á quân
                'id_giai_thuong' => 2, // Á quân
                'hang'          => 2,
                'diem_tong'     => 35,
                'trang_thai'    => 'Xác nhận',
            ],
            [
                'id_giai_dau'   => 1,
                'id_doi_tuyen'  => 2, // SBTC - Hạng 3
                'id_giai_thuong' => 3, // Hạng ba
                'hang'          => 3,
                'diem_tong'     => 28,
                'trang_thai'    => 'Xác nhận',
            ],
            [
                'id_giai_dau'   => 1,
                'id_doi_tuyen'  => 6, // Dplus KIA VN
                'id_giai_thuong' => 3, // Hạng ba
                'hang'          => 4,
                'diem_tong'     => 22,
                'trang_thai'    => 'Xác nhận',
            ],
            [
                'id_giai_dau'   => 1,
                'id_doi_tuyen'  => 3, // Burst The Sky
                'id_giai_thuong' => 3, // Hạng ba
                'hang'          => 5,
                'diem_tong'     => 18,
                'trang_thai'    => 'Xác nhận',
            ],
            [
                'id_giai_dau'   => 1,
                'id_doi_tuyen'  => 5, // Team Secret VN
                'id_giai_thuong' => 3, // Hạng ba
                'hang'          => 6,
                'diem_tong'     => 12,
                'trang_thai'    => 'Xác nhận',
            ],
        ];

        foreach ($ketQuas as $kq) {
            KetQuaGiaiDau::create($kq);
        }
    }
}
