<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tích hợp VNPay vào Laravel | Vĩnh Long Tour</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    @include('partials.notification_toast')
    @include('partials.button_loading')
    @if(isset($status) && isset($message))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (window.showNotification) {
                    window.showNotification({!! json_encode($message, JSON_UNESCAPED_UNICODE) !!}, {{ $status === 'success' ? "'success'" : ($status === 'info' ? "'info'" : "'error'") }});
                }
            });
        </script>
    @endif
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-0 fw-bold">Thanh Toán Đơn Hàng</h4>
                        <small class="text-white-50">Cổng thanh toán điện tử VNPay</small>
                    </div>
                    <div class="card-body p-4 text-center">
                        <h5 class="card-title text-muted mb-1">Tổng tiền thanh toán</h5>
                        <h2 class="text-primary fw-bold my-3">{{ number_format($amount ?? 10000, 0, ',', '.') }} VND</h2>
                        <p class="text-secondary small mb-3">Nội dung: {{ $orderInfo ?? 'Thanh toan don hang test' }}</p>

                        @if(isset($booking))
                            <div class="alert alert-info text-start small mb-3 py-2">
                                <div><strong>Mã đơn tour:</strong> #PASS-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</div>
                                <div><strong>Mức thanh toán:</strong> Đặt cọc 20% giữ chỗ (80% còn lại thanh toán tại bến)</div>
                            </div>
                        @endif

                        <form action="{{ route('vnpay.create') }}" method="POST">
                            @csrf
                            @if(isset($booking))
                                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                            @else
                                <input type="hidden" name="amount" value="{{ $amount ?? 10000 }}">
                                <input type="hidden" name="order_info" value="{{ $orderInfo ?? 'Thanh toan don hang test' }}">
                            @endif
                            <button type="submit" data-loading-text="Đang kết nối VNPay..." class="btn btn-success btn-lg w-100 shadow-sm fw-bold">
                                <i class="bi bi-credit-card me-1"></i> Thanh toán qua VNPay
                            </button>
                        </form>

                        <hr class="my-4">

                        @if(isset($status))
                            @if($status == 'success')
                                <div class="alert alert-success fw-bold text-start mb-0">
                                    <i class="bi bi-check-circle-fill me-1"></i> {{ $message }}
                                </div>
                            @elseif($status == 'info')
                                <div class="alert alert-info text-start mb-0">
                                    <i class="bi bi-info-circle-fill me-1"></i> {{ $message }}
                                </div>
                            @else
                                <div class="alert alert-danger fw-bold text-start mb-0">
                                    <i class="bi bi-x-circle-fill me-1"></i> {{ $message }}
                                </div>
                            @endif
                        @endif

                        <div class="mt-4 pt-2 border-top">
                            <a href="{{ route('home') }}" class="text-decoration-none text-muted small">
                                <i class="bi bi-arrow-left"></i> Quay lại trang chủ Vĩnh Long Tour
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
