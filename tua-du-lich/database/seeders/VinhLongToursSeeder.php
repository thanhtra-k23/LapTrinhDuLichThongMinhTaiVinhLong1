<?php

namespace Database\Seeders;

use App\Models\DiemDen;
use App\Models\HoatDongTua;
use App\Models\LichTrinhTua;
use App\Models\TuaDuLich;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VinhLongToursSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('vi_VN');
        $destinations = DiemDen::all();

        if ($destinations->isEmpty()) {
            $this->command->warn('Không có điểm đến nào. Vui lòng chạy Destination seeder trước.');

            return;
        }

        $tourNames = [
            'Hành trình di sản Vĩnh Long - Bến Tre - Trà Vinh',
            'Khám phá miền Tây sông nước 5 ngày 4 đêm',
            'Về miền Tây nghe điệu Đờn ca tài tử',
            'Du ngoạn Cù lao - Thưởng thức trái cây miệt vườn',
            'Hành trình tâm linh - Thập cảnh tự miền Nam',
            'Trải nghiệm văn hóa Khmer Trà Vinh & miệt vườn Vĩnh Long',
            'Chuyến đi thanh xuân - Khám phá 3 tỉnh duyên hải',
            'Tour gia đình: Nông dân miệt vườn tập sự',
            'Hành trình xanh: Khám phá Cồn Ốc và Rừng ngập mặn',
            'Check-in cực chất miền Tây sông nước',
            'Chuyến tàu ngược dòng Cổ Chiên - Tìm về hoài niệm',
            'Hương vị Phù Sa - Ẩm thực 3 miền Tây Nam Bộ',
            'Cung đường di sản: Làng gạch gốm và biển hoang sơ',
            'Trốn phố về quê: Kì nghỉ sinh thái 5 ngày',
            'Thám hiểm vùng đất linh thiêng & những ngôi chùa cổ',
        ];

        foreach ($tourNames as $index => $name) {
            $tour = TuaDuLich::create([
                'ten' => $name,
                'duong_dan' => Str::slug($name).'-'.time(),
                'tom_tat' => 'Một chuyến đi tuyệt vời kéo dài 5 ngày 4 đêm đưa bạn khám phá trọn vẹn những nét đặc trưng nhất của vùng đất miền Tây trù phú.',
                'mo_ta_chi_tiet' => '<p>Đến với chuyến hành trình <strong>'.$name.'</strong>, du khách sẽ được trải nghiệm cuộc sống thanh bình của người dân miền Tây Nam Bộ. Chương trình được thiết kế đặc biệt kéo dài 5 ngày để bạn có đủ thời gian tận hưởng không khí trong lành, thưởng thức vô vàn đặc sản tươi ngon và ghé thăm những điểm check-in nổi tiếng nhất.</p>',
                'so_ngay' => 5,
                'so_dem' => 4,
                'gia_co_ban' => rand(25, 60) * 100000, // 2.5m - 6m
                'hinh_anh' => [
                    'https://picsum.photos/seed/tour_'.$index.'1/800/600',
                    'https://picsum.photos/seed/tour_'.$index.'2/800/600',
                ],
                'muc_ngan_sach' => ['Tiết kiệm', 'Tiêu chuẩn', 'Cao cấp'][rand(0, 2)],
            ]);

            $usedIds = [];

            // Create exactly 5 itineraries (Days)
            for ($day = 1; $day <= 5; $day++) {
                $itinerary = LichTrinhTua::create([
                    'id_tua' => $tour->id,
                    'ngay_thu' => $day,
                    'tieu_de' => 'Ngày '.$day.': Khám phá những điều mới lạ',
                    'mo_ta' => 'Một ngày hứa hẹn nhiều điều thú vị và những bức ảnh kỷ niệm tuyệt đẹp.',
                ]);

                // Create 2 activities for this day
                $numActivities = 2;
                $startTime = 8;

                for ($act = 1; $act <= $numActivities; $act++) {
                    $availableDests = $destinations->whereNotIn('id', $usedIds);
                    $randomDest = ($availableDests->isNotEmpty() ? $availableDests : $destinations)->random();
                    $usedIds[] = $randomDest->id;

                    HoatDongTua::create([
                        'id_lich_trinh' => $itinerary->id,
                        'id_diem_den' => $randomDest->id,
                        'gio_bat_dau' => str_pad((string) $startTime, 2, '0', STR_PAD_LEFT).':00:00',
                        'gio_ket_thuc' => str_pad((string) ($startTime + 2), 2, '0', STR_PAD_LEFT).':30:00',
                        'thoi_gian_di_chuyen_phut' => rand(15, 60),
                        'tieu_de' => 'Tham quan '.$randomDest->ten,
                        'mo_ta' => 'Trải nghiệm trực tiếp và nghe hướng dẫn viên giới thiệu chi tiết về '.$randomDest->ten.'.',
                    ]);

                    $startTime += 4; // next activity starts 4 hours later
                }
            }

            // Tự động sắp xếp lộ trình điểm đến gần nhất theo tuyến đường thông minh
            $tour->optimizeSmartRoute(true);
        }
    }
}
