<?php

namespace Tests\Feature;

use App\Models\DanhGia;
use App\Models\DonDatTua;
use App\Models\LichKhoiHanh;
use App\Models\TuaDuLich;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ReviewPageTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Đảm bảo giao diện đánh giá desktop gọn sạch, không có chức năng tặng tip và dữ liệu giả.
     */
    public function test_desktop_review_page_renders_clean_ui_without_tip_or_fake_data(): void
    {
        $response = $this->actingAsSessionCustomer()->get(route('review'));

        $response->assertOk();
        $response->assertSee('Chia sẻ trải nghiệm thực tế', false);
        $response->assertSee('Gửi Đánh Giá', false);
        $response->assertSee('Để sau / Quay về trang Vé đã đặt', false);

        foreach ($this->forbiddenTipStrings() as $forbidden) {
            $response->assertDontSee($forbidden, false);
        }

        $response->assertDontSee('aida-public', false);
        $response->assertDontSee('Bác Ba Chèo Đò', false);
        $response->assertDontSee('Út Trinh Homestay', false);
        $response->assertDontSee('Lê Hoàng Minh', false);
    }

    /**
     * Trang chi tiết tour phải truyền đúng tour_id vào nút Viết đánh giá và /reviews/create nhận đúng tour_id đó.
     */
    public function test_review_create_resolves_exact_tour_id_and_stores_review_for_that_tour(): void
    {
        $bookedTour = TuaDuLich::orderBy('id')->firstOrFail();
        $targetTour = TuaDuLich::where('id', '!=', $bookedTour->id)->first() ?? TuaDuLich::create([
            'ten' => 'Tour Kiểm Tra Đánh Giá Riêng',
            'duong_dan' => 'tour-kiem-tra-danh-gia-'.uniqid(),
            'tom_tat' => 'Tóm tắt tour kiểm tra',
            'mo_ta_chi_tiet' => '<p>Mô tả tour kiểm tra</p>',
            'so_ngay' => 1,
            'so_dem' => 0,
            'gia_co_ban' => 500000,
            'muc_ngan_sach' => 'Tiết kiệm',
        ]);

        $user = User::create([
            'ten' => 'Người Dùng Đánh Giá',
            'email' => 'reviewcheck.'.uniqid().'@example.com',
            'mat_khau' => bcrypt('Password123!'),
            'vai_tro' => 'khach_hang',
        ]);

        // Người dùng có đơn ở tour 0 nhưng bấm "Viết đánh giá" ở trang tour 1
        $depBooked = LichKhoiHanh::create([
            'id_tua' => $bookedTour->id,
            'ngay_khoi_hanh' => now()->addDays(5)->toDateString(),
            'ngay_ket_thuc' => now()->addDays(6)->toDateString(),
            'gia' => 1000000,
            'tong_so_cho' => 16,
            'so_cho_trong' => 15,
            'trang_thai' => 'available',
            'loai_lich' => 'ghep_doan',
        ]);

        DonDatTua::create([
            'id_nguoi_dung' => $user->id,
            'id_lich_khoi_hanh' => $depBooked->id,
            'ten_khach_hang' => $user->ten,
            'email_khach_hang' => $user->email,
            'sdt_khach_hang' => '0901234567',
            'so_nguoi_lon' => 1,
            'so_tre_em' => 0,
            'tong_tien' => 1000000,
            'trang_thai' => 'paid',
            'phuong_thuc_thanh_toan' => 'vnpay',
        ]);

        $tourPage = $this->get(route('tour', $targetTour->duong_dan));
        $tourPage->assertOk();
        $tourPage->assertSee(route('review', ['tour_id' => $targetTour->id]), false);

        $session = [
            'is_logged_in' => true,
            'user_id' => $user->id,
            'user' => $user,
            'user_role' => 'khach_hang',
        ];

        $reviewPage = $this->withSession($session)->get(route('review', ['tour_id' => $targetTour->id]));
        $reviewPage->assertOk();
        $reviewPage->assertSee('Tour #'.$targetTour->id);
        $reviewPage->assertSee($targetTour->ten);
        // Không gắn nhầm booking_id của tour khác
        $reviewPage->assertSee('name="booking_id" value=""', false);

        $postResponse = $this->withSession($session)->post(route('review.store'), [
            'id_tua' => $targetTour->id,
            'diem_danh_gia' => 5,
            'binh_luan' => 'Trải nghiệm lịch trình rất hợp lý, cảnh đẹp và phục vụ chu đáo.',
        ]);

        $postResponse->assertRedirect(route('tour', $targetTour->duong_dan));
        $postResponse->assertSessionHas('success');

        $savedReview = DanhGia::latest('id')->firstOrFail();
        $this->assertSame($targetTour->id, $savedReview->id_tua);
        $this->assertSame($user->id, $savedReview->id_nguoi_dung);
        $this->assertNull($savedReview->id_don_dat);
    }

    /**
     * Đảm bảo giao diện đánh giá mobile đã bỏ hoàn toàn chức năng tặng tip.
     */
    public function test_mobile_review_page_renders_without_tip_feature(): void
    {
        $response = $this->actingAsSessionCustomer()->get(route('reviewMobile'));

        $response->assertOk();
        $response->assertSee('Gửi đánh giá trải nghiệm', false);

        foreach ($this->forbiddenTipStrings() as $forbidden) {
            $response->assertDontSee($forbidden, false);
        }
    }

    /**
     * Tạo session đăng nhập khách hàng hợp lệ cho middleware check_login.
     */
    private function actingAsSessionCustomer(): self
    {
        $user = new User([
            'ten' => 'Khách Hàng Đánh Giá',
            'email' => 'reviewer@example.com',
            'vai_tro' => 'khach_hang',
        ]);
        $user->id = 888;

        return $this->withSession([
            'is_logged_in' => true,
            'user_id' => 888,
            'user' => $user,
            'user_role' => 'khach_hang',
        ]);
    }

    /**
     * Danh sách chuỗi liên quan tới chức năng tặng tip không được phép xuất hiện.
     *
     * @return list<string>
     */
    private function forbiddenTipStrings(): array
    {
        return [
            'Cảm ơn Người Dẫn Đường',
            'tiền thưởng tip',
            'Tặng tip',
            'Tặng Tip',
            'Mức tiền gửi tặng Bác Ba',
            'Nguồn tiền thanh toán tip',
            'Chọn mức bồi dưỡng',
            'tip-toggle',
            'custom-tip',
        ];
    }
}
