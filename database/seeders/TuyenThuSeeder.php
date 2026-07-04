<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TuyenThu;

class TuyenThuSeeder extends Seeder
{
    public function run(): void
    {
        $tuyenThus = [
            // Team Flash (id_doi_tuyen = 1)
            [
                'id_doi_tuyen'   => 1,
                'ho_va_ten'      => 'Nguyễn Hữu Đức',
                'nickname'       => 'Bie',
                'ngay_sinh'      => '2001-03-15',
                'gioi_tinh'      => 'Nam',
                'quoc_tich'      => 'Việt Nam',
                'vi_tri_thi_dau' => 'Jungle',
                'email'          => 'bie@teamflash.vn',
                'so_dien_thoai'  => '0901111111',
                'anh_dai_dien'   => null,
                'trang_thai'     => 'Hoạt động',
            ],
            [
                'id_doi_tuyen'   => 1,
                'ho_va_ten'      => 'Trần Văn Lộc',
                'nickname'       => 'Kati',
                'ngay_sinh'      => '2000-07-22',
                'gioi_tinh'      => 'Nam',
                'quoc_tich'      => 'Việt Nam',
                'vi_tri_thi_dau' => 'AD Carry',
                'email'          => 'kati@teamflash.vn',
                'so_dien_thoai'  => '0902222222',
                'anh_dai_dien'   => null,
                'trang_thai'     => 'Hoạt động',
            ],
            [
                'id_doi_tuyen'   => 1,
                'ho_va_ten'      => 'Phạm Xuân Minh',
                'nickname'       => 'Celebrities',
                'ngay_sinh'      => '2002-11-08',
                'gioi_tinh'      => 'Nam',
                'quoc_tich'      => 'Việt Nam',
                'vi_tri_thi_dau' => 'Mid',
                'email'          => 'celebrities@teamflash.vn',
                'so_dien_thoai'  => '0903333333',
                'anh_dai_dien'   => null,
                'trang_thai'     => 'Hoạt động',
            ],
            // SBTC Esports (id_doi_tuyen = 2)
            [
                'id_doi_tuyen'   => 2,
                'ho_va_ten'      => 'Lê Quang Dũng',
                'nickname'       => 'Artifact',
                'ngay_sinh'      => '2000-05-19',
                'gioi_tinh'      => 'Nam',
                'quoc_tich'      => 'Việt Nam',
                'vi_tri_thi_dau' => 'Top',
                'email'          => 'artifact@sbtc.vn',
                'so_dien_thoai'  => '0904444444',
                'anh_dai_dien'   => null,
                'trang_thai'     => 'Hoạt động',
            ],
            [
                'id_doi_tuyen'   => 2,
                'ho_va_ten'      => 'Võ Thành Long',
                'nickname'       => 'Shogun',
                'ngay_sinh'      => '2001-09-30',
                'gioi_tinh'      => 'Nam',
                'quoc_tich'      => 'Việt Nam',
                'vi_tri_thi_dau' => 'Support',
                'email'          => 'shogun@sbtc.vn',
                'so_dien_thoai'  => '0905555555',
                'anh_dai_dien'   => null,
                'trang_thai'     => 'Hoạt động',
            ],
            // GAM Esports (id_doi_tuyen = 4)
            [
                'id_doi_tuyen'   => 4,
                'ho_va_ten'      => 'Nguyễn Công Minh',
                'nickname'       => 'Kiaya',
                'ngay_sinh'      => '1999-12-25',
                'gioi_tinh'      => 'Nam',
                'quoc_tich'      => 'Việt Nam',
                'vi_tri_thi_dau' => 'Top',
                'email'          => 'kiaya@gamvn.vn',
                'so_dien_thoai'  => '0906666666',
                'anh_dai_dien'   => null,
                'trang_thai'     => 'Hoạt động',
            ],
            [
                'id_doi_tuyen'   => 4,
                'ho_va_ten'      => 'Trần Quốc Huy',
                'nickname'       => 'Kicdo',
                'ngay_sinh'      => '2000-04-14',
                'gioi_tinh'      => 'Nam',
                'quoc_tich'      => 'Việt Nam',
                'vi_tri_thi_dau' => 'Jungle',
                'email'          => 'kicdo@gamvn.vn',
                'so_dien_thoai'  => '0907777777',
                'anh_dai_dien'   => null,
                'trang_thai'     => 'Hoạt động',
            ],
            [
                'id_doi_tuyen'   => 4,
                'ho_va_ten'      => 'Lê Thanh Tùng',
                'nickname'       => 'Palette',
                'ngay_sinh'      => '2001-08-03',
                'gioi_tinh'      => 'Nam',
                'quoc_tich'      => 'Việt Nam',
                'vi_tri_thi_dau' => 'Mid',
                'email'          => 'palette@gamvn.vn',
                'so_dien_thoai'  => '0908888888',
                'anh_dai_dien'   => null,
                'trang_thai'     => 'Hoạt động',
            ],
            // Burst The Sky (id_doi_tuyen = 3)
            [
                'id_doi_tuyen'   => 3,
                'ho_va_ten'      => 'Đinh Văn Sơn',
                'nickname'       => 'SofM',
                'ngay_sinh'      => '2000-02-17',
                'gioi_tinh'      => 'Nam',
                'quoc_tich'      => 'Việt Nam',
                'vi_tri_thi_dau' => 'Jungle',
                'email'          => 'sofm@bts.vn',
                'so_dien_thoai'  => '0909999999',
                'anh_dai_dien'   => null,
                'trang_thai'     => 'Hoạt động',
            ],
            [
                'id_doi_tuyen'   => 3,
                'ho_va_ten'      => 'Hoàng Thị Lan',
                'nickname'       => 'LanStrike',
                'ngay_sinh'      => '2002-06-28',
                'gioi_tinh'      => 'Nữ',
                'quoc_tich'      => 'Việt Nam',
                'vi_tri_thi_dau' => 'AD Carry',
                'email'          => 'lan@bts.vn',
                'so_dien_thoai'  => '0910000000',
                'anh_dai_dien'   => null,
                'trang_thai'     => 'Hoạt động',
            ],
        ];

        foreach ($tuyenThus as $tt) {
            TuyenThu::create($tt);
        }
    }
}
