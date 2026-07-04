<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NhaTaiTro;

class NhaTaiTroSeeder extends Seeder
{
    public function run(): void
    {
        $nhaTaiTros = [
            [
                'ten_nha_tai_tro'        => 'Razer',
                'logo'                   => null,
                'ten_nguoi_dai_dien'     => 'Nguyễn Văn Phúc',
                'so_dien_thoai_dai_dien' => '0281234567',
                'email_dai_dien'         => 'partner.vn@razer.com',
                'website'                => 'https://www.razer.com',
                'mo_ta'                  => 'Thương hiệu thiết bị gaming hàng đầu thế giới.',
            ],
            [
                'ten_nha_tai_tro'        => 'Logitech G',
                'logo'                   => null,
                'ten_nguoi_dai_dien'     => 'Trần Thị Hương',
                'so_dien_thoai_dai_dien' => '0289876543',
                'email_dai_dien'         => 'gaming.vn@logitech.com',
                'website'                => 'https://www.logitechg.com',
                'mo_ta'                  => 'Nhà sản xuất thiết bị gaming và phụ kiện máy tính uy tín.',
            ],
            [
                'ten_nha_tai_tro'        => 'Red Bull',
                'logo'                   => null,
                'ten_nguoi_dai_dien'     => 'Lê Minh Tuấn',
                'so_dien_thoai_dai_dien' => '0245678901',
                'email_dai_dien'         => 'esport@redbull.vn',
                'website'                => 'https://www.redbull.com/vn',
                'mo_ta'                  => 'Thương hiệu nước tăng lực tài trợ nhiều sự kiện esport lớn.',
            ],
            [
                'ten_nha_tai_tro'        => 'Samsung Việt Nam',
                'logo'                   => null,
                'ten_nguoi_dai_dien'     => 'Phạm Hữu Đạt',
                'so_dien_thoai_dai_dien' => '0256789012',
                'email_dai_dien'         => 'b2b@samsung.vn',
                'website'                => 'https://www.samsung.com/vn',
                'mo_ta'                  => 'Tập đoàn công nghệ hàng đầu tài trợ màn hình và thiết bị gaming.',
            ],
            [
                'ten_nha_tai_tro'        => 'Viettel Gaming',
                'logo'                   => null,
                'ten_nguoi_dai_dien'     => 'Hoàng Quốc Bảo',
                'so_dien_thoai_dai_dien' => '0267890123',
                'email_dai_dien'         => 'gaming@viettel.vn',
                'website'                => 'https://gaming.viettel.vn',
                'mo_ta'                  => 'Nền tảng gaming và esport của tập đoàn viễn thông Viettel.',
            ],
        ];

        foreach ($nhaTaiTros as $ntt) {
            NhaTaiTro::create($ntt);
        }
    }
}
