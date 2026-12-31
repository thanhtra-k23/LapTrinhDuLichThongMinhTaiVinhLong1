<?php

namespace App\Http\Controllers;

use App\Models\DonDatTua;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Hiển thị giao diện thanh toán đơn hàng (Theo mẫu tham khảo tích hợp VNPay).
     */
    public function index(Request $request): View
    {
        $bookingId = $request->query('booking_id');
        $booking = $bookingId ? DonDatTua::with(['departure.tour'])->find($bookingId) : null;

        $amount = 10000;
        $orderInfo = 'Thanh toan don hang test';

        if ($booking) {
            $amount = $booking->loai_thanh_toan === 'dat_coc_20'
                ? ($booking->so_tien_coc ?: (int) round($booking->tong_tien * 0.20))
                : $booking->tong_tien;
            $orderInfo = 'Coc 20% tour #'.$booking->id.' - '.($booking->departure->tour->ten ?? 'Vinh Long');
        }

        $status = session('status') ?? $request->query('status');
        $message = session('message') ?? $request->query('message');

        return view('payment.index', compact('amount', 'orderInfo', 'booking', 'status', 'message'));
    }

    /**
     * Bắt đầu quy trình thanh toán cho đơn đặt tour qua VNPay (tính 20% đặt cọc).
     */
    public function processPayment(Request $request, $booking_id): View|RedirectResponse
    {
        $booking = DonDatTua::with(['departure.tour', 'user'])->find($booking_id);

        if (! $booking) {
            return redirect()->route('ticket')
                ->with('info', 'Vé & Tour của bạn đã được thanh toán. Dưới đây là danh sách vé điện tử đã đặt.');
        }

        $addon = Cache::get("booking_addon_{$booking->id}");

        if (! is_array($addon) && in_array($booking->trang_thai, ['confirmed', 'deposited', 'paid'], true)) {
            return redirect()->route('ticket', ['booking_id' => $booking->id])
                ->with('info', 'Đơn đặt vé này đã được thanh toán thành công.');
        }

        if (is_array($addon)) {
            $amount = max(1000, (int) ($addon['pay_now'] ?? 0));
            $orderInfo = 'Coc 20% dat them ve don #'.$booking->id.' - '.($booking->departure->tour->ten ?? 'Vinh Long');
            $isDepositFlow = true;
        } else {
            $amount = $booking->loai_thanh_toan === 'dat_coc_20'
                ? ($booking->so_tien_coc ?: (int) round($booking->tong_tien * 0.20))
                : $booking->tong_tien;
            $orderInfoPrefix = $booking->loai_thanh_toan === 'dat_coc_20' ? 'Coc 20% ' : 'Thanh toan ';
            $orderInfo = $orderInfoPrefix.'tour #'.$booking->id.' - '.($booking->departure->tour->ten ?? 'Vinh Long');
            $isDepositFlow = $booking->loai_thanh_toan === 'dat_coc_20';
        }

        $vnp_TmnCode = env('VNP_TMN_CODE');
        $isLiveConfigured = ! empty($vnp_TmnCode) && $vnp_TmnCode !== 'Dien_Ma_Website_Cua_Ban';

        if ($isLiveConfigured) {
            return $this->generateVnpayRedirect(
                amount: $amount,
                txnRef: (string) $booking->id,
                orderInfo: $orderInfo,
                clientIp: $request->ip() ?: '127.0.0.1',
                bankCode: $request->input('bank_code')
            );
        }

        // Môi trường Sandbox: Chuyển hướng sang giao diện Cổng VNPay với bước nhập thẻ NCB và xác thực OTP 123456
        return $this->renderVnpayGateway(
            amount: $amount,
            txnRef: (string) $booking->id,
            orderInfo: $orderInfo,
            isDeposit: $isDepositFlow,
            booking: $booking
        );
    }

    /**
     * Phương thức tạo URL và chuyển hướng đến VNPay từ form POST (Hỗ trợ route('vnpay.create')).
     */
    public function createPayment(Request $request): View|RedirectResponse
    {
        $bookingId = $request->input('booking_id');
        if ($bookingId) {
            return $this->processPayment($request, $bookingId);
        }

        // Trường hợp thanh toán test theo mẫu tham khảo
        $amount = (int) $request->input('amount', 10000);
        $orderInfo = (string) $request->input('order_info', 'Thanh toan don hang test');
        $txnRef = (string) rand(100000, 999999);

        $vnp_TmnCode = env('VNP_TMN_CODE');
        $isLiveConfigured = ! empty($vnp_TmnCode) && $vnp_TmnCode !== 'Dien_Ma_Website_Cua_Ban';

        if ($isLiveConfigured) {
            return $this->generateVnpayRedirect(
                amount: $amount,
                txnRef: $txnRef,
                orderInfo: $orderInfo,
                clientIp: $request->ip() ?: '127.0.0.1',
                bankCode: $request->input('bank_code')
            );
        }

        // Hiển thị cổng VNPAY với quy trình chuẩn: Nhập thẻ NCB -> Xác thực OTP 123456
        return $this->renderVnpayGateway(
            amount: $amount,
            txnRef: $txnRef,
            orderInfo: $orderInfo,
            isDeposit: false,
            booking: null
        );
    }

    /**
     * Hiển thị giao diện cổng thanh toán VNPAY Sandbox với quy trình đầy đủ: Nhập thẻ & Xác thực OTP.
     */
    protected function renderVnpayGateway(
        int $amount,
        string $txnRef,
        string $orderInfo,
        bool $isDeposit = false,
        ?DonDatTua $booking = null
    ): View {
        $hashSecret = (string) (env('VNP_HASH_SECRET') ?: 'Dien_Chuoi_Bi_Mat_Cua_Ban');
        $bankTranNo = 'VNP'.time();
        $payDate = date('YmdHis');
        $transactionNo = (string) time();

        $inputData = [
            'vnp_Amount' => $amount * 100,
            'vnp_BankCode' => 'NCB',
            'vnp_BankTranNo' => $bankTranNo,
            'vnp_CardType' => 'ATM',
            'vnp_OrderInfo' => $orderInfo,
            'vnp_PayDate' => $payDate,
            'vnp_ResponseCode' => '00',
            'vnp_TmnCode' => 'DEMOVNPAY',
            'vnp_TransactionNo' => $transactionNo,
            'vnp_TransactionStatus' => '00',
            'vnp_TxnRef' => $txnRef,
        ];

        ksort($inputData);
        $i = 0;
        $hashData = '';
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData .= '&'.urlencode($key).'='.urlencode($value);
            } else {
                $hashData .= urlencode($key).'='.urlencode($value);
                $i = 1;
            }
        }
        $secureHash = hash_hmac('sha512', $hashData, $hashSecret);

        $cancelUrl = $booking
            ? route('checkout', ['tour_id' => $booking->departure->id_tua ?? 1])
            : route('vnpay.index');

        return view('payment.vnpay_gateway', [
            'amount' => $amount,
            'txnRef' => $txnRef,
            'orderInfo' => $orderInfo,
            'isDeposit' => $isDeposit,
            'booking' => $booking,
            'secureHash' => $secureHash,
            'cancelUrl' => $cancelUrl,
            'bankTranNo' => $bankTranNo,
            'payDate' => $payDate,
            'transactionNo' => $transactionNo,
        ]);
    }

    /**
     * Tạo URL và chữ ký bảo mật SHA-512 chuyển hướng sang cổng thanh toán VNPay thực tế.
     */
    protected function generateVnpayRedirect(
        int $amount,
        string $txnRef,
        string $orderInfo,
        string $clientIp,
        ?string $bankCode = null
    ): RedirectResponse {
        $vnp_TmnCode = env('VNP_TMN_CODE');
        $vnp_HashSecret = env('VNP_HASH_SECRET');
        $vnp_Url = env('VNP_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html');
        $vnp_Returnurl = env('VNP_RETURN_URL', route('vnpay.return'));

        $cleanOrderInfo = mb_substr((string) preg_replace('/[^a-zA-Z0-9\s#\-]/', '', $orderInfo), 0, 250);

        $inputData = [
            'vnp_Version' => '2.1.0',
            'vnp_TmnCode' => $vnp_TmnCode,
            'vnp_Amount' => $amount * 100, // VNPay quy định nhân 100
            'vnp_Command' => 'pay',
            'vnp_CreateDate' => date('YmdHis'),
            'vnp_CurrCode' => 'VND',
            'vnp_IpAddr' => $clientIp,
            'vnp_Locale' => 'vn',
            'vnp_OrderInfo' => $cleanOrderInfo,
            'vnp_OrderType' => 'billpayment',
            'vnp_ReturnUrl' => $vnp_Returnurl,
            'vnp_TxnRef' => $txnRef,
        ];

        if (! empty($bankCode)) {
            $inputData['vnp_BankCode'] = $bankCode;
        }

        ksort($inputData);
        $query = '';
        $i = 0;
        $hashdata = '';
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&'.urlencode($key).'='.urlencode($value);
            } else {
                $hashdata .= urlencode($key).'='.urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key).'='.urlencode($value).'&';
        }

        $paymentUrl = $vnp_Url.'?'.$query;
        if (! empty($vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
            $paymentUrl .= 'vnp_SecureHash='.$vnpSecureHash;
        }

        return redirect($paymentUrl);
    }

    /**
     * Tiếp nhận kết quả thanh toán từ VNPay sau khi khách hàng hoàn tất giao dịch và xác thực OTP.
     */
    public function vnpayReturn(Request $request): View|RedirectResponse
    {
        $vnp_HashSecret = env('VNP_HASH_SECRET');
        $inputData = $request->all();

        $vnp_TxnRef = $request->input('vnp_TxnRef');
        $vnp_ResponseCode = $request->input('vnp_ResponseCode');

        if (! $vnp_TxnRef) {
            return redirect()->route('tours')->with('error', 'Không tìm thấy mã đơn hàng trả về từ VNPay.');
        }

        $booking = DonDatTua::with(['departure.tour'])->find($vnp_TxnRef);

        // Kiểm tra chữ ký bảo mật nếu có secret
        $vnp_SecureHash = $inputData['vnp_SecureHash'] ?? '';
        unset($inputData['vnp_SecureHash'], $inputData['vnp_SecureHashType']);

        ksort($inputData);
        $i = 0;
        $hashData = '';
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData.'&'.urlencode($key).'='.urlencode($value);
            } else {
                $hashData = $hashData.urlencode($key).'='.urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, (string) $vnp_HashSecret);
        $isValidSignature = empty($vnp_HashSecret)
            || $vnp_HashSecret === 'Dien_Chuoi_Bi_Mat_Cua_Ban'
            || ($request->input('vnp_TmnCode') === 'DEMOVNPAY')
            || $secureHash === $vnp_SecureHash;

        if (! $isValidSignature) {
            Log::warning('VNPay signature mismatch for TxnRef #'.$vnp_TxnRef);

            if ($booking) {
                return redirect()->route('checkout', ['tour_id' => $booking->departure->id_tua])
                    ->with('error', 'Chữ ký phản hồi từ VNPay không hợp lệ. Vui lòng liên hệ hỗ trợ viên.');
            }

            return view('payment.index', [
                'status' => 'error',
                'message' => 'Chữ ký bảo mật VNPay không hợp lệ!',
                'amount' => 10000,
                'orderInfo' => 'Thanh toan test',
            ]);
        }

        // ResponseCode '00' là giao dịch thành công (đã xác thực OTP chính xác)
        if ($vnp_ResponseCode === '00') {
            if ($booking) {
                $addon = Cache::pull("booking_addon_{$booking->id}");
                if (is_array($addon)) {
                    DB::transaction(function () use ($booking, $addon): void {
                        $locked = DonDatTua::with('departure')->where('id', $booking->id)->lockForUpdate()->firstOrFail();
                        $locked->applySeatAddition(
                            (int) ($addon['adult_count'] ?? 0),
                            (int) ($addon['child_count'] ?? 0),
                            (int) ($addon['total_amount'] ?? 0),
                            (int) ($addon['pay_now'] ?? 0)
                        );
                    });

                    return redirect()->route('ticket', ['booking_id' => $booking->id])
                        ->with('success', 'Thanh toán đặt cọc bổ sung thành công ('.number_format((int) ($addon['pay_now'] ?? 0)).'đ)! Đã cộng thêm '.(int) ($addon['pax_count'] ?? 0).' vé vào đơn #PASS-'.str_pad((string) $booking->id, 5, '0', STR_PAD_LEFT).'.');
                }

                $isDeposit = $booking->loai_thanh_toan === 'dat_coc_20';
                $booking->trang_thai = $isDeposit ? 'deposited' : 'confirmed';
                $booking->phuong_thuc_thanh_toan = 'vnpay';
                $booking->save();

                $booking->reserveSeatsOnDeparture();

                $successMsg = $isDeposit
                    ? 'Thanh toán đặt cọc 20% thành công qua VNPay ('.number_format($booking->so_tien_coc).'đ). Quý khách thanh toán 80% còn lại khi lên tàu.'
                    : 'Thanh toán 100% trọn gói thành công qua VNPay ('.number_format($booking->tong_tien).'đ)!';

                return redirect()->route('ticket', ['booking_id' => $booking->id])
                    ->with('success', $successMsg);
            }

            // Giao dịch test độc lập theo trang tham khảo
            return view('payment.index', [
                'status' => 'success',
                'message' => 'Giao dịch qua VNPay thành công (Xác thực OTP 123456 hợp lệ)! Mã giao dịch: #'.$vnp_TxnRef,
                'amount' => (int) ($request->input('vnp_Amount', 1000000) / 100),
                'orderInfo' => $request->input('vnp_OrderInfo', 'Thanh toan don hang test'),
            ]);
        }

        // Thất bại hoặc khách bấm hủy giao dịch
        if ($booking) {
            if (Cache::has("booking_addon_{$booking->id}")) {
                Cache::forget("booking_addon_{$booking->id}");

                return redirect()->route('ticket', ['booking_id' => $booking->id])
                    ->with('error', 'Giao dịch thanh toán bổ sung không thành công hoặc đã bị hủy.');
            }

            $booking->trang_thai = 'payment_failed';
            $booking->save();

            return redirect()->route('checkout', ['tour_id' => $booking->departure->id_tua])
                ->with('error', 'Giao dịch thanh toán VNPay không thành công hoặc đã bị hủy (Mã phản hồi: '.$vnp_ResponseCode.'). Vui lòng thử lại.');
        }

        return view('payment.index', [
            'status' => 'error',
            'message' => 'Giao dịch thanh toán không thành công hoặc đã bị hủy (Mã lỗi: '.$vnp_ResponseCode.').',
            'amount' => 10000,
            'orderInfo' => 'Thanh toan don hang test',
        ]);
    }

    /**
     * Xác nhận thanh toán trực tiếp ở chế độ giả lập Sandbox (dành cho môi trường dev).
     */
    public function demoConfirm(Request $request, $booking_id): RedirectResponse
    {
        $booking = DonDatTua::with(['departure.tour'])->findOrFail($booking_id);

        $addon = Cache::pull("booking_addon_{$booking->id}");
        if (is_array($addon)) {
            DB::transaction(function () use ($booking, $addon): void {
                $locked = DonDatTua::with('departure')->where('id', $booking->id)->lockForUpdate()->firstOrFail();
                $locked->applySeatAddition(
                    (int) ($addon['adult_count'] ?? 0),
                    (int) ($addon['child_count'] ?? 0),
                    (int) ($addon['total_amount'] ?? 0),
                    (int) ($addon['pay_now'] ?? 0)
                );
            });

            return redirect()->route('ticket', ['booking_id' => $booking->id])
                ->with('success', 'Đã xác nhận thanh toán đặt cọc bổ sung thành công ('.number_format((int) ($addon['pay_now'] ?? 0)).'đ) và cộng thêm '.(int) ($addon['pax_count'] ?? 0).' vé vào đơn của bạn!');
        }

        $isDeposit = $booking->loai_thanh_toan === 'dat_coc_20';
        $booking->trang_thai = $isDeposit ? 'deposited' : 'confirmed';
        $booking->phuong_thuc_thanh_toan = 'vnpay';
        $booking->save();

        // Trừ chỗ trống hoặc khóa lịch nếu là đơn bao tour
        $booking->reserveSeatsOnDeparture();

        $successMsg = $isDeposit
            ? 'Đã xác nhận thanh toán đặt cọc 20% thành công ('.number_format($booking->so_tien_coc).'đ). 80% còn lại sẽ thu tại bến!'
            : 'Đã xác nhận thanh toán 100% trọn gói qua VNPay thành công!';

        return redirect()->route('ticket', ['booking_id' => $booking->id])
            ->with('success', $successMsg);
    }
}
