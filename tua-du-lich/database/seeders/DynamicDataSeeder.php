<?php

namespace Database\Seeders;

use App\Models\DanhGia;
use App\Models\Food;
use App\Models\TuaDuLich;
use App\Models\User;
use Illuminate\Database\Seeder;

class DynamicDataSeeder extends Seeder
{
    public function run()
    {
        // Add Tours (Lịch trình mẫu)
        TuaDuLich::updateOrCreate(
            ['slug' => 've-xu-gom-do'],
            [
                'name' => 'Về Xứ Gốm Đỏ Mang Thít & Đêm Cù Lao Yên Bình',
                'duration' => '2 Ngày 1 Đêm',
                'budget_level' => 'Văn hóa & Nghỉ dưỡng',
                'price' => 1850000,
                'description' => 'Bến tàu Vĩnh Long → Lạc bước lò gạch Thầy Cai → Sunset ngắm sông Cổ Chiên. Đạp xe vườn chôm chôm An Bình → Thưởng thức cá tai tượng chiên xù → Mua kẹo dừa nướng.',
                'status' => 'active',
            ]
        );

        TuaDuLich::updateOrCreate(
            ['slug' => 'binh-minh-cho-noi'],
            [
                'name' => 'Bình Minh Chợ Nổi Trà Ôn & Ẩm Thực Miệt Vườn Xứ Nam',
                'duration' => '1 Ngày',
                'budget_level' => 'Sông nước & Ẩm thực',
                'price' => 750000,
                'description' => 'Đón bình minh tại ngã ba sông Hậu → Ăn sáng bún bò sủi tăm thuyền chợ nổi. Tham quan nhà cổ Cai Cường → Trải nghiệm hái nhãn lồng tươi tại vườn.',
                'status' => 'active',
            ]
        );

        // Add Foods
        Food::updateOrCreate(
            ['name' => 'Cá Tai Tượng Chiên Xù'],
            [
                'description' => 'Lớp vảy vàng rộm giòn tan, cuốn bánh tráng rau rừng chấm nước mắm me chua ngọt đánh thức mọi giác quan.',
                'location' => 'Quán ven sông Cổ Chiên',
                'tag' => 'Đặc sản Cù Lao',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAz5h9DY19oXK-uYDxONKogEUJOsa6EW1N6lOl7oV8ypxX2nqzmcI9cTGT-SXvB8OQ7NnOevBqT1IlNLzolu-urMBzqIyhyVrY9xNz1WxNE7JLbOrA7s4YSlH-xhhtckZJnaeshOTtLI-F0JPLW-1Mo2f9HoHu7U6veW9FusVsnlgVc46kRWkpUyCeGpkHLwtyj9ALI18FCI8Mz5eic5H50xc2EnqY2Sp5d4WncYXCDyEn8XozL-sXcKA',
            ]
        );
        Food::updateOrCreate(
            ['name' => 'Khoai Lang Mắm Sống Bình Tân'],
            [
                'description' => 'Sự kết hợp bất ngờ giữa vị ngọt bùi của khoai bẻ vụn, dừa nạo béo ngậy và mắm cá linh nồng nàn.',
                'location' => 'Vùng chuyên canh khoai Bình Tân',
                'tag' => 'Lạ miệng',
            ]
        );
        Food::updateOrCreate(
            ['name' => 'Lẩu Cua Đồng Nhúng Rau Rừng'],
            [
                'description' => 'Vị ngọt tự nhiên của cua đồng bãi bồi quyện với hơn 10 loại rau dại miệt vườn tươi non.',
                'location' => 'Quán ven sông Cổ Chiên',
                'tag' => 'Ấm lòng buổi chiều',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBh3V_wGWtQglNIMAgsVPteAplIjTQqa6mR3D3N9iixqANGsgTbajanguWf3310dryhwa0MmE00FwFdcT7qe4RNfV9Nf0CksCcG2bJGM_G0sIp9lJ_hweJgHBfCctC6maJ33QVYbq9lUBSiOmg5bIP3wXPUdkKhmt260kR1V2gp09Qb47sUHZlajuA0y_kvk-zB5EAUoOc1QmwyUbzjc_MGSBOMHqN6kRcEMAWNBlKrFfatKkZxe9xROw',
            ]
        );

        // Add Reviews
        $users = User::all();
        $userId = $users->count() > 0 ? $users->first()->id : User::factory()->create()->id;

        DanhGia::updateOrCreate(
            ['comment' => 'Tính năng tính con nước sông Tiền của app chuẩn đến từng phút! Nhóm mình đi thuyền xuyên rạch đúng lúc nước ròng vừa lên, nước trong veo len lỏi vườn bưởi cực kỳ chill.'],
            [
                'user_id' => $userId,
                'rating' => 5,
                'images' => json_encode(['reviewer_name' => 'Hoàng Nam & Mai Anh', 'reviewer_desc' => 'Hà Nội • Chuyến đi 2N1Đ', 'reviewer_avatar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAP9jk7HuGqA4ZEN4WSI5vUcyO5gdAfMuT4pSxuO4enXCbiIRBn3Cxe5woNBk_yNuM8QjPz7Qaf5KasWeV59-pUgLCI_8cKz-guzhtVRD1rb6T7LdTK1HzDDfTmwoKoyXOcR8R6V2SSe1RB2a85lEK7cl3x7H53S5Y8LGJFLl_d7Y6BUB6xwiZ_rsaaXH9-_op205X1WCbkYXl2Y-K94ezLbq6VLgd-Cv4s8OizmnN2HYBzO5KXgr7uEA']),
            ]
        );
        DanhGia::updateOrCreate(
            ['comment' => 'Mang Thít vượt xa kỳ vọng! Các lò gạch cũ mang vẻ đẹp huyền bí như phim viễn tưởng. AI gợi ý cho mình đến lúc 4 giờ chiều ánh sáng chiếu xiên đẹp mê mẩn.'],
            [
                'user_id' => $userId,
                'rating' => 5,
                'images' => json_encode(['reviewer_name' => 'Elena Rostova', 'reviewer_desc' => 'Solo Traveler • Đức', 'reviewer_avatar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDr8Xr9tRqmVjvUssxOQUjmfdrPC5HySFWW1HCRoevNWZhPHqZGb-S4psCEdgqo-ma4UceYbOPVJHFQ393FcCdJgee0XEMdkqB3udUkngC0leQbgSNkg9jGQlPx74cSSt6Cp6b1V6EJhwSMjRUdOENjH2JchRE3T_xLta2n_zAkvJGPRtwniw-hC3qy1U5zNT5ROnTgCv-5S8YZ55YOsBY_1s_6LWcCyoUiARZalGd-fDwyi8dU94f66A']),
            ]
        );
        DanhGia::updateOrCreate(
            ['comment' => 'Cả nhà có người già và trẻ con nên rất ngại di chuyển nhiều. Lịch trình AI cá nhân hóa thiết kế chặng nghỉ hợp lý tại nhà vườn Út Trinh, trẻ con thích mê tát mương.'],
            [
                'user_id' => $userId,
                'rating' => 5,
                'images' => json_encode(['reviewer_name' => 'Gia đình Bác Trần Tuấn', 'reviewer_desc' => 'TP. Hồ Chí Minh • Chuyến đi gia đình', 'reviewer_avatar' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCq6J8fBPjNpjEYv_wE4LiHx8PLoahMRexVoarH3sQwW1qVQ4gCq0UIqxFogR0fidamv0ecBlIwPWDD--ztvQYLFarGYAYjd05MgYRaV9BJXJ_r8iGVjS4EqYzJDriJR4fm8qB0jtHZHrG_gMHCs8bZj1uVwE053cQOh9jcXTvVrozUMx3j6l8F7SLo8UoUEIqfyirJ5C2cfnDXEVJ2A3HX33PFBitAbHCYCbCpEtQ3b3A-Icg6UQcuCQ']),
            ]
        );
    }
}
