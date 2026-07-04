<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TranDauDoi;

class TranDauDoiSeeder extends Seeder
{
    public function run(): void
    {
        $tranDauDois = [
            // Vòng bảng Giải 1 (id_vong_dau = 1)
            [
                'id_vong_dau'     => 1,
                'so_luong_doi'    => 2,
                'thoi_gian_thi_dau' => '2025-02-05 14:00:00',
                'the_thuc'        => 'Best of 1',
                'trang_thai'      => 'Đã kết thúc',
            ],
            [
                'id_vong_dau'     => 1,
                'so_luong_doi'    => 2,
                'thoi_gian_thi_dau' => '2025-02-05 16:00:00',
                'the_thuc'        => 'Best of 1',
                'trang_thai'      => 'Đã kết thúc',
            ],
            [
                'id_vong_dau'     => 1,
                'so_luong_doi'    => 2,
                'thoi_gian_thi_dau' => '2025-02-10 14:00:00',
                'the_thuc'        => 'Best of 1',
                'trang_thai'      => 'Đã kết thúc',
            ],
            // Tứ kết Giải 1 (id_vong_dau = 2)
            [
                'id_vong_dau'     => 2,
                'so_luong_doi'    => 2,
                'thoi_gian_thi_dau' => '2025-03-05 14:00:00',
                'the_thuc'        => 'Best of 3',
                'trang_thai'      => 'Đã kết thúc',
            ],
            [
                'id_vong_dau'     => 2,
                'so_luong_doi'    => 2,
                'thoi_gian_thi_dau' => '2025-03-06 14:00:00',
                'the_thuc'        => 'Best of 3',
                'trang_thai'      => 'Đã kết thúc',
            ],
            // Bán kết Giải 1 (id_vong_dau = 3)
            [
                'id_vong_dau'     => 3,
                'so_luong_doi'    => 2,
                'thoi_gian_thi_dau' => '2025-03-15 15:00:00',
                'the_thuc'        => 'Best of 3',
                'trang_thai'      => 'Đã kết thúc',
            ],
            // Chung kết Giải 1 (id_vong_dau = 4)
            [
                'id_vong_dau'     => 4,
                'so_luong_doi'    => 2,
                'thoi_gian_thi_dau' => '2025-03-30 17:00:00',
                'the_thuc'        => 'Best of 5',
                'trang_thai'      => 'Đã kết thúc',
            ],
            // Vòng bảng Giải 2 (id_vong_dau = 5)
            [
                'id_vong_dau'     => 5,
                'so_luong_doi'    => 2,
                'thoi_gian_thi_dau' => '2025-06-03 19:00:00',
                'the_thuc'        => 'Best of 1',
                'trang_thai'      => 'Đã kết thúc',
            ],
            [
                'id_vong_dau'     => 5,
                'so_luong_doi'    => 2,
                'thoi_gian_thi_dau' => '2025-06-05 19:00:00',
                'the_thuc'        => 'Best of 1',
                'trang_thai'      => 'Đang diễn ra',
            ],
        ];

        foreach ($tranDauDois as $td) {
            TranDauDoi::create($td);
        }
    }
}
