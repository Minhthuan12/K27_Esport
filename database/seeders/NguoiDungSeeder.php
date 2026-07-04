<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NguoiDung;
use Illuminate\Support\Facades\Hash;

class NguoiDungSeeder extends Seeder
{
    public function run(): void
    {
        $nguoiDungs = [
            [
                'ho_va_ten'     => 'Nguyễn Văn An',
                'email'         => 'admin@esport.vn',
                'mat_khau'      => Hash::make('123456'),
                'so_dien_thoai' => '0901234567',
                'dia_chi'       => 'Hà Nội',
                'anh_dai_dien'  => null,
                'is_xac_thuc'   => true,
                'trang_thai'    => 'Hoạt động',
                'id_chuc_vu'    => 1, // Quản trị viên
            ],
            [
                'ho_va_ten'     => 'Trần Thị Bình',
                'email'         => 'quanly1@esport.vn',
                'mat_khau'      => Hash::make('123456'),
                'so_dien_thoai' => '0912345678',
                'dia_chi'       => 'TP. Hồ Chí Minh',
                'anh_dai_dien'  => null,
                'is_xac_thuc'   => true,
                'trang_thai'    => 'Hoạt động',
                'id_chuc_vu'    => 2, // Quản lý giải đấu
            ],
            [
                'ho_va_ten'     => 'Lê Văn Cường',
                'email'         => 'trongtai1@esport.vn',
                'mat_khau'      => Hash::make('123456'),
                'so_dien_thoai' => '0923456789',
                'dia_chi'       => 'Đà Nẵng',
                'anh_dai_dien'  => null,
                'is_xac_thuc'   => true,
                'trang_thai'    => 'Hoạt động',
                'id_chuc_vu'    => 3, // Trọng tài
            ],
            [
                'ho_va_ten'     => 'Phạm Thị Dung',
                'email'         => 'phonvien1@esport.vn',
                'mat_khau'      => Hash::make('123456'),
                'so_dien_thoai' => '0934567890',
                'dia_chi'       => 'Hải Phòng',
                'anh_dai_dien'  => null,
                'is_xac_thuc'   => true,
                'trang_thai'    => 'Hoạt động',
                'id_chuc_vu'    => 4, // Phóng viên
            ],
            [
                'ho_va_ten'     => 'Hoàng Văn Em',
                'email'         => 'hoangem@gmail.com',
                'mat_khau'      => Hash::make('123456'),
                'so_dien_thoai' => '0945678901',
                'dia_chi'       => 'Cần Thơ',
                'anh_dai_dien'  => null,
                'is_xac_thuc'   => true,
                'trang_thai'    => 'Hoạt động',
                'id_chuc_vu'    => 5, // Thành viên
            ],
            [
                'ho_va_ten'     => 'Đỗ Thị Phương',
                'email'         => 'quanly2@esport.vn',
                'mat_khau'      => Hash::make('123456'),
                'so_dien_thoai' => '0956789012',
                'dia_chi'       => 'Nha Trang',
                'anh_dai_dien'  => null,
                'is_xac_thuc'   => true,
                'trang_thai'    => 'Hoạt động',
                'id_chuc_vu'    => 2, // Quản lý giải đấu
            ],
            [
                'ho_va_ten'     => 'Vũ Minh Giang',
                'email'         => 'trongtai2@esport.vn',
                'mat_khau'      => Hash::make('123456'),
                'so_dien_thoai' => '0967890123',
                'dia_chi'       => 'Huế',
                'anh_dai_dien'  => null,
                'is_xac_thuc'   => true,
                'trang_thai'    => 'Hoạt động',
                'id_chuc_vu'    => 3, // Trọng tài
            ],
            [
                'ho_va_ten'     => 'Bùi Thị Hoa',
                'email'         => 'buihoa@gmail.com',
                'mat_khau'      => Hash::make('123456'),
                'so_dien_thoai' => '0978901234',
                'dia_chi'       => 'Vinh',
                'anh_dai_dien'  => null,
                'is_xac_thuc'   => false,
                'trang_thai'    => 'Hoạt động',
                'id_chuc_vu'    => 5, // Thành viên
            ],
        ];

        foreach ($nguoiDungs as $nd) {
            NguoiDung::create($nd);
        }
    }
}
