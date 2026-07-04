<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TinTuc;

class TinTucSeeder extends Seeder
{
    public function run(): void
    {
        $tinTucs = [
            [
                'id_game'    => 3, // Counter-Strike 2
                'id_giai_dau' => 1, // VCS Spring 2025 CS2
                'tieu_de'    => 'Team Flash vô địch VCS Spring 2025 - CS2 sau màn trình diễn xuất sắc',
                'noi_dung'   => 'Sau một mùa giải căng thẳng với 8 đội tham dự, Team Flash đã xuất sắc giành chức vô địch VCS Spring 2025 - CS2 với tỉ số 3-1 trong trận chung kết gặp GAM Esports. Đây là danh hiệu thứ hai liên tiếp của đội tuyển này. Tuyển thủ Celebrities được bầu chọn là MVP của giải với 8 lần đạt danh hiệu MVP trong suốt giải đấu.',
                'trang_thai' => 'Đã đăng',
            ],
            [
                'id_game'    => 1, // League of Legends
                'id_giai_dau' => 2, // VCS Summer 2025 LoL
                'tieu_de'    => 'VCS Summer 2025 - LoL chính thức khởi tranh với 10 đội tham dự',
                'noi_dung'   => 'Giải đấu League of Legends VCS Summer 2025 đã chính thức bắt đầu với sự tham gia của 10 đội tuyển hàng đầu Việt Nam. Đây là mùa giải đông đảo nhất từ trước đến nay của VCS. GAM Esports và Team Flash được đánh giá là hai ứng cử viên nặng ký cho chức vô địch. Giải đấu sẽ kéo dài đến tháng 8/2025.',
                'trang_thai' => 'Đã đăng',
            ],
            [
                'id_game'    => 4, // Valorant
                'id_giai_dau' => 3, // Vietnam Valorant Open 2025
                'tieu_de'    => 'Vietnam Valorant Open 2025 mở đơn đăng ký - Cơ hội cho các đội nghiệp dư',
                'noi_dung'   => 'Ban tổ chức Vietnam Valorant Open 2025 chính thức thông báo mở đơn đăng ký cho các đội tuyển muốn tham dự. Giải đấu dành cho cả đội tuyển nghiệp dư và bán chuyên với tổng giải thưởng lên đến 200 triệu đồng. Thời hạn đăng ký là ngày 31/08/2025.',
                'trang_thai' => 'Đã đăng',
            ],
            [
                'id_game'    => 6, // Mobile Legends
                'id_giai_dau' => 4, // MPL Vietnam Season 12
                'tieu_de'    => 'MPL Vietnam Season 12: Team Flash vẫn là thế lực thống trị',
                'noi_dung'   => 'Sau 2 tuần thi đấu đầu tiên của MPL Vietnam Season 12, Team Flash vẫn tiếp tục khẳng định vị thế số 1 làng Mobile Legends Việt Nam với thành tích bất bại. Đội trưởng Bie chia sẻ mục tiêu của đội là đại diện Việt Nam tại MPL World Championship năm nay.',
                'trang_thai' => 'Đã đăng',
            ],
            [
                'id_game'    => 2, // Dota 2
                'id_giai_dau' => 1,
                'tieu_de'    => 'Làng esport Việt Nam cần chuẩn bị gì cho các giải đấu quốc tế 2025?',
                'noi_dung'   => 'Các chuyên gia esport Việt Nam nhận định rằng để có thể cạnh tranh tại các giải đấu quốc tế, các đội tuyển cần đầu tư mạnh hơn vào training camp, thuê các HLV nước ngoài có kinh nghiệm và tăng cường giao lưu với các đội tuyển từ Hàn Quốc, Trung Quốc. Đây là thách thức lớn nhưng cũng là cơ hội để phát triển esport Việt Nam lên tầm cao mới.',
                'trang_thai' => 'Đã đăng',
            ],
            [
                'id_game'    => 3, // CS2
                'id_giai_dau' => 3,
                'tieu_de'    => 'Tuyển thủ nữ LanStrike gây ấn tượng mạnh tại VCS Spring 2025',
                'noi_dung'   => 'Hoàng Thị Lan với nickname LanStrike của Burst The Sky là một trong những tuyển thủ được chú ý nhất tại VCS Spring 2025. Dù đây là mùa giải đầu tiên tại đấu trường chuyên nghiệp, cô đã thể hiện phong độ ổn định và đóng góp quan trọng vào thành tích của đội. Nhiều chuyên gia nhận định LanStrike có tiềm năng trở thành một trong những tuyển thủ hàng đầu Việt Nam.',
                'trang_thai' => 'Đã đăng',
            ],
        ];

        foreach ($tinTucs as $tt) {
            TinTuc::create($tt);
        }
    }
}
