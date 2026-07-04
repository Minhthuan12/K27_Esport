<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TheLoaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('the_loais')->insert([
            [
                'ten_loai'   => 'MOBA',
                'mo_ta'      => 'Thể loại đấu trường trực tuyến nhiều người chơi.',
                'trang_thai' => 'Hoạt động',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_loai'   => 'FPS',
                'mo_ta'      => 'Thể loại bắn súng góc nhìn thứ nhất.',
                'trang_thai' => 'Hoạt động',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_loai'   => 'Battle Royale',
                'mo_ta'      => 'Thể loại sinh tồn với nhiều người chơi.',
                'trang_thai' => 'Hoạt động',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_loai'   => 'Sports',
                'mo_ta'      => 'Thể loại mô phỏng các môn thể thao.',
                'trang_thai' => 'Hoạt động',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_loai'   => 'Fighting',
                'mo_ta'      => 'Thể loại đối kháng.',
                'trang_thai' => 'Hoạt động',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ten_loai'   => 'Card Game',
                'mo_ta'      => 'Thể loại game thẻ bài chiến thuật.',
                'trang_thai' => 'Hoạt động',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}