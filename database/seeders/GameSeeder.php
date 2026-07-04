<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'id_the_loai'  => 1, // MOBA
                'ten_game'     => 'League of Legends',
                'logo'         => null,
                'nha_phat_hanh' => 'Riot Games',
                'mo_ta'        => 'Trò chơi đấu trường trực tuyến nhiều người chơi nổi tiếng thế giới.',
                'trang_thai'   => 'Hoạt động',
            ],
            [
                'id_the_loai'  => 1, // MOBA
                'ten_game'     => 'Dota 2',
                'logo'         => null,
                'nha_phat_hanh' => 'Valve Corporation',
                'mo_ta'        => 'MOBA với độ phức tạp cao và giải thưởng khổng lồ.',
                'trang_thai'   => 'Hoạt động',
            ],
            [
                'id_the_loai'  => 2, // FPS
                'ten_game'     => 'Counter-Strike 2',
                'logo'         => null,
                'nha_phat_hanh' => 'Valve Corporation',
                'mo_ta'        => 'Game bắn súng chiến thuật huyền thoại.',
                'trang_thai'   => 'Hoạt động',
            ],
            [
                'id_the_loai'  => 2, // FPS
                'ten_game'     => 'Valorant',
                'logo'         => null,
                'nha_phat_hanh' => 'Riot Games',
                'mo_ta'        => 'Game bắn súng chiến thuật kết hợp kỹ năng đặc biệt.',
                'trang_thai'   => 'Hoạt động',
            ],
            [
                'id_the_loai'  => 3, // Battle Royale
                'ten_game'     => 'PUBG: Battlegrounds',
                'logo'         => null,
                'nha_phat_hanh' => 'Krafton',
                'mo_ta'        => 'Game Battle Royale sinh tồn đình đám.',
                'trang_thai'   => 'Hoạt động',
            ],
            [
                'id_the_loai'  => 1, // MOBA
                'ten_game'     => 'Mobile Legends: Bang Bang',
                'logo'         => null,
                'nha_phat_hanh' => 'Moonton',
                'mo_ta'        => 'MOBA mobile phổ biến tại Đông Nam Á.',
                'trang_thai'   => 'Hoạt động',
            ],
        ];

        foreach ($games as $game) {
            Game::create($game);
        }
    }
}
