<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DepartureController as AdminDepartureController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\GuideController as AdminGuideController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\TourController as AdminTourController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ChuyenDiController;
use App\Http\Controllers\DangNhapController;
use App\Http\Controllers\DanhGiaController;
use App\Http\Controllers\DatTuaController;
use App\Http\Controllers\DiemDenController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\KeHoachAiController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TrangChuController;
use App\Http\Controllers\TuaDuLichController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [DangNhapController::class, 'index'])->name('login');
Route::post('/login', [DangNhapController::class, 'login']);
Route::get('/logout', [DangNhapController::class, 'logout'])->name('logout')->middleware('check_login');
Route::get('/dang-nhap', [DangNhapController::class, 'index']);

Route::get('/register', [DangNhapController::class, 'registerView'])->name('register');
Route::post('/register', [DangNhapController::class, 'signup']);
Route::get('/dang-ky', [DangNhapController::class, 'registerView'])->name('dang-ky');
Route::post('/dang-ky', [DangNhapController::class, 'signup']);

// Quên & Khôi phục mật khẩu (Gửi email mật khẩu tạm + link đổi mật khẩu)
Route::get('/quen-mat-khau', [DangNhapController::class, 'forgotPasswordView'])->name('password.request');
Route::get('/forgot-password', [DangNhapController::class, 'forgotPasswordView']);
Route::post('/quen-mat-khau', [DangNhapController::class, 'sendResetLinkEmail'])->name('password.email');
Route::post('/forgot-password', [DangNhapController::class, 'sendResetLinkEmail']);

// Nhận link từ Email để đặt lại mật khẩu mới
Route::get('/dat-lai-mat-khau/{token}', [DangNhapController::class, 'resetPasswordForm'])->name('password.reset.form');
Route::get('/reset-password/{token}', [DangNhapController::class, 'resetPasswordForm']);
Route::post('/dat-lai-mat-khau', [DangNhapController::class, 'updatePasswordWithToken'])->name('password.update.token');
Route::post('/reset-password', [DangNhapController::class, 'updatePasswordWithToken']);

// Đổi mật khẩu (Dành cho người dùng đã đăng nhập)
Route::middleware('check_login')->group(function () {
    Route::get('/doi-mat-khau', [DangNhapController::class, 'changePasswordView'])->name('password.change');
    Route::get('/change-password', [DangNhapController::class, 'changePasswordView']);
    Route::post('/doi-mat-khau', [DangNhapController::class, 'changePassword'])->name('password.change.submit');
    Route::post('/change-password', [DangNhapController::class, 'changePassword']);
});

// Google OAuth
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
// Route::get('/auth/google/callback', [GoogleController::class, 'callback']);

Route::get('/', [TrangChuController::class, 'index'])->name('home');
Route::get('/mobile', [TrangChuController::class, 'indexMobile'])->name('homeMobile');

Route::get('/tours/{slug}', [TuaDuLichController::class, 'show'])->name('tour');
Route::get('/tours/{slug}/mobile', [TuaDuLichController::class, 'showMobile'])->name('tourMobile');
Route::get('/destinations', [DiemDenController::class, 'index'])->name('destinations');
Route::get('/destinations/mobile', [DiemDenController::class, 'indexMobile'])->name('destinationsMobile');
Route::get('/destinations/{slug}', [DiemDenController::class, 'show'])->name('destination');

Route::get('/ai-planner', [KeHoachAiController::class, 'index'])->name('planner');
Route::get('/ai-planner/mobile', [KeHoachAiController::class, 'indexMobile'])->name('plannerMobile');

Route::get('/trips/offline-guide', [ChuyenDiController::class, 'offlineGuide'])->name('trip');
Route::get('/trips/offline-guide/mobile', [ChuyenDiController::class, 'offlineGuideMobile'])->name('tripMobile');

Route::get('/tours', [TuaDuLichController::class, 'index'])->name('tours');
Route::get('/tours/mobile', [TuaDuLichController::class, 'indexMobile'])->name('toursMobile');

// Các chức năng bắt buộc phải đăng nhập (Bảo vệ thông tin & tự động lấy thông tin người dùng)
Route::middleware(['check_login'])->group(function () {
    Route::get('/ai-planner/saved', [KeHoachAiController::class, 'savedIndex'])->name('planner.saved.index');
    Route::post('/ai-planner/saved', [KeHoachAiController::class, 'storeSaved'])->name('planner.saved.store');
    Route::delete('/ai-planner/saved/{savedItinerary}', [KeHoachAiController::class, 'destroySaved'])->name('planner.saved.destroy');

    Route::match(['get', 'post'], '/booking/checkout', [DatTuaController::class, 'checkout'])->name('checkout');
    Route::match(['get', 'post'], '/booking/ticket', [DatTuaController::class, 'ticket'])->name('ticket');
    Route::get('/reviews/create', [DanhGiaController::class, 'create'])->name('review');
    Route::post('/reviews/create', [DanhGiaController::class, 'add'])->name('review.store');
    Route::get('/reviews/create/mobile', [DanhGiaController::class, 'createMobile'])->name('reviewMobile');

    // Cổng thanh toán VNPay (Đặt cọc 20% hoặc thanh toán 100%)
    Route::get('/payment/process/{booking_id}', [PaymentController::class, 'processPayment'])->name('payment.process');
    Route::get('/payment/demo-confirm/{booking_id}', [PaymentController::class, 'demoConfirm'])->name('payment.demo.confirm');
});

// Giao diện tham khảo thanh toán VNPay độc lập & tiếp nhận kết quả trả về
Route::get('/payment', [PaymentController::class, 'index'])->name('vnpay.index');
Route::post('/payment/create', [PaymentController::class, 'createPayment'])->name('payment.create');
Route::post('/payment/vnpay-create', [PaymentController::class, 'createPayment'])->name('vnpay.create');
Route::get('/payment/vnpay-return', [PaymentController::class, 'vnpayReturn'])->name('vnpay.return');

// HỆ THỐNG QUẢN TRỊ LỮ HÀNH & CẨM NANG ĐIỂM ĐẾN (ADMIN PORTAL 4.0)
Route::get('/tts-audio', [AdminDestinationController::class, 'streamAudio'])->name('tts.audio');

Route::prefix('admin')->name('admin.')->middleware(['check_login:admin,nhan_vien'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.home');

    // Quản lý Cẩm nang Điểm đến & Danh mục
    Route::get('/destinations', [AdminDestinationController::class, 'index'])->name('destinations.index');
    Route::post('/destinations', [AdminDestinationController::class, 'store'])->name('destinations.store');
    Route::put('/destinations/{destination}', [AdminDestinationController::class, 'update'])->name('destinations.update');
    Route::delete('/destinations/{destination}', [AdminDestinationController::class, 'destroy'])->name('destinations.destroy');

    Route::post('/categories', [AdminDestinationController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [AdminDestinationController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminDestinationController::class, 'destroyCategory'])->name('categories.destroy');

    // Quản lý Tour du lịch, Lịch trình theo ngày & Hoạt động điểm đến
    Route::get('/tours', [AdminTourController::class, 'index'])->name('tours.index');
    Route::post('/tours', [AdminTourController::class, 'store'])->name('tours.store');
    Route::get('/tours/{tour}', [AdminTourController::class, 'show'])->name('tours.show');
    Route::put('/tours/{tour}', [AdminTourController::class, 'update'])->name('tours.update');
    Route::delete('/tours/{tour}', [AdminTourController::class, 'destroy'])->name('tours.destroy');
    Route::post('/tours/{tour}/optimize-route', [AdminTourController::class, 'optimizeRoute'])->name('tours.optimize-route');

    Route::post('/tours/{tour}/itineraries', [AdminTourController::class, 'storeItinerary'])->name('tours.itineraries.store');
    Route::put('/itineraries/{itinerary}', [AdminTourController::class, 'updateItinerary'])->name('itineraries.update');
    Route::delete('/itineraries/{itinerary}', [AdminTourController::class, 'destroyItinerary'])->name('itineraries.destroy');

    Route::post('/itineraries/{itinerary}/activities', [AdminTourController::class, 'storeActivity'])->name('activities.store');
    Route::put('/activities/{activity}', [AdminTourController::class, 'updateActivity'])->name('activities.update');
    Route::delete('/activities/{activity}', [AdminTourController::class, 'destroyActivity'])->name('activities.destroy');

    // Quản lý Lịch khởi hành & Chỗ trống
    Route::get('/departures', [AdminDepartureController::class, 'index'])->name('departures.index');
    Route::post('/departures', [AdminDepartureController::class, 'store'])->name('departures.store');
    Route::put('/departures/{departure}', [AdminDepartureController::class, 'update'])->name('departures.update');
    Route::delete('/departures/{departure}', [AdminDepartureController::class, 'destroy'])->name('departures.destroy');

    // Quản lý Đơn đặt Tour & Vé điện tử QR Pass
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.updateStatus');
    Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');

    // Quản lý Đánh giá & Phản hồi
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    // Quản lý Đội ngũ Hướng dẫn viên
    Route::get('/guides', [AdminGuideController::class, 'index'])->name('guides.index');
    Route::post('/guides', [AdminGuideController::class, 'store'])->name('guides.store');
    Route::put('/guides/{guide}', [AdminGuideController::class, 'update'])->name('guides.update');
    Route::delete('/guides/{guide}', [AdminGuideController::class, 'destroy'])->name('guides.destroy');

    // Quản lý Tài khoản & Phân quyền
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});
