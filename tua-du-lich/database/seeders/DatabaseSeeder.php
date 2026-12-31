<?php

namespace Database\Seeders;

use App\Models\DanhMuc;
use App\Models\DiemDen;
use App\Models\HoatDongTua;
use App\Models\LichTrinhTua;
use App\Models\TuaDuLich;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categories (Danh mục)
        $catEco = DanhMuc::create(['ten' => 'Sinh thái', 'duong_dan' => 'sinh-thai']);
        $catCulture = DanhMuc::create(['ten' => 'Văn hóa', 'duong_dan' => 'van-hoa']);

        // 2. Destinations (Điểm đến)
        $dest1 = DiemDen::create([
            'id_danh_muc' => $catEco->id,
            'ten' => 'Vườn trái cây Sáu Giáo',
            'duong_dan' => 'vuon-trai-cay-sau-giao',
            'mo_ta_ngan' => 'Vườn chôm chôm, nhãn lồng sai trĩu quả',
            'mo_ta_chi_tiet' => '
                <p>Nằm khép mình trên dải đất phù sa màu mỡ của Cù lao An Bình, <strong>Vườn trái cây Sáu Giáo</strong> là một trong những điểm du lịch sinh thái nổi bật và lâu đời nhất tại Vĩnh Long. Khi đến đây, du khách sẽ bị choáng ngợp bởi không gian xanh mướt, rợp bóng mát của hàng ngàn cây ăn trái lâu năm.</p>
                <div style="display: flex; gap: 20px; margin: 20px 0;">
                    <img src="https://images.unsplash.com/photo-1596489370834-31b6dfa220ee" style="width: 48%; border-radius: 12px; object-fit: cover; aspect-ratio: 16/9;" />
                    <img src="https://images.unsplash.com/photo-1542838132-92c53300491e" style="width: 48%; border-radius: 12px; object-fit: cover; aspect-ratio: 16/9;" />
                </div>
                <h3>Trải nghiệm ẩm thực và thiên nhiên</h3>
                <p>Vườn Sáu Giáo nổi tiếng nhất với các giống chôm chôm (chôm chôm Thái, chôm chôm tróc), nhãn lồng, sầu riêng và măng cụt. Bạn có thể tự tay hái những trái chín mọng ngay trên cây và thưởng thức tại chỗ. Ngoài ra, vườn còn phục vụ các món ăn đậm chất miền Tây như:</p>
                <ul>
                    <li>Cá tai tượng chiên xù cuốn bánh tráng</li>
                    <li>Gà thả vườn nấu cháo xé phay</li>
                    <li>Lẩu mắm cá linh bông điên điển</li>
                </ul>
                <p>Du khách cũng có thể nằm võng đu đưa dưới tán cây, nghe đờn ca tài tử văng vẳng bên tai, một cảm giác bình yên khó tả giữa chốn miền sông nước.</p>
            ',
            'vi_tri' => 'Cù lao An Bình, Vĩnh Long',
            'vi_do' => 10.2635,
            'kinh_do' => 105.9753,
            'hinh_anh' => [
                'https://images.unsplash.com/photo-1629813292415-4faaf5d355da',
                'https://images.unsplash.com/photo-1596489370834-31b6dfa220ee',
            ],
            'thoi_gian_dep_nhat' => '08:00 - 15:00',
            'gia_ve' => 50000,
            'danh_gia' => 4.8,
        ]);

        $dest2 = DiemDen::create([
            'id_danh_muc' => $catCulture->id,
            'ten' => 'Làng Gốm Mang Thít',
            'duong_dan' => 'lang-gom-mang-thit',
            'mo_ta_ngan' => 'Di sản gạch gốm đỏ hàng trăm năm',
            'mo_ta_chi_tiet' => '
                <p>Được mệnh danh là "Vương quốc đỏ", <strong>Làng gốm Mang Thít</strong> nằm trải dài hàng chục km dọc theo con sông Cổ Chiên và kênh Thầy Cai. Nơi đây từng là một trong những trung tâm sản xuất gạch ngói và gốm đất nung lớn nhất Đồng bằng sông Cửu Long.</p>
                <div style="display: flex; gap: 20px; margin: 20px 0;">
                    <img src="https://images.unsplash.com/photo-1624505388048-4e12e131d279" style="width: 48%; border-radius: 12px; object-fit: cover; aspect-ratio: 16/9;" />
                    <img src="https://images.unsplash.com/photo-1599839619722-39751411ea63" style="width: 48%; border-radius: 12px; object-fit: cover; aspect-ratio: 16/9;" />
                </div>
                <h3>Kiến trúc độc bản</h3>
                <p>Những lò gạch cũ có kiến trúc hình chóp bầu bĩnh như những tòa tháp Chăm thu nhỏ, xếp san sát nhau phản chiếu xuống dòng nước tĩnh lặng tạo nên một khung cảnh điện ảnh tráng lệ. Hiện tại, tỉnh Vĩnh Long đang bảo tồn hàng ngàn lò gạch này để trở thành di sản đương đại mang tầm quốc tế.</p>
                <p>Đến đây, bạn có thể ngồi xuồng ba lá len lỏi qua các con rạch nhỏ, chứng kiến tận mắt những tàn tích rêu phong rực rỡ dưới ánh nắng ban mai, hoặc tự tay nhào nặn một sản phẩm gốm đất sét cho riêng mình dưới sự hướng dẫn của các nghệ nhân lão làng.</p>
            ',
            'vi_tri' => 'Mang Thít, Vĩnh Long',
            'vi_do' => 10.1856,
            'kinh_do' => 106.0125,
            'hinh_anh' => [
                'https://images.unsplash.com/photo-1577908910406-3844f2fb9a23',
                'https://images.unsplash.com/photo-1624505388048-4e12e131d279',
            ],
            'thoi_gian_dep_nhat' => '07:00 - 10:00 (Đón sương sớm)',
            'gia_ve' => 0,
            'danh_gia' => 4.9,
        ]);

        // 3. Tours (Tua)
        $tour = TuaDuLich::create([
            'ten' => 'Khám Phá Cù Lao & Lò Gốm',
            'duong_dan' => 'kham-pha-cu-lao-lo-gom',
            'tom_tat' => 'Hành trình ngược dòng sông Tiền khám phá di sản trăm tuổi.',
            'mo_ta_chi_tiet' => 'Tour 2 ngày 1 đêm đưa bạn đến với vương quốc gạch gốm đỏ và miệt vườn trù phú.',
            'so_ngay' => 2,
            'so_dem' => 1,
            'gia_co_ban' => 1250000,
            'hinh_anh' => ['https://images.unsplash.com/photo-1616782298715-db14e7a83dcc'],
            'muc_ngan_sach' => 'Tiêu chuẩn sinh thái',
        ]);

        // 4. Itineraries (Lịch trình)
        $day1 = LichTrinhTua::create([
            'id_tua' => $tour->id,
            'ngay_thu' => 1,
            'tieu_de' => 'Ngược dòng sông Cổ Chiên',
            'mo_ta' => 'Đón bình minh tại làng gốm và thưởng thức đặc sản miền Tây.',
        ]);

        // 5. Activities (Hoạt động)
        HoatDongTua::create([
            'id_lich_trinh' => $day1->id,
            'id_diem_den' => $dest2->id,
            'gio_bat_dau' => '07:00',
            'gio_ket_thuc' => '09:30',
            'thoi_gian_di_chuyen_phut' => 30,
            'tieu_de' => 'Thăm quan Làng gốm đỏ',
            'mo_ta' => 'Ngồi xuồng ba lá đi len lỏi qua các lò gạch cũ.',
        ]);

        HoatDongTua::create([
            'id_lich_trinh' => $day1->id,
            'id_diem_den' => $dest1->id,
            'gio_bat_dau' => '10:30',
            'gio_ket_thuc' => '13:00',
            'thoi_gian_di_chuyen_phut' => 60,
            'tieu_de' => 'Ăn trưa tại miệt vườn',
            'mo_ta' => 'Thưởng thức cá tai tượng chiên xù và trái cây hái tại vườn.',
        ]);
    }
}
