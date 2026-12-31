<?php

namespace Database\Seeders;

use App\Models\DanhMuc;
use App\Models\DiemDen;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VinhLongDestinationsSeeder extends Seeder
{
    /**
     * Khởi tạo danh mục và toàn bộ điểm tham quan Vĩnh Long (chia theo cụm địa lý), Bến Tre và Trà Vinh.
     */
    public function run(): void
    {
        $categories = [
            'Sinh thái' => DanhMuc::firstOrCreate(['duong_dan' => 'sinh-thai'], ['ten' => 'Sinh thái']),
            'Văn hóa' => DanhMuc::firstOrCreate(['duong_dan' => 'van-hoa'], ['ten' => 'Văn hóa']),
            'Tâm linh' => DanhMuc::firstOrCreate(['duong_dan' => 'tam-linh'], ['ten' => 'Tâm linh']),
            'Vui chơi' => DanhMuc::firstOrCreate(['duong_dan' => 'vui-choi'], ['ten' => 'Vui chơi']),
            'Di tích' => DanhMuc::firstOrCreate(['duong_dan' => 'di-tich-lich-su'], ['ten' => 'Di tích lịch sử']),
        ];

        $destinations = array_merge(
            $this->vinhLongDestinations(),
            $this->benTreAndTraVinhDestinations()
        );

        foreach ($destinations as $dest) {
            $category = $categories[$dest['category']] ?? $categories['Sinh thái'];
            $slug = Str::slug($dest['name']);

            DiemDen::updateOrCreate(
                ['duong_dan' => $slug],
                [
                    'id_danh_muc' => $category->id,
                    'ten' => $dest['name'],
                    'mo_ta_ngan' => $dest['short_desc'],
                    'mo_ta_chi_tiet' => $this->buildDetailedHtml($dest),
                    'vi_tri' => $dest['location'],
                    'vi_do' => $dest['lat'],
                    'kinh_do' => $dest['lng'],
                    'thoi_gian_dep_nhat' => $dest['best_time'],
                    'gia_ve' => $dest['price'],
                    'danh_gia' => $dest['rating'],
                    'hinh_anh' => [
                        'https://picsum.photos/seed/vltb_'.$slug.'1/800/600',
                        'https://picsum.photos/seed/vltb_'.$slug.'2/800/600',
                        'https://picsum.photos/seed/vltb_'.$slug.'3/800/600',
                    ],
                ]
            );
        }
    }

    /**
     * Danh sách các điểm tham quan trọng điểm tại Vĩnh Long theo 4 cụm địa lý tự nhiên.
     *
     * @return list<array{
     *     name: string,
     *     category: string,
     *     short_desc: string,
     *     location: string,
     *     lat: float,
     *     lng: float,
     *     price: int,
     *     rating: float,
     *     best_time: string,
     *     overview: string,
     *     highlights: list<string>,
     *     tips: string
     * }>
     */
    private function vinhLongDestinations(): array
    {
        return [
            [
                'name' => 'Cù lao An Bình',
                'category' => 'Sinh thái',
                'short_desc' => 'Ốc đảo xanh trù phú giữa sông Cổ Chiên với vườn cây ăn trái bốn mùa, homestay miệt vườn và kênh rạch hiền hòa.',
                'location' => 'Long Hồ, Vĩnh Long',
                'lat' => 10.2700,
                'lng' => 105.9800,
                'price' => 0,
                'rating' => 4.9,
                'best_time' => '07:30 - 17:30 (Mùa trái chín T5 - T8)',
                'overview' => 'Nằm giữa dòng sông Cổ Chiên hiền hòa đối diện trung tâm TP. Vĩnh Long, Cù lao An Bình (gồm 4 xã An Bình, Bình Hòa Phước, Hòa Ninh, Đồng Phú) được mệnh danh là trái tim du lịch sinh thái miệt vườn Vĩnh Long. Chỉ mất khoảng 10–15 phút qua phà An Bình, du khách đã bước vào không gian rợp bóng chôm chôm, nhãn xuồng, sầu riêng và những con đường làng uốn lượn ven rạch.',
                'highlights' => [
                    'Đi phà An Bình ngắm toàn cảnh bến sông Cổ Chiên lộng gió và nhịp sống ghe thuyền tấp nập.',
                    'Đạp xe hoặc chạy xe máy dưới tán cây ăn trái mát rượi, ghé các nhà vườn hái chôm chôm, nhãn lồng tại chỗ.',
                    'Trải nghiệm chèo xuồng ba lá xuyên rạch nhỏ, nghe đờn ca tài tử và nghỉ đêm tại homestay nhà vườn ven sông.',
                ],
                'tips' => 'Bạn có thể dễ dàng mang xe máy qua phà An Bình từ bến phà trung tâm TP. Vĩnh Long (vé phà chỉ vài nghìn đồng/lượt). Buổi sáng mát trời và chiều hoàng hôn bên bờ sông là hai khung giờ đẹp nhất.',
            ],
            [
                'name' => 'Khu du lịch sinh thái Vinh Sang',
                'category' => 'Vui chơi',
                'short_desc' => 'Điểm vui chơi miệt vườn nổi tiếng trên Cù lao An Bình với trò trượt cỏ, câu cá sấu, cưỡi đà điểu và tát mương bắt cá.',
                'location' => 'Cù lao An Bình, Long Hồ, Vĩnh Long',
                'lat' => 10.2635,
                'lng' => 105.9753,
                'price' => 50000,
                'rating' => 4.7,
                'best_time' => '08:00 - 16:30',
                'overview' => 'Tọa lạc ngay đầu mũi Cù lao An Bình nhìn thẳng ra dòng sông Cổ Chiên thoáng đãng, Khu du lịch sinh thái Vinh Sang là tổ hợp vui chơi miệt vườn lâu đời và sôi động bậc nhất Vĩnh Long. Không gian nơi đây giữ trọn nét mộc mạc của vườn cây cổ thụ, ao cá, cầu khỉ kết hợp khu bảo tồn chim thú và chuỗi trò chơi dân gian Nam Bộ.',
                'highlights' => [
                    'Tham gia các trò chơi miệt vườn đặc sắc: mặc áo bà ba tát mương bắt cá, đi cầu khỉ, trượt cỏ, đạp vịt và chèo xuồng.',
                    'Trải nghiệm cảm giác mạnh thú vị với hoạt động câu cá sấu và cưỡi đà điểu Châu Phi ngay trong khuôn viên.',
                    'Thưởng thức bữa trưa đặc sản miền Tây bên bờ sông Cổ Chiên như cá tai tượng chiên xù cuốn bánh tráng và lẩu mắm đồng quê.',
                ],
                'tips' => 'Giá vé vào cổng tham quan khoảng 50.000đ/người lớn (các trò chơi lẻ tính riêng tùy nhu cầu). Đi nhóm bạn hoặc gia đình nên chuẩn bị thêm một bộ đồ gọn nhẹ nếu muốn tham gia tát mương bắt cá.',
            ],
            [
                'name' => 'Vườn trái cây Sáu Giao',
                'category' => 'Sinh thái',
                'short_desc' => 'Vườn chôm chôm, nhãn xuồng và măng cụt trĩu quả trên Cù lao An Bình cho phép du khách tự tay hái thưởng thức tại vườn.',
                'location' => 'Cù lao An Bình, Long Hồ, Vĩnh Long',
                'lat' => 10.2680,
                'lng' => 105.9780,
                'price' => 40000,
                'rating' => 4.8,
                'best_time' => '08:00 - 15:30',
                'overview' => 'Được bồi đắp bởi lớp phù sa ngọt lành quanh năm của sông Tiền và sông Cổ Chiên, Vườn trái cây Sáu Giao là điểm dừng chân yêu thích của du khách muốn cảm nhận trọn vẹn vị ngọt cây trái miệt vườn An Bình. Những lối đi rợp mát bóng chôm chôm Java, chôm chôm đường, nhãn Ido và bưởi Năm Roi tạo nên khung cảnh thanh bình đậm chất quê.',
                'highlights' => [
                    'Tự tay hái và thưởng thức trái cây chín mọng ngay trên cành theo mùa vụ miệt vườn Vĩnh Long.',
                    'Ngả lưng trên những chiếc võng mắc dưới tán cây mát rượi, nhâm nhi dừa tươi và tận hưởng gió sông.',
                    'Mua trái cây tươi vừa hái tại vườn với mức giá nhà vườn thân thiện để mang về làm quà.',
                ],
                'tips' => 'Mùa chôm chôm và măng cụt rộ nhất từ tháng 5 đến tháng 8 dương lịch; các tháng khác vườn vẫn có nhãn, bưởi, mít và ổi theo mùa. Nên ghé vào buổi sáng hoặc đầu giờ chiều sau bữa trưa để nghỉ mát.',
            ],
            [
                'name' => 'Nhà cổ Cai Cường',
                'category' => 'Văn hóa',
                'short_desc' => 'Ngôi đại điền chủ hơn một thế kỷ bên rạch Cái Muối với kiến trúc giao thoa Pháp – Việt tinh xảo bậc nhất Vĩnh Long.',
                'location' => 'Bình Hòa Phước, Long Hồ, Vĩnh Long',
                'lat' => 10.2745,
                'lng' => 105.9875,
                'price' => 20000,
                'rating' => 4.7,
                'best_time' => '08:00 - 16:00',
                'overview' => 'Được xây dựng từ năm 1885 bởi gia đình ông Phạm Văn Bổn (Cai Cường), Nhà cổ Cai Cường nằm uy nghi bên bờ rạch Cái Muối thuộc xã Bình Hòa Phước, Cù lao An Bình. Ngôi nhà chữ Đinh kết hợp hài hòa vẻ bề thế của mặt tiền tân cổ điển Pháp với nội thất gỗ lim, gỗ căm xe chạm trổ tứ linh – bát bửu truyền thống Nam Bộ còn nguyên vẹn qua hơn trăm năm.',
                'highlights' => [
                    'Chiêm ngưỡng bao lam chạm lộng thếp vàng, bộ cột gỗ quý đen bóng và gạch bông cổ nhập từ Pháp thế kỷ XIX.',
                    'Lắng nghe câu chuyện thú vị về đời sống điền chủ Nam Bộ xưa và lịch sử khẩn hoang vùng cù lao Long Hồ.',
                    'Check-in mặt tiền kiến trúc Đông Dương cổ kính giữa khung cảnh vườn cây yên ả ven rạch.',
                ],
                'tips' => 'Khi tham quan bên trong gian thờ gia tiên, du khách nên giữ trật tự, ăn mặc lịch sự và hỏi ý kiến gia chủ trước khi chụp cận cảnh các hiện vật thờ tự.',
            ],
            [
                'name' => 'Chùa Tiên Châu',
                'category' => 'Tâm linh',
                'short_desc' => 'Ngôi cổ tự hơn 250 năm tuổi lâu đời nhất Vĩnh Long trên Cù lao An Bình, được công nhận Di tích lịch sử – văn hóa cấp Quốc gia.',
                'location' => 'Cù lao An Bình, Long Hồ, Vĩnh Long',
                'lat' => 10.2608,
                'lng' => 105.9725,
                'price' => 0,
                'rating' => 4.8,
                'best_time' => '07:00 - 17:00',
                'overview' => 'Chùa Tiên Châu (Tiên Châu Tự) hình thành từ giữa thế kỷ XVIII bên bãi bồi Tiên Châu thơ mộng, nhìn thẳng sang phố thị Vĩnh Long qua dòng Cổ Chiên. Trải qua hơn hai thế kỷ rưỡi, ngôi cổ tự vẫn lưu giữ kiến trúc tứ trụ truyền thống với 96 cột gỗ tròn vững chãi, khánh đồng, liễn đối sơn son thếp vàng và pho tượng Phật Di Đà đất sét sơn mài uy nghiêm.',
                'highlights' => [
                    'Chiêm bái ngôi chùa cổ xưa nhất vùng đất Long Hồ – Vĩnh Long với kết cấu gỗ xuyên trính chạm khắc tinh tế.',
                    'Tìm hiểu truyền thuyết Bãi Tiên gắn liền với tên gọi Tiên Châu và các cổ vật Phật giáo thế kỷ XIX.',
                    'Tản bộ trước sân chùa rợp bóng bồ đề, ngắm hoàng hôn buông dần trên mặt nước sông Cổ Chiên.',
                ],
                'tips' => 'Chùa mở cửa miễn phí đón khách thập phương; buổi chiều khoảng 15:00 – 16:30 là thời điểm rất đẹp để kết hợp lễ Phật thanh tịnh và ngắm cảnh sông nước trước khi qua phà về lại thành phố.',
            ],
            [
                'name' => 'Trang trại đà điểu Vinh Sang',
                'category' => 'Vui chơi',
                'short_desc' => 'Khu nuôi dưỡng và trải nghiệm tương tác cùng đàn đà điểu Châu Phi giữa không gian miệt vườn Cù lao An Bình.',
                'location' => 'Cù lao An Bình, Long Hồ, Vĩnh Long',
                'lat' => 10.2642,
                'lng' => 105.9760,
                'price' => 30000,
                'rating' => 4.5,
                'best_time' => '08:00 - 16:00',
                'overview' => 'Nằm liền kề tổ hợp sinh thái Vinh Sang trên Cù lao An Bình, khu trang trại đà điểu mang đến trải nghiệm mới lạ giữa vùng sông nước Cửu Long. Hàng chục cá thể đà điểu trưởng thành được chăm sóc trong sân cát rộng thoáng ven sông, rất thu hút các gia đình có trẻ nhỏ và nhóm bạn trẻ yêu thích khám phá.',
                'highlights' => [
                    'Tận tay cho đà điểu ăn cỏ xanh và tìm hiểu tập tính sinh học thú vị của loài chim lớn nhất hành tinh.',
                    'Thử sức cưỡi đà điểu chạy quanh sân cát dưới sự hướng dẫn an toàn của nhân viên trang trại.',
                    'Kết hợp tham quan vườn chim, hồ cá sấu và khu trò chơi dân gian ngay cạnh bên.',
                ],
                'tips' => 'Khi chụp ảnh gần hàng rào đà điểu, hạn chế cầm các vật dụng nhỏ sáng bóng như kính mát hay trang sức sát tầm mổ của đà điểu.',
            ],
            [
                'name' => 'Vườn sầu riêng Ri6 Bình Hòa Phước',
                'category' => 'Sinh thái',
                'short_desc' => 'Quê hương giống sầu riêng Ri6 cơm vàng hạt lép trứ danh Việt Nam trên vùng đất phù sa Bình Hòa Phước.',
                'location' => 'Bình Hòa Phước, Long Hồ, Vĩnh Long',
                'lat' => 10.2810,
                'lng' => 105.9920,
                'price' => 50000,
                'rating' => 4.8,
                'best_time' => '08:00 - 16:00 (Mùa rộ T4 - T7)',
                'overview' => 'Xã Bình Hòa Phước (huyện Long Hồ) chính là cái nôi khai sinh giống sầu riêng Ri6 nổi tiếng khắp cả nước do ông Sáu Ri lai tạo và nhân giống thành công. Ghé thăm các nhà vườn chuyên canh Ri6 trên cù lao, du khách được tản bộ dưới những gốc sầu riêng cổ thụ sai trĩu quả và thưởng thức múi sầu riêng chín cây vàng ươm, béo thơm đậm đà.',
                'highlights' => [
                    'Tìm hiểu câu chuyện nguồn gốc thương hiệu sầu riêng Ri6 ngay tại vùng đất tổ Bình Hòa Phước.',
                    'Thưởng thức sầu riêng chín rụng tự nhiên cơm vàng ráo tay, vị ngọt béo hài hòa vừa tách vỏ tại vườn.',
                    'Kết hợp tham quan vườn chôm chôm và các ngôi nhà cổ lân cận trên cùng tuyến đường cù lao.',
                ],
                'tips' => 'Nên liên hệ nhà vườn hoặc đi vào chính vụ từ tháng 4 đến tháng 7 dương lịch để có nhiều trái chín cây nhất và giá mua tại vườn tốt nhất.',
            ],
            [
                'name' => 'Làng gạch gốm Mang Thít',
                'category' => 'Di tích',
                'short_desc' => 'Di sản đương đại "Vương quốc đỏ" – làng gốm trăm năm với hàng trăm lò gạch gốm hình chóp rêu phong bên kênh Thầy Cai và sông Cổ Chiên.',
                'location' => 'Mang Thít, Vĩnh Long',
                'lat' => 10.1856,
                'lng' => 106.0125,
                'price' => 0,
                'rating' => 4.9,
                'best_time' => '07:30 - 10:00 & 15:30 - 17:30',
                'overview' => 'Trải dài dọc sông Cổ Chiên và kênh Thầy Cai thuộc huyện Mang Thít (cách trung tâm TP. Vĩnh Long khoảng 12–15 km), Làng gạch gốm Mang Thít là di sản kiến trúc làng nghề trăm năm độc nhất vô nhị của miền Tây. Hàng trăm lò gạch tròn cao vút phủ màu gạch nung đỏ cam pha lẫn lớp rêu phong cổ kính đứng san sát bên mặt nước tạo nên khung cảnh đẹp tựa thước phim điện ảnh.',
                'highlights' => [
                    'Check-in dãy lò gạch cổ ven kênh Thầy Cai (xã Mỹ Phước, Nhơn Phú) rực lên sắc đỏ ấm áp dưới nắng sớm.',
                    'Quan sát quy trình nhào đất sét, vô khuôn, phơi gạch mộc và xếp sản phẩm gốm đỏ thủ công của nghệ nhân địa phương.',
                    'Ngắm nhìn những đoàn ghe chở đất sét và gốm nung xuôi ngược trên dòng sông mang đậm hồn cốt Vĩnh Long.',
                ],
                'tips' => 'Tham quan dọc tuyến đường làng ven kênh hoàn toàn miễn phí. Khung giờ 08:00 – 10:00 sáng hoặc 15:30 – 17:30 chiều có ánh nắng xiên giúp lên màu gạch đỏ đẹp nhất và không quá nắng gắt.',
            ],
            [
                'name' => 'Nhà Gốm Tư Buôi',
                'category' => 'Văn hóa',
                'short_desc' => 'Không gian kiến trúc nhà truyền thống 3 gian 2 chái Nam Bộ bằng gốm đỏ Vĩnh Long độc đáo, tôn vinh tinh hoa làng gốm bản địa.',
                'location' => 'Phường 5, TP. Vĩnh Long, Vĩnh Long',
                'lat' => 10.2475,
                'lng' => 105.9862,
                'price' => 30000,
                'rating' => 4.8,
                'best_time' => '08:00 - 17:00',
                'overview' => 'Tọa lạc tại Phường 5, TP. Vĩnh Long trên cung đường kết nối trung tâm thành phố với vùng gốm Mang Thít, Nhà Gốm Tư Buôi là tâm huyết hơn ba thập kỷ của nghệ nhân Nguyễn Văn Buôi nhằm tôn vinh đất sét và nghề gốm Vĩnh Long. Toàn bộ quần thể nhà cổ 3 gian 2 chái, cổng tam quan, hàng rào, bàn ghế cho đến vật dụng trang trí đều được chế tác kỳ công từ gốm đỏ nung truyền thống.',
                'highlights' => [
                    'Chiêm ngưỡng ngôi nhà truyền thống Nam Bộ bằng gốm đỏ lớn nhất Việt Nam với sắc đỏ ấm cúng và hoa văn chạm nổi tinh xảo.',
                    'Khám phá hàng trăm tác phẩm gốm mỹ nghệ, lu khạp xưa và góc tái hiện không gian sinh hoạt Nam Bộ hoài cổ.',
                    'Lưu lại những khung hình nghệ thuật đậm chất di sản gốm Vĩnh Long và chọn mua quà lưu niệm gốm thủ công nhỏ xinh.',
                ],
                'tips' => 'Trang phục tông trắng, kem, be hoặc áo bà ba, áo dài truyền thống cực kỳ nổi bật trên nền kiến trúc gốm đỏ đặc trưng của Nhà Gốm Tư Buôi.',
            ],
            [
                'name' => 'Văn Thánh Miếu Vĩnh Long',
                'category' => 'Văn hóa',
                'short_desc' => '"Quốc Tử Giám miền Tây" xây dựng từ năm 1864 bên bờ sông Long Hồ, biểu tượng hiếu học và văn hiến vùng đất Vĩnh Long.',
                'location' => 'Phường 4, TP. Vĩnh Long, Vĩnh Long',
                'lat' => 10.2431,
                'lng' => 105.9734,
                'price' => 0,
                'rating' => 4.8,
                'best_time' => '07:30 - 17:00',
                'overview' => 'Khởi công năm 1864 dưới sự chủ xướng của Kinh lược sứ Phan Thanh Giản và Đốc học Nguyễn Thông, Văn Thánh Miếu Vĩnh Long là một trong ba Văn Thánh Miếu đầu tiên tại Nam Bộ để đề cao truyền thống tôn sư trọng đạo. Quần thể di tích cấp Quốc gia này tọa lạc bên dòng sông Long Hồ thoáng mát với cổng tam quan cổ kính, hai hàng sao cổ thụ trăm năm tuổi thẳng tắp dẫn vào điện Đại Thành và Tụy Văn Lâu uy nghiêm.',
                'highlights' => [
                    'Tản bộ dưới hai hàng cây sao cổ thụ hơn 150 năm tuổi xanh mướt, yên tĩnh bậc nhất lòng thành phố.',
                    'Tham quan Tụy Văn Lâu hai tầng kiến trúc cổ tinh mỹ – nơi thờ các bậc tiền hiền và danh thần Phan Thanh Giản.',
                    'Đọc văn bia lịch sử và cảm nhận chiều sâu văn hóa của vùng đất "Địa linh nhân kiệt" Vĩnh Long.',
                ],
                'tips' => 'Di tích mở cửa miễn phí mỗi ngày; buổi chiều khoảng 15:00 – 16:30 nắng xuyên qua hàng sao cổ thụ trên lối thần đạo tạo nên khung cảnh vô cùng thơ mộng và thanh bình.',
            ],
            [
                'name' => 'Đường Gốm đỏ và Hoa Vĩnh Long',
                'category' => 'Văn hóa',
                'short_desc' => 'Tuyến đường nghệ thuật gốm đỏ dài bậc nhất Việt Nam tái hiện di sản lò gạch Mang Thít, điểm check-in biểu tượng của TP. Vĩnh Long.',
                'location' => 'Phường 9, TP. Vĩnh Long, Vĩnh Long',
                'lat' => 10.2512,
                'lng' => 105.9638,
                'price' => 0,
                'rating' => 4.9,
                'best_time' => '16:00 - 20:30 (Hoàng hôn & lên đèn)',
                'overview' => 'Nằm trên trục đường nối Phạm Hùng và Võ Văn Kiệt (Phường 9, gần Trung tâm Hành chính tỉnh Vĩnh Long), Đường Gốm đỏ và Hoa Vĩnh Long là công trình nghệ thuật công cộng xác lập kỷ lục Việt Nam được hàng vạn du khách yêu thích. Hàng ngàn sản phẩm gốm đỏ bản địa từ các làng nghề Mang Thít, Long Hồ được sắp đặt khéo léo thành mô hình lò gạch thu nhỏ, cổng gốm, thác hoa và tiểu cảnh văn hóa đồng bằng.',
                'highlights' => [
                    'Check-in mô hình cụm lò gạch gốm đỏ biểu tượng và các tiểu cảnh thuyền hoa, lu gốm trải dài rực rỡ.',
                    'Tản bộ trong không gian quảng trường thoáng rộng, mát mẻ, rất thuận tiện cho cả gia đình và nhóm bạn.',
                    'Chiêm ngưỡng tuyến đường lung linh ánh đèn nghệ thuật khi phố thị Vĩnh Long lên đèn vào buổi tối.',
                ],
                'tips' => 'Ghé thăm từ 16:30 chiều đến tối giúp bạn vừa đón nắng chiều dịu mát để chụp ảnh rõ nét chất liệu gốm đỏ, vừa ngắm cảnh lung linh khi đèn trang trí bật sáng.',
            ],
            [
                'name' => 'Chùa Phật Ngọc Xá Lợi Vĩnh Long',
                'category' => 'Tâm linh',
                'short_desc' => 'Ngôi chùa uy nghi gần cầu Mỹ Thuận nổi bật với bảo tháp 9 tầng cao 45m và tôn tượng Quan Thế Âm lộ thiên trang nghiêm.',
                'location' => 'Tân Ngãi, TP. Vĩnh Long, Vĩnh Long',
                'lat' => 10.2645,
                'lng' => 105.9218,
                'price' => 0,
                'rating' => 4.9,
                'best_time' => '07:00 - 17:30',
                'overview' => 'Tọa lạc tại phường Tân Ngãi ngay cửa ngõ phía Tây TP. Vĩnh Long gần cầu Mỹ Thuận, Chùa Phật Ngọc Xá Lợi là trung tâm văn hóa tâm linh Phật giáo bề thế bậc nhất miền Tây. Ngôi chùa gây ấn tượng mạnh từ xa với Đại bảo tháp Xá Lợi 9 tầng cao 45m uy nghiêm tôn trí ba viên xá lợi Phật thiêng liêng cùng tôn tượng Đức Quán Thế Âm cao 32m hiền từ hướng nhìn ra vùng đất trù phú.',
                'highlights' => [
                    'Chiêm bái Đại bảo tháp 9 tầng kiến trúc truyền thống Việt Nam kết hợp mái đao cong vút tinh xảo.',
                    'Ngắm nhìn hệ thống cột gỗ lim khổng lồ, cổng tam quan đồ sộ và khuôn viên sân chùa thoáng rộng, thanh tịnh.',
                    'Thu trọn vào tầm mắt khung cảnh đồng bằng Vĩnh Long và cầu Mỹ Thuận từ khu vực khuôn viên chùa.',
                ],
                'tips' => 'Chùa mở cửa tự do, có bãi đỗ xe máy và ô tô rộng rãi thuận tiện; du khách lưu ý mặc trang phục kín đáo, lịch sự khi vào chánh điện và bảo tháp.',
            ],
            [
                'name' => 'Bảo tàng Vĩnh Long',
                'category' => 'Văn hóa',
                'short_desc' => 'Nơi lưu giữ hàng ngàn hiện vật lịch sử, văn hóa Kinh – Hoa – Khmer vùng đất Vĩnh Long bên bến sông Cổ Chiên rợp bóng cổ thụ.',
                'location' => 'Phường 1, TP. Vĩnh Long, Vĩnh Long',
                'lat' => 10.2548,
                'lng' => 105.9739,
                'price' => 0,
                'rating' => 4.7,
                'best_time' => '07:30 - 11:00 & 13:30 - 16:30',
                'overview' => 'Nằm ngay số 1 đường Phan Bội Châu đối diện công viên bến tàu du lịch Vĩnh Long (Phường 1), Bảo tàng Vĩnh Long sở hữu khuôn viên rợp bóng những cây cổ thụ hơn trăm năm tuổi từng là dinh thự hành chính xưa. Hệ thống nhà trưng bày giới thiệu sinh động tiến trình khai mở Long Hồ dinh (1732), di vật văn hóa Óc Eo, nghệ thuật truyền thống của ba dân tộc Kinh – Hoa – Khmer và truyền thống lịch sử hào hùng của tỉnh.',
                'highlights' => [
                    'Tham quan các phòng trưng bày chuyên đề khảo cổ học Óc Eo, nông cụ khẩn hoang và gốm cổ Nam Bộ.',
                    'Dạo bước chụp ảnh trong sân vườn rợp bóng cây xà cừ, cây dầu đại thụ ngay sát bờ sông Cổ Chiên mát rượi.',
                    'Vị trí trung tâm cực kỳ thuận lợi để đi bộ kết nối bến phà An Bình và Chợ Vĩnh Long chỉ trong vài phút.',
                ],
                'tips' => 'Bảo tàng miễn phí vé tham quan; lưu ý khung nghỉ trưa từ 11:00 đến 13:30 nên bạn hãy sắp xếp ghé vào giữa buổi sáng (khoảng 09:00 – 10:30) hoặc đầu giờ chiều.',
            ],
            [
                'name' => 'Chợ Vĩnh Long',
                'category' => 'Văn hóa',
                'short_desc' => 'Khu chợ trung tâm sầm uất bên bến sông Cổ Chiên, thiên đường ẩm thực bản địa và đặc sản bánh tét, nem, trái cây miền Tây làm quà.',
                'location' => 'Phường 1, TP. Vĩnh Long, Vĩnh Long',
                'lat' => 10.2542,
                'lng' => 105.9758,
                'price' => 0,
                'rating' => 4.7,
                'best_time' => '06:00 - 13:30',
                'overview' => 'Nằm ngay trung tâm Phường 1 tiếp giáp sông Cổ Chiên và rạch Cái Cá, Chợ Vĩnh Long là nơi phản ánh rõ nét nhất sự trù phú của vùng đất nằm giữa sông Tiền và sông Hậu. Từng dãy sạp đầy ắp trái cây miệt vườn vừa chở từ cù lao sang, quầy bánh dân gian thơm lừng nước cốt dừa và các gian hàng khô, mắm, bánh kẹo đặc sản tạo nên bức tranh giao thương rộn ràng, thân tình.',
                'highlights' => [
                    'Chọn mua đặc sản Vĩnh Long chính gốc làm quà: bánh tét ba nhân (chuối, đậu, mỡ), bưởi Năm Roi Bình Minh, cam xoàn Trà Ôn, chôm chôm và khoai lang Bình Tân.',
                    'Thưởng thức ẩm thực sáng – trưa bình dân nức tiếng như hủ tiếu Vĩnh Long, bún nước lèo, bánh xèo, chè đậu và bánh bò nướng.',
                    'Cảm nhận sự hiếu khách, hào sảng trong tiếng chào mời mộc mạc của các cô dì tiểu thương miền Tây.',
                ],
                'tips' => 'Ghé chợ vào buổi trưa ngày cuối hành trình trước khi lên xe về nhà là lựa chọn lý tưởng nhất để trái cây và bánh tét mua làm quà giữ được độ tươi ngon trọn vẹn.',
            ],
            [
                'name' => 'Cầu Mỹ Thuận',
                'category' => 'Văn hóa',
                'short_desc' => 'Cây cầu dây văng đầu tiên tại Việt Nam bắc qua sông Tiền, biểu tượng cửa ngõ tự hào của người dân Vĩnh Long.',
                'location' => 'Tân Hòa, TP. Vĩnh Long, Vĩnh Long',
                'lat' => 10.2789,
                'lng' => 105.9108,
                'price' => 0,
                'rating' => 4.8,
                'best_time' => '16:30 - 19:30 (Hoàng hôn sông Tiền)',
                'overview' => 'Khánh thành năm 2000 và nay sánh đôi cùng cầu Mỹ Thuận 2 hiện đại kế bên, Cầu Mỹ Thuận không chỉ là huyết mạch giao thông nối liền TP. Hồ Chí Minh – Tiền Giang với Vĩnh Long và miền Tây Nam Bộ mà còn là công trình kiến trúc biểu tượng in đậm trong ký ức bao thế hệ. Nhìn từ bờ sông phường Tân Hòa – Tân Ngãi, nhịp cầu dây văng vươn cao hùng vĩ trên mặt sông Tiền mênh mông đầy ấn tượng.',
                'highlights' => [
                    'Chiêm ngưỡng song cầu Mỹ Thuận 1 và Mỹ Thuận 2 sừng sững giữa dòng sông Tiền rộng lớn lúc hoàng hôn.',
                    'Thưởng thức cà phê ven sông phía bờ Vĩnh Long, hóng gió mát và ngắm tàu thuyền xuôi ngược dưới chân cầu.',
                    'Điểm chào đón ấn tượng ngay cửa ngõ bắt đầu hoặc kết thúc hành trình khám phá Vĩnh Long.',
                ],
                'tips' => 'Không dừng đỗ xe trực tiếp trên mặt cầu để chụp ảnh; bạn nên xuống khu vực công viên và các quán cà phê ven bờ sông phía Tân Ngãi – Tân Hòa để vừa an toàn vừa có góc chụp toàn cảnh đẹp nhất.',
            ],
            [
                'name' => 'Khu lưu niệm Phạm Hùng',
                'category' => 'Di tích',
                'short_desc' => 'Khu di tích lịch sử cấp Quốc gia trang nghiêm giữa vườn cây xanh mát tưởng niệm Chủ tịch Hội đồng Bộ trưởng Phạm Hùng.',
                'location' => 'Long Phước, Long Hồ, Vĩnh Long',
                'lat' => 10.2158,
                'lng' => 105.9845,
                'price' => 0,
                'rating' => 4.8,
                'best_time' => '07:30 - 11:00 & 13:30 - 16:30',
                'overview' => 'Tọa lạc tại xã Long Phước, huyện Long Hồ (cách trung tâm TP. Vĩnh Long khoảng 6 km theo Quốc lộ 53 hướng đi Mang Thít – Trà Ôn), Khu lưu niệm Chủ tịch Hội đồng Bộ trưởng Phạm Hùng là địa chỉ đỏ văn hóa – lịch sử tiêu biểu của tỉnh Vĩnh Long. Khuôn viên rộng hơn 3 ha rợp bóng cây xanh tái hiện tỉ mỉ những dấu mốc cuộc đời và sự nghiệp cống hiến kiên trung của người con ưu tú quê hương Long Hồ.',
                'highlights' => [
                    'Dâng hương tại nhà lễ tưởng niệm kiến trúc truyền thống và tham quan nhà trưng bày hàng trăm tư liệu, kỷ vật quý.',
                    'Xem các mô hình tái hiện tỷ lệ 1:1 giàu xúc cảm như phòng biệt giam Côn Đảo và ngôi nhà làm việc tại căn cứ Trung ương Cục.',
                    'Không gian công viên cây xanh, hồ sen thanh bình rất thuận đường kết hợp trên cung đường đi Mang Thít hoặc Trà Ôn.',
                ],
                'tips' => 'Khu lưu niệm mở cửa miễn phí và có thuyết minh viên tận tình hỗ trợ đoàn khách; vui lòng chọn trang phục lịch sự khi vào dâng hương.',
            ],
            [
                'name' => 'Khu du lịch Trường Huy',
                'category' => 'Vui chơi',
                'short_desc' => 'Tổ hợp sinh thái, ẩm thực và giải trí quy mô lớn ven tuyến tránh Quốc lộ 1A tại cửa ngõ TP. Vĩnh Long.',
                'location' => 'Tân Ngãi, TP. Vĩnh Long, Vĩnh Long',
                'lat' => 10.2325,
                'lng' => 105.9412,
                'price' => 40000,
                'rating' => 4.5,
                'best_time' => '08:00 - 17:00',
                'overview' => 'Trải rộng trên diện tích hơn 10 ha tại khu vực cửa ngõ TP. Vĩnh Long, Khu du lịch Trường Huy kết hợp hài hòa cảnh quan hồ nước, tiểu cảnh vườn hoa miền Tây với khu vui chơi giải trí hiện đại và nhà hàng ẩm thực đồng quê. Đây là điểm nghỉ chân, dã ngoại cuối tuần thuận tiện cho các gia đình và đoàn du khách.',
                'highlights' => [
                    'Tham gia các hoạt động vui chơi dưới nước, chèo thuyền kayak, đạp thiên nga và khu trò chơi thiếu nhi.',
                    'Check-in cầu gỗ, hồ sen, khu nhà chòi mái lá ven mặt hồ thoáng mát.',
                    'Thưởng thức thực đơn đặc sản miền sông nước trong không gian chòi thủy tạ riêng tư.',
                ],
                'tips' => 'Khuôn viên rộng nên bạn nên mang nón rộng vành và giày bệt êm chân để thoải mái dạo quanh các khu tiểu cảnh.',
            ],
            [
                'name' => 'Chợ nổi Trà Ôn',
                'category' => 'Văn hóa',
                'short_desc' => 'Chợ nổi lâu đời cuối dòng sông Hậu mang đậm nét văn hóa giao thương thương hồ mộc mạc của vùng đất Trà Ôn, Vĩnh Long.',
                'location' => 'Trà Ôn, Vĩnh Long',
                'lat' => 9.9614,
                'lng' => 105.9186,
                'price' => 0,
                'rating' => 4.7,
                'best_time' => '05:30 - 08:30 (Sáng sớm trên sông Hậu)',
                'overview' => 'Nằm cách vàm Trà Ôn khoảng 250 m về phía hạ lưu sông Hậu, Chợ nổi Trà Ôn là một trong những khu chợ nổi cổ xưa gắn liền với con nước lớn – nước ròng miền Tây. Không ồn ào thương mại hóa, những chiếc ghe bầu chở đầy cam sành, khoai từ, bưởi, bí đỏ treo trên cây "bẹo" tạo nên khung cảnh sông nước chân chất, bình dị lúc bình minh.',
                'highlights' => [
                    'Đón ánh bình minh rực rỡ trên dòng sông Hậu mênh mông và tìm hiểu nét văn hóa treo hàng trên "cây bẹo".',
                    'Thưởng thức tô bún bò viên, hủ tiếu nóng hổi hay ly cà phê kho ngay trên mạn thuyền bồng bềnh.',
                    'Mua nông sản tươi ngon trực tiếp từ các thương hồ vùng Trà Ôn – Tam Bình như cam xoàn và nhãn xuồng.',
                ],
                'tips' => 'Chợ nổi họp nhộn nhịp nhất từ 05:30 đến trước 08:00 sáng và đông ghe hơn vào những ngày con nước lớn (quanh mùng 1 và rằm âm lịch).',
            ],
            [
                'name' => 'Chùa Phước Hậu (Vườn kinh đá)',
                'category' => 'Tâm linh',
                'short_desc' => 'Tổ đình cổ kính bên bờ sông Hậu nổi tiếng với Vườn kinh Phật khắc trên hàng trăm phiến đá xanh độc bản Việt Nam.',
                'location' => 'Ngãi Tứ, Trà Ôn, Vĩnh Long',
                'lat' => 9.9723,
                'lng' => 105.9087,
                'price' => 0,
                'rating' => 4.8,
                'best_time' => '07:30 - 17:00',
                'overview' => 'Tọa lạc yên bình bên bờ sông Hậu thuộc xã Ngãi Tứ, huyện Trà Ôn, Tổ đình Phước Hậu không chỉ là ngôi chùa lịch sử có kiến trúc khang trang kết hợp Đông – Tây hài hòa mà còn sở hữu Vườn kinh đá đầu tiên tại Việt Nam. Dưới bóng cây bồ đề và vườn cảnh thanh tịnh, 250 tấm đá xanh nguyên khối khắc trang trọng 500 trang kinh Pháp Cú bằng cả tiếng Việt lẫn chữ Phạn tạo nên không gian chiêm nghiệm đầy ấn tượng.',
                'highlights' => [
                    'Chiêm ngưỡng Vườn kinh đá xếp theo hình dáng lá bồ đề tỏa nhánh với hàng trăm bia kinh chạm khắc tinh xảo.',
                    'Lễ Phật tại chánh điện uy nghiêm và tham quan bảo tháp 7 tầng giữa khung cảnh vườn tược xanh mướt ven sông Hậu.',
                    'Kết hợp hoàn hảo trong buổi sáng cùng Chợ nổi Trà Ôn chỉ cách đó vài km dọc bờ sông.',
                ],
                'tips' => 'Chùa mở cửa miễn phí quanh năm; không gian vườn kinh đá rất tĩnh lặng, phù hợp để tản bộ chậm rãi đọc những lời kinh ý nghĩa về cuộc sống.',
            ],
        ];
    }

    /**
     * Danh sách điểm đến mở rộng tại Bến Tre và Trà Vinh với từ khóa chủ đề rõ ràng và giá vé thực tế.
     *
     * @return list<array{
     *     name: string,
     *     category: string,
     *     short_desc: string,
     *     location: string,
     *     lat: float,
     *     lng: float,
     *     price: int,
     *     rating: float,
     *     best_time: string,
     *     overview?: string,
     *     highlights?: list<string>,
     *     tips?: string
     * }>
     */
    private function benTreAndTraVinhDestinations(): array
    {
        return [
            [
                'name' => 'Cồn Phụng',
                'category' => 'Sinh thái',
                'short_desc' => 'Khu du lịch sinh thái miệt vườn xứ dừa nổi tiếng trên sông Tiền với di tích Đạo Dừa, xưởng kẹo dừa và đờn ca tài tử.',
                'location' => 'Châu Thành, Bến Tre',
                'lat' => 10.3347,
                'lng' => 106.3392,
                'price' => 50000,
                'rating' => 4.7,
                'best_time' => '08:00 - 16:30',
            ],
            [
                'name' => 'Cồn Quy',
                'category' => 'Sinh thái',
                'short_desc' => 'Một trong tứ linh cồn miệt vườn xứ dừa trên sông Tiền mang vẻ đẹp sông nước hoang sơ, trái cây bốn mùa và đờn ca tài tử.',
                'location' => 'Châu Thành, Bến Tre',
                'lat' => 10.3280,
                'lng' => 106.3150,
                'price' => 20000,
                'rating' => 4.6,
                'best_time' => '08:00 - 16:00',
            ],
            [
                'name' => 'Cồn Ốc',
                'category' => 'Sinh thái',
                'short_desc' => 'Cù lao miệt vườn xứ dừa ngập tràn bóng dừa xanh mát và các vườn trái cây trù phú ven sông Hàm Luông.',
                'location' => 'Giồng Trôm, Bến Tre',
                'lat' => 10.2115,
                'lng' => 106.4250,
                'price' => 0,
                'rating' => 4.6,
                'best_time' => '08:00 - 16:30',
            ],
            [
                'name' => 'KDL sinh thái Lan Vương',
                'category' => 'Vui chơi',
                'short_desc' => 'Không gian vui chơi miệt vườn xứ dừa rộn ràng với trò chạy cầu ván, đu dây, tát mương bắt cá và chèo xuồng.',
                'location' => 'TP. Bến Tre, Bến Tre',
                'lat' => 10.2285,
                'lng' => 106.3520,
                'price' => 30000,
                'rating' => 4.7,
                'best_time' => '08:00 - 17:00',
            ],
            [
                'name' => 'KDL Làng Bè',
                'category' => 'Vui chơi',
                'short_desc' => 'Điểm vui chơi sinh thái miệt vườn dưới chân cầu Rạch Miễu với cảnh quan sông nước xứ dừa và ẩm thực đồng quê.',
                'location' => 'An Khánh, Châu Thành, Bến Tre',
                'lat' => 10.3420,
                'lng' => 106.3280,
                'price' => 30000,
                'rating' => 4.6,
                'best_time' => '08:00 - 17:00',
            ],
            [
                'name' => 'Sân chim Vàm Hồ',
                'category' => 'Sinh thái',
                'short_desc' => 'Khu bảo tồn sinh thái rừng ngập mặn duyên hải Ba Tri với hàng vạn cá thể cò, vạc trú ngụ bên sông Ba Lai.',
                'location' => 'Ba Tri, Bến Tre',
                'lat' => 10.1340,
                'lng' => 106.5620,
                'price' => 40000,
                'rating' => 4.7,
                'best_time' => '15:00 - 17:30',
            ],
            [
                'name' => 'Lăng mộ Nguyễn Đình Chiểu',
                'category' => 'Di tích',
                'short_desc' => 'Khu di tích lịch sử – văn hóa cấp Quốc gia đặc biệt tại vùng duyên hải Ba Tri tưởng niệm Danh nhân văn hóa Nguyễn Đình Chiểu.',
                'location' => 'Ba Tri, Bến Tre',
                'lat' => 10.0512,
                'lng' => 106.5925,
                'price' => 0,
                'rating' => 4.8,
                'best_time' => '07:30 - 17:00',
            ],
            [
                'name' => 'Vườn trái cây Cái Mơn',
                'category' => 'Sinh thái',
                'short_desc' => 'Vương quốc miệt vườn trái cây sầu riêng, chôm chôm, măng cụt và làng hoa kiểng lớn nhất xứ dừa giáp ranh Vĩnh Long.',
                'location' => 'Chợ Lách, Bến Tre',
                'lat' => 10.2015,
                'lng' => 106.1280,
                'price' => 40000,
                'rating' => 4.8,
                'best_time' => '08:00 - 15:30',
            ],
            [
                'name' => 'Chùa Viên Minh',
                'category' => 'Tâm linh',
                'short_desc' => 'Ngôi cổ tự Phật giáo tâm linh hơn trăm năm tuổi với kiến trúc trang nghiêm nằm giữa trung tâm TP. Bến Tre.',
                'location' => 'TP. Bến Tre, Bến Tre',
                'lat' => 10.2390,
                'lng' => 106.3760,
                'price' => 0,
                'rating' => 4.7,
                'best_time' => '07:00 - 17:30',
            ],
            [
                'name' => 'Biển Cồn Bửng',
                'category' => 'Sinh thái',
                'short_desc' => 'Bãi biển duyên hải hoang sơ tại Thạnh Phú lý tưởng để tắm biển, đón gió biển bình minh và thưởng thức hải sản nghêu, cua biển tươi sống.',
                'location' => 'Thạnh Phú, Bến Tre',
                'lat' => 9.8820,
                'lng' => 106.6120,
                'price' => 0,
                'rating' => 4.6,
                'best_time' => '06:00 - 10:00 & 15:30 - 18:00',
                'overview' => 'Nằm ven bờ biển Đông thuộc huyện duyên hải Thạnh Phú (Bến Tre), Biển Cồn Bửng (Biển Thạnh Phú) giữ được nét đẹp bình yên, mộc mạc của vùng cửa biển phù sa miền Tây. Bãi cát thoai thoải trải dài cùng những quán hải sản ven biển phục vụ nghêu hấp sả, cua biển Thạnh Phú, tôm tít và cá khoai tươi rói vừa đánh bắt trong ngày.',
                'highlights' => [
                    'Tắm biển, dạo bộ hóng gió mát lành trên bãi biển Cồn Bửng hoang sơ, không xô bồ đông đúc.',
                    'Thưởng thức hải sản tươi sống giá bình dân ngay sát bờ biển, đặc biệt là cua biển và ốc viết Thạnh Phú.',
                    'Ngắm bình minh rực rỡ trên mặt biển Đông và tìm hiểu đời sống ngư dân vùng duyên hải.',
                ],
                'tips' => 'Biển Cồn Bửng miễn phí tham quan; thời điểm đẹp nhất là mùa nắng từ tháng 12 đến tháng 5 khi gió êm và hải sản rất dồi dào.',
            ],
            [
                'name' => 'Làng nghề bánh tráng Mỹ Lồng',
                'category' => 'Văn hóa',
                'short_desc' => 'Làng nghề văn hóa truyền thống xứ dừa với món bánh tráng nướng nước cốt dừa thơm béo được công nhận Di sản phi vật thể quốc gia.',
                'location' => 'Giồng Trôm, Bến Tre',
                'lat' => 10.2250,
                'lng' => 106.4350,
                'price' => 0,
                'rating' => 4.7,
                'best_time' => '06:30 - 11:00',
            ],
            [
                'name' => 'Khu lưu niệm Nguyễn Thị Định',
                'category' => 'Di tích',
                'short_desc' => 'Khu di tích lịch sử trang nghiêm lưu giữ những kỷ vật về Nữ tướng Nguyễn Thị Định trên quê hương xứ dừa Đồng Khởi.',
                'location' => 'Giồng Trôm, Bến Tre',
                'lat' => 10.2140,
                'lng' => 106.4520,
                'price' => 0,
                'rating' => 4.8,
                'best_time' => '07:30 - 16:30',
            ],
            [
                'name' => 'Cồn Phú Đa',
                'category' => 'Sinh thái',
                'short_desc' => 'Cồn sinh thái miệt vườn bên sông Cổ Chiên nổi tiếng với khu bảo tồn ốc gạo và đặc sản bánh xèo ốc gạo trứ danh.',
                'location' => 'Chợ Lách, Bến Tre',
                'lat' => 10.2480,
                'lng' => 106.1750,
                'price' => 20000,
                'rating' => 4.6,
                'best_time' => '08:00 - 16:30',
            ],
            [
                'name' => 'KDL sinh thái Hạ Thảo',
                'category' => 'Vui chơi',
                'short_desc' => 'Khu du lịch nghỉ dưỡng kết hợp vui chơi sinh thái miệt vườn xứ dừa thoáng mát dành cho gia đình.',
                'location' => 'Nhơn Thạnh, TP. Bến Tre, Bến Tre',
                'lat' => 10.2180,
                'lng' => 106.3980,
                'price' => 40000,
                'rating' => 4.6,
                'best_time' => '08:00 - 17:00',
            ],
            [
                'name' => 'Làng nghề kẹo dừa Mỏ Cày',
                'category' => 'Văn hóa',
                'short_desc' => 'Cái nôi văn hóa của nghề thắng kẹo dừa thủ công truyền thống trứ danh xứ dừa Bến Tre.',
                'location' => 'Mỏ Cày, Bến Tre',
                'lat' => 10.1520,
                'lng' => 106.3340,
                'price' => 0,
                'rating' => 4.7,
                'best_time' => '08:00 - 16:30',
            ],
            [
                'name' => 'Ao Bà Om',
                'category' => 'Di tích',
                'short_desc' => 'Danh thắng di tích văn hóa Khmer cấp Quốc gia tĩnh lặng với mặt hồ vuông vức và hàng trăm cây sao, dầu cổ thụ bộ rễ kỳ thú.',
                'location' => 'TP. Trà Vinh, Trà Vinh',
                'lat' => 9.9312,
                'lng' => 106.3115,
                'price' => 0,
                'rating' => 4.8,
                'best_time' => '07:00 - 10:00 & 15:30 - 17:30',
            ],
            [
                'name' => 'Chùa Âng (Angkorajaborey)',
                'category' => 'Tâm linh',
                'short_desc' => 'Ngôi cổ tự tâm linh Phật giáo Khmer hơn nghìn năm tuổi lộng lẫy bậc nhất Trà Vinh nằm ngay cạnh Ao Bà Om.',
                'location' => 'TP. Trà Vinh, Trà Vinh',
                'lat' => 9.9320,
                'lng' => 106.3105,
                'price' => 0,
                'rating' => 4.9,
                'best_time' => '07:30 - 17:00',
            ],
            [
                'name' => 'Chùa Hang (Kompong Chrêy)',
                'category' => 'Tâm linh',
                'short_desc' => 'Ngôi chùa văn hóa Khmer cổ kính độc đáo với cổng phụ hình vòm hang động và xưởng điêu khắc gỗ gốc cây nghệ thuật.',
                'location' => 'Châu Thành, Trà Vinh',
                'lat' => 9.8785,
                'lng' => 106.2950,
                'price' => 0,
                'rating' => 4.8,
                'best_time' => '07:30 - 17:00',
            ],
            [
                'name' => 'Biển Ba Động',
                'category' => 'Sinh thái',
                'short_desc' => 'Bãi biển duyên hải nổi tiếng bậc nhất miền Tây để tắm biển, dạo đồi cát hàng phi lao rì rào và thưởng thức hải sản tươi sống.',
                'location' => 'Duyên Hải, Trà Vinh',
                'lat' => 9.6840,
                'lng' => 106.5680,
                'price' => 0,
                'rating' => 4.7,
                'best_time' => '06:00 - 10:00 & 15:30 - 18:00',
                'overview' => 'Tọa lạc tại thị xã Duyên Hải (Trà Vinh), Biển Ba Động là điểm du lịch biển tiêu biểu hiếm hoi của vùng Đồng bằng sông Cửu Long sở hữu bãi cát trải dài hơn 10 km cùng rặng phi lao cổ thụ xanh ngát chắn gió. Nước biển êm sóng, không gian thoáng đãng kết hợp cùng cụm Điện Gió Đông Hải và Thiền viện Trúc Lâm ngay lân cận tạo nên cung đường nghỉ dưỡng biển – duyên hải cực kỳ hấp dẫn.',
                'highlights' => [
                    'Tắm biển, dạo bộ trên bãi cát mịn dài hàng cây số và hít thở bầu không khí biển trong lành dưới hàng dương xanh.',
                    'Thưởng thức đại tiệc hải sản miền biển Duyên Hải tươi ngon: chù ụ rang me, nghêu hấp, tôm sú biển, mực nướng và cá kèo.',
                    'Ngắm nhìn những cánh quạt điện gió khổng lồ ngoài khơi xa từ dọc bờ biển lúc bình minh và hoàng hôn.',
                ],
                'tips' => 'Bãi biển mở cửa tự do miễn phí; kết hợp tham quan Thiền viện Trúc Lâm Trà Vinh và Điện Gió Đông Hải trong cùng một ngày sẽ tạo thành lịch trình đi biển trọn vẹn nhất.',
            ],
            [
                'name' => 'Thiền viện Trúc Lâm Trà Vinh',
                'category' => 'Tâm linh',
                'short_desc' => 'Ngôi thiền viện tâm linh uy nghi vùng duyên hải nằm sát bãi biển Ba Động, mang đậm kiến trúc Phật giáo Trúc Lâm thanh tịnh.',
                'location' => 'Duyên Hải, Trà Vinh',
                'lat' => 9.6750,
                'lng' => 106.5520,
                'price' => 0,
                'rating' => 4.8,
                'best_time' => '07:00 - 17:30',
            ],
            [
                'name' => 'KDL sinh thái Cù lao Long Trị',
                'category' => 'Sinh thái',
                'short_desc' => 'Cù lao sinh thái miệt vườn giữa sông Cổ Chiên với thảm thực vật rừng bần ngập mặn và vườn cây ăn trái mát lành.',
                'location' => 'TP. Trà Vinh, Trà Vinh',
                'lat' => 9.9650,
                'lng' => 106.3450,
                'price' => 30000,
                'rating' => 4.6,
                'best_time' => '08:00 - 16:30',
            ],
            [
                'name' => 'Bảo tàng văn hóa Khmer',
                'category' => 'Văn hóa',
                'short_desc' => 'Bảo tàng kiến trúc truyền thống trưng bày và bảo tồn kho tàng di sản văn hóa, trang phục và nghệ thuật Khmer Nam Bộ.',
                'location' => 'TP. Trà Vinh, Trà Vinh',
                'lat' => 9.9315,
                'lng' => 106.3125,
                'price' => 0,
                'rating' => 4.7,
                'best_time' => '07:30 - 11:00 & 13:30 - 16:30',
            ],
            [
                'name' => 'Chùa Cò (Nodol)',
                'category' => 'Tâm linh',
                'short_desc' => 'Ngôi cổ tự văn hóa Khmer rợp bóng tre xanh là mái nhà sinh thái bình yên của hàng vạn cánh cò, vạc mỗi chiều về.',
                'location' => 'Trà Cú, Trà Vinh',
                'lat' => 9.7650,
                'lng' => 106.2650,
                'price' => 0,
                'rating' => 4.7,
                'best_time' => '15:30 - 18:00',
            ],
            [
                'name' => 'Cù lao Tân Quy',
                'category' => 'Sinh thái',
                'short_desc' => 'Cù lao miệt vườn trái cây trù phú giữa sông Hậu nổi tiếng với đặc sản măng cụt Tân Quy, chôm chôm và sầu riêng.',
                'location' => 'Cầu Kè, Trà Vinh',
                'lat' => 9.8920,
                'lng' => 106.0520,
                'price' => 40000,
                'rating' => 4.8,
                'best_time' => '08:00 - 16:00',
            ],
            [
                'name' => 'Điện Gió Đông Hải',
                'category' => 'Sinh thái',
                'short_desc' => 'Cánh đồng điện gió trên biển duyên hải với hàng chục tua-bin quạt gió khổng lồ vươn ra biển khơi tuyệt đẹp và hải sản ven bờ.',
                'location' => 'Đông Hải, Duyên Hải, Trà Vinh',
                'lat' => 9.6120,
                'lng' => 106.5350,
                'price' => 0,
                'rating' => 4.9,
                'best_time' => '15:30 - 18:00 (Hoàng hôn trên biển)',
                'overview' => 'Vươn mình ra vùng biển duyên hải Đông Hải (Duyên Hải, Trà Vinh), công trình Điện Gió Đông Hải gây choáng ngợp với cây cầu dẫn dài vươn thẳng ra khơi cùng hàng chục trụ tua-bin quạt gió trắng muốt cao sừng sững giữa sóng nước mênh mông. Đây là tọa độ check-in biển – điện gió hiện đại và lãng mạn bậc nhất miền Tây Nam Bộ, đặc biệt vào khoảnh khắc mặt trời đỏ rực lặn xuống đường chân trời.',
                'highlights' => [
                    'Chụp ảnh check-in cực ấn tượng dọc bờ kè biển với hậu cảnh là dàn tua-bin điện gió khổng lồ giữa đại dương.',
                    'Đón làn gió biển mát rượi và ngắm hoàng hôn nhuộm vàng mặt biển duyên hải Trà Vinh.',
                    'Thưởng thức hải sản tươi sống như cua biển, ghẹ, tôm tích và cá biển nướng tại các quán ven biển Đông Hải – Ba Động.',
                ],
                'tips' => 'Điểm ngắm điện gió ven bờ hoàn toàn miễn phí; khung giờ từ 15:30 đến 18:00 chiều có nắng dịu và ánh hoàng hôn đẹp nhất để chụp ảnh.',
            ],
        ];
    }

    /**
     * Dựng nội dung HTML chi tiết cho trang thông tin điểm đến.
     *
     * @param  array{
     *     name: string,
     *     category: string,
     *     short_desc: string,
     *     location: string,
     *     lat: float,
     *     lng: float,
     *     price: int,
     *     rating: float,
     *     best_time: string,
     *     overview?: string,
     *     highlights?: list<string>,
     *     tips?: string
     * }  $dest
     */
    private function buildDetailedHtml(array $dest): string
    {
        $overview = $dest['overview'] ?? sprintf(
            'Tọa lạc tại %s, <strong>%s</strong> là một trong những điểm dừng chân giàu bản sắc của cung đường khám phá miền Tây sông nước. Không gian nơi đây kết hợp hài hòa vẻ đẹp thiên nhiên mộc mạc, nhịp sống hiền hòa bên sông cùng chiều sâu văn hóa bản địa lâu đời.',
            e($dest['location']),
            e($dest['name'])
        );

        $highlights = $dest['highlights'] ?? [
            'Khám phá cảnh quan đặc trưng và tìm hiểu nếp sinh hoạt mộc mạc, hiếu khách của người dân miền Tây.',
            'Thưởng thức các món đặc sản địa phương tươi ngon mang đậm hương vị phù sa sông Tiền – sông Hậu.',
            'Lưu giữ những khung hình kỷ niệm giàu cảm xúc cùng gia đình và bạn bè giữa không gian thoáng đãng.',
        ];

        $priceLabel = $dest['price'] > 0
            ? number_format($dest['price'], 0, ',', '.').'đ/người'
            : 'Miễn phí vé vào cổng';

        $tips = $dest['tips'] ?? sprintf(
            'Khung giờ tham quan lý tưởng nhất là %s. Du khách nên chuẩn bị trang phục thoáng mát, giày dép êm chân và mũ nón nhẹ để thuận tiện di chuyển khám phá trọn vẹn khuôn viên.',
            e($dest['best_time'])
        );

        $highlightItems = '';
        foreach ($highlights as $item) {
            $highlightItems .= '<li class="leading-relaxed">'.e($item).'</li>';
        }

        return '
            <div class="space-y-6 text-gray-700 leading-relaxed text-base">
                <p class="text-xl font-medium text-gray-900 leading-snug">'.e($dest['short_desc']).'</p>
                <p>'.$overview.'</p>
                <h3 class="text-2xl font-bold text-gray-900 mt-8 mb-3">Điểm nhấn trải nghiệm</h3>
                <ul class="list-disc pl-6 space-y-2.5 my-4 text-gray-700">'.$highlightItems.'</ul>
                <h3 class="text-2xl font-bold text-gray-900 mt-8 mb-3">Thông tin &amp; kinh nghiệm tham quan</h3>
                <p><strong>Thời điểm đẹp nhất:</strong> '.e($dest['best_time']).' &bull; <strong>Vé tham quan tham khảo:</strong> '.$priceLabel.'.</p>
                <p>'.e($tips).'</p>
            </div>
        ';
    }
}
