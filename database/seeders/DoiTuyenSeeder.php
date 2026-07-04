<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DoiTuyen;

class DoiTuyenSeeder extends Seeder
{
    public function run(): void
    {
        $doiTuyens = [
            [
                'id_nguoi_dung' => 2, // Trần Thị Bình - Quản lý giải đấu
                'ten_doi_tuyen' => 'Team Flash',
                'ten_viet_tat'  => 'TF',
                'logo'          => null,
                'mo_ta'         => 'Đội tuyển esport hàng đầu Việt Nam, chuyên thi đấu LoL và Mobile Legends.',
                'trang_thai'    => 'Hoạt động',
            ],
            [
                'id_nguoi_dung' => 2,
                'ten_doi_tuyen' => 'SBTC Esports',
                'ten_viet_tat'  => 'SBTC',
                'logo'          => null,
                'mo_ta'         => 'Đội tuyển esport chuyên nghiệp với thành tích xuất sắc tại VCS.',
                'trang_thai'    => 'Hoạt động',
            ],
            [
                'id_nguoi_dung' => 6, // Đỗ Thị Phương
                'ten_doi_tuyen' => 'Burst The Sky',
                'ten_viet_tat'  => 'BTS',
                'logo'          => null,
                'mo_ta'         => 'Đội tuyển trẻ đầy triển vọng của làng esport Việt Nam.',
                'trang_thai'    => 'Hoạt động',
            ],
            [
                'id_nguoi_dung' => 6,
                'ten_doi_tuyen' => 'GAM Esports',
                'ten_viet_tat'  => 'GAM',
                'logo'          => null,
                'mo_ta'         => 'Đội tuyển danh tiếng, đã nhiều lần đại diện Việt Nam tại đấu trường quốc tế.',
                'trang_thai'    => 'Hoạt động',
            ],
            [
                'id_nguoi_dung' => 2,
                'ten_doi_tuyen' => 'Team Secret VN',
                'ten_viet_tat'  => 'TSV',
                'logo'          => null,
                'mo_ta'         => 'Chi nhánh Việt Nam của tổ chức esport Team Secret quốc tế.',
                'trang_thai'    => 'Hoạt động',
            ],
            [
                'id_nguoi_dung' => 6,
                'ten_doi_tuyen' => 'Dplus KIA VN',
                'ten_viet_tat'  => 'DKV',
                'logo'          => null,
                'mo_ta'         => 'Đội tuyển mới gia nhập làng esport chuyên nghiệp Việt Nam.',
                'trang_thai'    => 'Hoạt động',
            ],
        ];

        foreach ($doiTuyens as $dt) {
            DoiTuyen::create($dt);
        }
    }
}
