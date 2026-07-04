<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VongDau;

class VongDauSeeder extends Seeder
{
    public function run(): void
    {
        $vongDaus = [
            // Giải đấu 1 - VCS Spring 2025 CS2 (id_giai_dau = 1)
            [
                'id_giai_dau'       => 1,
                'ten_vong_dau'      => 'Vòng bảng',
                'ngay_bat_dau'      => '2025-02-01',
                'ngay_ket_thuc'     => '2025-02-28',
                'so_doi_tham_gia'   => 8,
                'hinh_thuc_thi_dau' => 'Swiss System',
                'dia_diem'          => 'Hà Nội Arena - Phòng A',
                'trang_thai'        => 'Đã kết thúc',
            ],
            [
                'id_giai_dau'       => 1,
                'ten_vong_dau'      => 'Tứ kết',
                'ngay_bat_dau'      => '2025-03-05',
                'ngay_ket_thuc'     => '2025-03-10',
                'so_doi_tham_gia'   => 4,
                'hinh_thuc_thi_dau' => 'Single Elimination',
                'dia_diem'          => 'Hà Nội Arena - Phòng B',
                'trang_thai'        => 'Đã kết thúc',
            ],
            [
                'id_giai_dau'       => 1,
                'ten_vong_dau'      => 'Bán kết',
                'ngay_bat_dau'      => '2025-03-15',
                'ngay_ket_thuc'     => '2025-03-20',
                'so_doi_tham_gia'   => 4,
                'hinh_thuc_thi_dau' => 'Single Elimination',
                'dia_diem'          => 'Hà Nội Arena - Phòng B',
                'trang_thai'        => 'Đã kết thúc',
            ],
            [
                'id_giai_dau'       => 1,
                'ten_vong_dau'      => 'Chung kết',
                'ngay_bat_dau'      => '2025-03-28',
                'ngay_ket_thuc'     => '2025-03-30',
                'so_doi_tham_gia'   => 2,
                'hinh_thuc_thi_dau' => 'Best of 3',
                'dia_diem'          => 'Hà Nội Arena - Sân khấu chính',
                'trang_thai'        => 'Đã kết thúc',
            ],
            // Giải đấu 2 - VCS Summer 2025 LoL (id_giai_dau = 2)
            [
                'id_giai_dau'       => 2,
                'ten_vong_dau'      => 'Vòng bảng tuần 1',
                'ngay_bat_dau'      => '2025-06-01',
                'ngay_ket_thuc'     => '2025-06-15',
                'so_doi_tham_gia'   => 10,
                'hinh_thuc_thi_dau' => 'Round Robin',
                'dia_diem'          => 'TP.HCM Esport Center - Studio',
                'trang_thai'        => 'Đang diễn ra',
            ],
            [
                'id_giai_dau'       => 2,
                'ten_vong_dau'      => 'Vòng bảng tuần 2',
                'ngay_bat_dau'      => '2025-06-16',
                'ngay_ket_thuc'     => '2025-06-30',
                'so_doi_tham_gia'   => 10,
                'hinh_thuc_thi_dau' => 'Round Robin',
                'dia_diem'          => 'TP.HCM Esport Center - Studio',
                'trang_thai'        => 'Sắp diễn ra',
            ],
        ];

        foreach ($vongDaus as $vd) {
            VongDau::create($vd);
        }
    }
}
