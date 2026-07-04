<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GiaiDau;

class GiaiDauSeeder extends Seeder
{
    public function run(): void
    {
        $giaiDaus = [
            [
                'id_game'          => 3, // Counter-Strike 2
                'ten_giai_dau'     => 'VCS Spring 2025 - CS2',
                'logo'             => null,
                'mo_ta'            => 'Giải đấu CS2 mùa xuân 2025 dành cho các đội tuyển chuyên nghiệp Việt Nam.',
                'ngay_bat_dau'     => '2025-02-01',
                'ngay_ket_thuc'    => '2025-03-30',
                'hinh_thuc_thi_dau' => 'Swiss + Playoff',
                'dia_diem'         => 'Hà Nội Arena',
                'so_luong_doi'     => 8,
                'trang_thai'       => 'Đã kết thúc',
            ],
            [
                'id_game'          => 1, // League of Legends
                'ten_giai_dau'     => 'VCS Summer 2025 - LoL',
                'logo'             => null,
                'mo_ta'            => 'Giải đấu League of Legends mùa hè 2025 hấp dẫn nhất Việt Nam.',
                'ngay_bat_dau'     => '2025-06-01',
                'ngay_ket_thuc'    => '2025-08-15',
                'hinh_thuc_thi_dau' => 'Vòng tròn + Playoff',
                'dia_diem'         => 'TP. Hồ Chí Minh Esport Center',
                'so_luong_doi'     => 10,
                'trang_thai'       => 'Đang diễn ra',
            ],
            [
                'id_game'          => 4, // Valorant
                'ten_giai_dau'     => 'Vietnam Valorant Open 2025',
                'logo'             => null,
                'mo_ta'            => 'Giải đấu mở Valorant toàn quốc dành cho các đội nghiệp dư và bán chuyên.',
                'ngay_bat_dau'     => '2025-09-01',
                'ngay_ket_thuc'    => '2025-10-31',
                'hinh_thuc_thi_dau' => 'Single Elimination',
                'dia_diem'         => 'Đà Nẵng Esport Hub',
                'so_luong_doi'     => 16,
                'trang_thai'       => 'Sắp diễn ra',
            ],
            [
                'id_game'          => 6, // Mobile Legends
                'ten_giai_dau'     => 'MPL Vietnam Season 12',
                'logo'             => null,
                'mo_ta'            => 'Giải đấu Mobile Legends chuyên nghiệp mùa 12 của Việt Nam.',
                'ngay_bat_dau'     => '2025-07-10',
                'ngay_ket_thuc'    => '2025-09-20',
                'hinh_thuc_thi_dau' => 'Vòng tròn + Playoff',
                'dia_diem'         => 'TP. Hồ Chí Minh',
                'so_luong_doi'     => 8,
                'trang_thai'       => 'Đang diễn ra',
            ],
        ];

        foreach ($giaiDaus as $gd) {
            GiaiDau::create($gd);
        }
    }
}
