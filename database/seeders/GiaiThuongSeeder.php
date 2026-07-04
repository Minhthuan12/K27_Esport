<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GiaiThuong;

class GiaiThuongSeeder extends Seeder
{
    public function run(): void
    {
        $giaiThuongs = [
            [
                'ten_giai_thuong' => 'Quán quân',
                'gia_tri'         => 50000000,
                'is_ca_nhan'      => false,
                'trang_thai'      => 'Hoạt động',
            ],
            [
                'ten_giai_thuong' => 'Á quân',
                'gia_tri'         => 25000000,
                'is_ca_nhan'      => false,
                'trang_thai'      => 'Hoạt động',
            ],
            [
                'ten_giai_thuong' => 'Hạng ba',
                'gia_tri'         => 10000000,
                'is_ca_nhan'      => false,
                'trang_thai'      => 'Hoạt động',
            ],
            [
                'ten_giai_thuong' => 'MVP giải đấu',
                'gia_tri'         => 5000000,
                'is_ca_nhan'      => true,
                'trang_thai'      => 'Hoạt động',
            ],
            [
                'ten_giai_thuong' => 'Xạ thủ xuất sắc nhất',
                'gia_tri'         => 3000000,
                'is_ca_nhan'      => true,
                'trang_thai'      => 'Hoạt động',
            ],
            [
                'ten_giai_thuong' => 'Hỗ trợ xuất sắc nhất',
                'gia_tri'         => 3000000,
                'is_ca_nhan'      => true,
                'trang_thai'      => 'Hoạt động',
            ],
        ];

        foreach ($giaiThuongs as $gt) {
            GiaiThuong::create($gt);
        }
    }
}
