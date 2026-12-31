<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cổng Thanh Toán Điện Tử VNPAY | Cổng Thanh Toán Quốc Gia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --vnp-blue: #005baa;
            --vnp-blue-dark: #004488;
            --vnp-red: #ed1c24;
            --vnp-bg: #f4f6fa;
        }
        body {
            background-color: var(--vnp-bg);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #2b2b2b;
        }
        .vnpay-nav {
            background: #ffffff;
            border-bottom: 2px solid #e5e9f2;
            padding: 14px 0;
            box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        }
        .vnpay-brand {
            font-size: 26px;
            font-weight: 900;
            letter-spacing: -0.5px;
            text-decoration: none;
        }
        .vnpay-brand .blue { color: var(--vnp-blue); }
        .vnpay-brand .red { color: var(--vnp-red); }

        .card-main {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0, 91, 170, 0.08);
            background: #fff;
            overflow: hidden;
        }
        .order-summary-strip {
            background: linear-gradient(135deg, #005baa 0%, #003770 100%);
            color: #fff;
            padding: 22px 26px;
        }

        /* Step badges */
        .step-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .step-pill.active {
            background: #e6f0fa;
            color: var(--vnp-blue);
        }
        .step-pill.inactive {
            color: #8c98a4;
        }
        .step-num {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 800;
        }
        .step-pill.active .step-num {
            background: var(--vnp-blue);
            color: #fff;
        }
        .step-pill.inactive .step-num {
            background: #e5e9f2;
            color: #6c757d;
        }

        /* Bank Grid Cards */
        .bank-card {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 14px 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            background: #fff;
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .bank-card:hover {
            border-color: #005baa;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 91, 170, 0.1);
        }
        .bank-card.selected {
            border-color: #005baa;
            background-color: #f0f7ff;
            box-shadow: 0 0 0 3px rgba(0, 91, 170, 0.25);
        }
        .bank-card .bank-icon {
            font-weight: 900;
            font-size: 15px;
            color: #005baa;
            margin-bottom: 4px;
        }
        .bank-card .bank-name {
            font-size: 11px;
            font-weight: 600;
            color: #495057;
            line-height: 1.2;
        }
        .bank-card .check-tag {
            position: absolute;
            top: 4px;
            right: 4px;
            display: none;
            color: #005baa;
            font-size: 14px;
        }
        .bank-card.selected .check-tag {
            display: block;
        }

        /* 6-box OTP digits */
        .otp-box-container {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 20px 0;
        }
        .otp-box {
            width: 52px;
            height: 62px;
            text-align: center;
            font-size: 26px;
            font-weight: 900;
            color: #005baa;
            border: 2px solid #ced4da;
            border-radius: 12px;
            background: #f8fbff;
            transition: all 0.2s;
        }
        .otp-box:focus {
            outline: none;
            border-color: #005baa;
            box-shadow: 0 0 0 4px rgba(0, 91, 170, 0.2);
            background: #fff;
        }
        .otp-box.is-invalid {
            border-color: #dc3545;
            background: #fff5f5;
        }

        .btn-vnp {
            background: linear-gradient(135deg, #005baa 0%, #004488 100%);
            color: #fff;
            font-weight: 700;
            border-radius: 12px;
            padding: 13px 24px;
            border: none;
            transition: all 0.2s;
        }
        .btn-vnp:hover {
            background: #003e7e;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(0, 91, 170, 0.25);
        }

        /* Simulated SMS Box */
        .sms-popup {
            background: #ffffff;
            border: 1px solid #cce5ff;
            border-left: 5px solid #005baa;
            border-radius: 14px;
            padding: 14px 18px;
            box-shadow: 0 8px 24px rgba(0, 91, 170, 0.08);
            margin-bottom: 22px;
        }
    </style>
</head>
<body>
    @include('partials.notification_toast')
    @include('partials.button_loading')

    <!-- Header VNPAY -->
    <header class="vnpay-nav">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" class="vnpay-brand">
                    <span class="blue">VN</span><span class="red">PAY</span>
                    <span class="badge bg-danger ms-1 text-uppercase align-middle" style="font-size: 10px;">Sandbox Gateway</span>
                </a>
                <div class="border-start ps-3 d-none d-md-block text-muted small">
                    Cổng Thanh Toán Điện Tử Đa Ngân Hàng
                </div>
            </div>
            <div class="small text-muted text-end">
                <span>Hỗ trợ kỹ thuật: </span><strong class="text-primary">1900 55 55 77</strong>
            </div>
        </div>
    </header>

    <div class="container py-4 pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">

                <!-- 3-Step Flow Indicators -->
                <div class="d-flex align-items-center justify-content-center gap-2 mb-4 flex-wrap">
                    <div class="step-pill active" id="pill-step-1">
                        <span class="step-num">1</span>
                        <span>Chọn Ngân Hàng</span>
                    </div>
                    <i class="bi bi-chevron-right text-muted small"></i>
                    <div class="step-pill inactive" id="pill-step-2">
                        <span class="step-num">2</span>
                        <span>Nhập Số Thẻ</span>
                    </div>
                    <i class="bi bi-chevron-right text-muted small"></i>
                    <div class="step-pill inactive" id="pill-step-3">
                        <span class="step-num">3</span>
                        <span>Tự Nhập OTP</span>
                    </div>
                </div>

                <div class="card card-main">

                    <!-- Order Summary Strip -->
                    <div class="order-summary-strip d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <span class="badge bg-white text-primary text-uppercase px-2.5 py-1 mb-1 fw-bold" style="font-size: 10px;">
                                Giao Dịch VNPAY
                            </span>
                            <h5 class="mb-0 fw-bold">#PASS-{{ $txnRef }}</h5>
                            <small class="text-white-50">{{ $orderInfo }}</small>
                        </div>
                        <div class="text-md-end">
                            <small class="text-white-50 text-uppercase fw-bold d-block">Số tiền thanh toán</small>
                            <h3 class="mb-0 text-warning fw-black">{{ number_format($amount, 0, ',', '.') }} VND</h3>
                            @if(!empty($isDeposit))
                                <span class="badge bg-warning text-dark mt-1">Đã áp dụng cọc 20% giữ vé</span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5">

                        <!-- ========================================== -->
                        <!-- BƯỚC 1: CHỌN NGÂN HÀNG THANH TOÁN -->
                        <!-- ========================================== -->
                        <div id="step-bank-selection">
                            <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                                <div>
                                    <h5 class="fw-bold mb-1 text-primary">
                                        <i class="bi bi-bank me-1"></i> Chọn Ngân Hàng Thanh Toán
                                    </h5>
                                    <p class="text-muted small mb-0">Vui lòng nhấp chọn ngân hàng bạn muốn thực hiện giao dịch:</p>
                                </div>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 small">
                                    Thẻ ATM / Banking
                                </span>
                            </div>

                            <div class="row row-cols-3 row-cols-md-4 g-2.5 mb-4">
                                <!-- Ngân hàng 1: NCB (Khuyên dùng test sandbox) -->
                                <div class="col">
                                    <div class="bank-card selected" onclick="selectBank('NCB', 'Ngân hàng TMCP Quốc Dân (NCB)', this)">
                                        <i class="bi bi-check-circle-fill check-tag"></i>
                                        <div class="bank-icon text-danger">NCB</div>
                                        <div class="bank-name">Quốc Dân</div>
                                        <span class="badge bg-danger text-white mt-1" style="font-size: 9px;">Test Sandbox</span>
                                    </div>
                                </div>
                                <!-- Ngân hàng 2: Vietcombank -->
                                <div class="col">
                                    <div class="bank-card" onclick="selectBank('VCB', 'Ngân hàng TMCP Ngoại Thương (Vietcombank)', this)">
                                        <i class="bi bi-check-circle-fill check-tag"></i>
                                        <div class="bank-icon text-success">VCB</div>
                                        <div class="bank-name">Vietcombank</div>
                                    </div>
                                </div>
                                <!-- Ngân hàng 3: Techcombank -->
                                <div class="col">
                                    <div class="bank-card" onclick="selectBank('TCB', 'Ngân hàng TMCP Kỹ Thương (Techcombank)', this)">
                                        <i class="bi bi-check-circle-fill check-tag"></i>
                                        <div class="bank-icon text-danger">TCB</div>
                                        <div class="bank-name">Techcombank</div>
                                    </div>
                                </div>
                                <!-- Ngân hàng 4: MBBank -->
                                <div class="col">
                                    <div class="bank-card" onclick="selectBank('MB', 'Ngân hàng TMCP Quân Đội (MBBank)', this)">
                                        <i class="bi bi-check-circle-fill check-tag"></i>
                                        <div class="bank-icon text-primary">MB</div>
                                        <div class="bank-name">MBBank</div>
                                    </div>
                                </div>
                                <!-- Ngân hàng 5: VietinBank -->
                                <div class="col">
                                    <div class="bank-card" onclick="selectBank('CTG', 'Ngân hàng TMCP Công Thương (VietinBank)', this)">
                                        <i class="bi bi-check-circle-fill check-tag"></i>
                                        <div class="bank-icon text-primary">CTG</div>
                                        <div class="bank-name">VietinBank</div>
                                    </div>
                                </div>
                                <!-- Ngân hàng 6: BIDV -->
                                <div class="col">
                                    <div class="bank-card" onclick="selectBank('BIDV', 'Ngân hàng TMCP Đầu Tư & Phát Triển (BIDV)', this)">
                                        <i class="bi bi-check-circle-fill check-tag"></i>
                                        <div class="bank-icon text-success">BIDV</div>
                                        <div class="bank-name">BIDV</div>
                                    </div>
                                </div>
                                <!-- Ngân hàng 7: Agribank -->
                                <div class="col">
                                    <div class="bank-card" onclick="selectBank('VBA', 'Ngân hàng Nông Nghiệp & PTNT (Agribank)', this)">
                                        <i class="bi bi-check-circle-fill check-tag"></i>
                                        <div class="bank-icon text-danger">VBA</div>
                                        <div class="bank-name">Agribank</div>
                                    </div>
                                </div>
                                <!-- Ngân hàng 8: ACB -->
                                <div class="col">
                                    <div class="bank-card" onclick="selectBank('ACB', 'Ngân hàng TMCP Á Châu (ACB)', this)">
                                        <i class="bi bi-check-circle-fill check-tag"></i>
                                        <div class="bank-icon text-primary">ACB</div>
                                        <div class="bank-name">Á Châu</div>
                                    </div>
                                </div>
                                <!-- Ngân hàng 9: TPBank -->
                                <div class="col">
                                    <div class="bank-card" onclick="selectBank('TPB', 'Ngân hàng TMCP Tiên Phong (TPBank)', this)">
                                        <i class="bi bi-check-circle-fill check-tag"></i>
                                        <div class="bank-icon text-warning">TPB</div>
                                        <div class="bank-name">TPBank</div>
                                    </div>
                                </div>
                                <!-- Ngân hàng 10: VPBank -->
                                <div class="col">
                                    <div class="bank-card" onclick="selectBank('VPB', 'Ngân hàng TMCP Việt Nam Thịnh Vượng (VPBank)', this)">
                                        <i class="bi bi-check-circle-fill check-tag"></i>
                                        <div class="bank-icon text-success">VPB</div>
                                        <div class="bank-name">VPBank</div>
                                    </div>
                                </div>
                                <!-- Ngân hàng 11: Sacombank -->
                                <div class="col">
                                    <div class="bank-card" onclick="selectBank('STB', 'Ngân hàng TMCP Sài Gòn Thương Tín (Sacombank)', this)">
                                        <i class="bi bi-check-circle-fill check-tag"></i>
                                        <div class="bank-icon text-primary">STB</div>
                                        <div class="bank-name">Sacombank</div>
                                    </div>
                                </div>
                                <!-- Ngân hàng 12: HDBank -->
                                <div class="col">
                                    <div class="bank-card" onclick="selectBank('HDB', 'Ngân hàng TMCP Phát Triển TP.HCM (HDBank)', this)">
                                        <i class="bi bi-check-circle-fill check-tag"></i>
                                        <div class="bank-icon text-danger">HDB</div>
                                        <div class="bank-name">HDBank</div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light border mb-4">
                                <div>
                                    <small class="text-muted d-block">Ngân hàng đã chọn:</small>
                                    <strong class="text-primary fs-6" id="label-selected-bank">Ngân hàng TMCP Quốc Dân (NCB)</strong>
                                </div>
                                <button type="button" class="btn btn-vnp px-4" onclick="proceedToCardInput()">
                                    <span>Tiếp tục</span>
                                    <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>


                        <!-- ========================================== -->
                        <!-- BƯỚC 2: NHẬP THÔNG TIN THẺ CỦA NGÂN HÀNG -->
                        <!-- ========================================== -->
                        <div id="step-card-input" style="display: none;">
                            <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="badge bg-primary fs-6 px-2.5 py-1.5" id="card-step-bank-badge">NCB</div>
                                    <div>
                                        <h6 class="mb-0 fw-bold" id="card-step-bank-name">Ngân hàng TMCP Quốc Dân (NCB)</h6>
                                        <small class="text-muted">Nhập thông tin thẻ ATM để xác thực</small>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="backToBankSelect()">
                                    <i class="bi bi-arrow-left"></i> Đổi ngân hàng
                                </button>
                            </div>

                            <!-- Alert Hướng Dẫn Thẻ Test Sandbox -->
                            <div class="alert alert-primary py-2.5 px-3 small mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <i class="bi bi-info-circle-fill me-1"></i>
                                    Thẻ Sandbox VNPAY: <strong>9704198526191432198</strong> • <strong>NGUYEN VAN A</strong> • <strong>07/15</strong>
                                </div>
                                <button type="button" class="btn btn-sm btn-primary py-1 px-2.5 fw-bold" onclick="pasteTestCard()">
                                    <i class="bi bi-clipboard me-1"></i> Điền nhanh thẻ test
                                </button>
                            </div>

                            <form id="card-form" onsubmit="event.preventDefault(); proceedToOtp();">
                                <!-- Ô Nhập Số Thẻ (Để trống để người dùng tự gõ) -->
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted">Số thẻ ATM <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-credit-card-2-front"></i></span>
                                        <input type="text" id="card-number" class="form-control fw-bold" required
                                            placeholder="Nhập 16 hoặc 19 số in trên thẻ (VD: 9704 1985 2619 1432 198)"
                                            autocomplete="off">
                                    </div>
                                    <small class="text-muted">Thẻ test sandbox chuẩn VNPAY: 9704198526191432198</small>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-sm-7">
                                        <label class="form-label small fw-bold text-muted">Tên chủ thẻ (In không dấu) <span class="text-danger">*</span></label>
                                        <input type="text" id="card-holder" class="form-control text-uppercase fw-bold" required
                                            placeholder="VD: NGUYEN VAN A" autocomplete="off">
                                    </div>
                                    <div class="col-sm-5">
                                        <label class="form-label small fw-bold text-muted">Ngày phát hành <span class="text-danger">*</span></label>
                                        <input type="text" id="card-date" class="form-control fw-bold" required
                                            placeholder="MM/YY (VD: 07/15)" maxlength="5" autocomplete="off">
                                    </div>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-vnp btn-lg">
                                        <span>Gửi Mã Xác Thực OTP Đến Điện Thoại</span>
                                        <i class="bi bi-shield-check ms-1"></i>
                                    </button>
                                    <a href="{{ $cancelUrl }}" class="btn btn-link text-muted text-decoration-none small">
                                        Hủy giao dịch & quay về trang trước
                                    </a>
                                </div>
                            </form>
                        </div>


                        <!-- ========================================== -->
                        <!-- BƯỚC 3: NGƯỜI DÙNG TỰ TAY NHẬP MÃ OTP -->
                        <!-- ========================================== -->
                        <div id="step-otp-verification" style="display: none;">
                            <div class="text-center">

                                <div class="d-inline-flex p-3 rounded-circle bg-primary bg-opacity-10 text-primary mb-2">
                                    <i class="bi bi-shield-lock-fill" style="font-size: 38px;"></i>
                                </div>
                                <h4 class="fw-bold mb-1" id="otp-bank-heading">Xác Thực Mã OTP Ngân Hàng</h4>
                                <p class="text-muted small mb-3">
                                    Dịch vụ bảo mật thanh toán trực tuyến 3D-Secure VNPAY
                                </p>

                                <!-- Mô phỏng thông báo SMS gửi về điện thoại của người dùng -->
                                <div class="sms-popup text-start mx-auto" style="max-width: 480px;">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <strong class="text-primary small" id="sms-sender-name">
                                            <i class="bi bi-chat-dots-fill me-1"></i> Tin nhắn SMS từ NCB-Bank:
                                        </strong>
                                        <span class="badge bg-secondary-subtle text-secondary" style="font-size: 10px;">Vừa xong</span>
                                    </div>
                                    <p class="small mb-1 text-dark">
                                        Ma xac thuc OTP cua Quy khach cho giao dich thanh toan VNPAY so tien <strong>{{ number_format($amount, 0, ',', '.') }} VND</strong> la: <span class="badge bg-danger fs-6 fw-black">123456</span>.
                                    </p>
                                    <small class="text-muted">Hieu luc trong 2 phut. Khong chia se ma nay cho bat ky ai.</small>
                                </div>

                                <div class="my-4">
                                    <label class="form-label fw-bold text-dark mb-1">
                                        Vui lòng tự nhập mã OTP (6 số) vào các ô bên dưới:
                                    </label>
                                    <p class="text-muted small mb-3">Nhập mã <strong>123456</strong> từ tin nhắn SMS ở trên</p>

                                    <!-- 6 Ô NHẬP OTP ĐỘC LẬP (NGƯỜI DÙNG TỰ GÕ BẰNG TAY) -->
                                    <div class="otp-box-container">
                                        <input type="text" class="otp-box" maxlength="1" id="otp-1" inputmode="numeric" autofocus autocomplete="off">
                                        <input type="text" class="otp-box" maxlength="1" id="otp-2" inputmode="numeric" autocomplete="off">
                                        <input type="text" class="otp-box" maxlength="1" id="otp-3" inputmode="numeric" autocomplete="off">
                                        <input type="text" class="otp-box" maxlength="1" id="otp-4" inputmode="numeric" autocomplete="off">
                                        <input type="text" class="otp-box" maxlength="1" id="otp-5" inputmode="numeric" autocomplete="off">
                                        <input type="text" class="otp-box" maxlength="1" id="otp-6" inputmode="numeric" autocomplete="off">
                                    </div>

                                    <!-- Thông báo lỗi khi người dùng gõ sai OTP -->
                                    <div id="otp-error-alert" class="alert alert-danger py-2 px-3 small mx-auto fw-bold" style="max-width: 380px; display: none;">
                                        <i class="bi bi-x-circle-fill me-1"></i> Mã OTP không chính xác. Mã hợp lệ trong SMS là: 123456
                                    </div>

                                    <div class="text-muted small">
                                        <i class="bi bi-clock-history"></i> Thời gian còn lại: <strong id="timer-text" class="text-danger fw-bold">120s</strong>
                                        <span class="mx-2">•</span>
                                        <a href="javascript:void(0)" class="text-primary text-decoration-none fw-semibold" onclick="resendOtp()">Gửi lại mã OTP</a>
                                    </div>
                                </div>

                                <div class="mx-auto d-grid gap-2" style="max-width: 360px;">
                                    <button type="button" class="btn btn-vnp btn-lg" id="btn-confirm-otp" onclick="handleOtpSubmit()">
                                        <i class="bi bi-check-circle-fill me-1"></i> Xác Nhận Thanh Toán
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="backToCardStep()">
                                        <i class="bi bi-arrow-left me-1"></i> Sửa lại thông tin thẻ
                                    </button>
                                    <a href="{{ $cancelUrl }}" class="btn btn-link text-danger text-decoration-none small mt-1">
                                        Hủy giao dịch
                                    </a>
                                </div>

                            </div>
                        </div>


                        <!-- ========================================== -->
                        <!-- MÀN HÌNH ĐỐI SOÁT & XỬ LÝ (LOADING) -->
                        <!-- ========================================== -->
                        <div id="step-processing" style="display: none;" class="text-center py-5">
                            <div class="spinner-border text-primary mb-3" style="width: 3.8rem; height: 3.8rem;" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <h4 class="fw-bold text-primary mb-1">VNPAY Đang Xác Thực Giao Dịch...</h4>
                            <p class="text-muted small">Đang đối soát mã OTP với ngân hàng và ký điện tử bảo mật. Vui lòng chờ trong giây lát.</p>
                        </div>

                    </div>

                    <!-- Footer Security Assurance -->
                    <div class="card-footer bg-light py-3 px-4 text-center border-top">
                        <small class="text-muted">
                            <i class="bi bi-shield-lock-fill text-success me-1"></i>
                            Được bảo vệ bởi hệ thống bảo mật thanh toán VNPAY • Tiêu chuẩn quốc tế PCI-DSS & HMAC-SHA512.
                        </small>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Hidden Form submitting to return URL -->
    <form id="vnpay-return-form" action="{{ route('vnpay.return') }}" method="GET" style="display: none;">
        <input type="hidden" name="vnp_Amount" value="{{ $amount * 100 }}">
        <input type="hidden" name="vnp_BankCode" id="form-bank-code" value="NCB">
        <input type="hidden" name="vnp_BankTranNo" value="{{ $bankTranNo ?? ('VNP' . time()) }}">
        <input type="hidden" name="vnp_CardType" value="ATM">
        <input type="hidden" name="vnp_OrderInfo" value="{{ $orderInfo }}">
        <input type="hidden" name="vnp_PayDate" value="{{ $payDate ?? date('YmdHis') }}">
        <input type="hidden" name="vnp_ResponseCode" id="form-response-code" value="00">
        <input type="hidden" name="vnp_TmnCode" value="DEMOVNPAY">
        <input type="hidden" name="vnp_TransactionNo" value="{{ $transactionNo ?? time() }}">
        <input type="hidden" name="vnp_TransactionStatus" value="00">
        <input type="hidden" name="vnp_TxnRef" value="{{ $txnRef }}">
        <input type="hidden" name="vnp_SecureHash" value="{{ $secureHash }}">
    </form>

    <script>
        let selectedBankCode = 'NCB';
        let selectedBankName = 'Ngân hàng TMCP Quốc Dân (NCB)';
        let timer = 120;
        let timerInterval = null;

        // 1. Chọn ngân hàng từ danh sách
        function selectBank(code, name, el) {
            selectedBankCode = code;
            selectedBankName = name;

            document.querySelectorAll('.bank-card').forEach(c => c.classList.remove('selected'));
            el.classList.add('selected');

            document.getElementById('label-selected-bank').innerText = name;
            document.getElementById('form-bank-code').value = code;
        }

        // Chuyển sang Bước 2: Nhập thẻ
        function proceedToCardInput() {
            document.getElementById('step-bank-selection').style.display = 'none';
            document.getElementById('step-card-input').style.display = 'block';

            // Cập nhật indicators
            document.getElementById('pill-step-1').className = 'step-pill inactive';
            document.getElementById('pill-step-2').className = 'step-pill active';

            // Cập nhật tên ngân hàng trên header bước 2
            document.getElementById('card-step-bank-badge').innerText = selectedBankCode;
            document.getElementById('card-step-bank-name').innerText = selectedBankName;

            // Focus vào ô số thẻ (để người dùng tự nhập)
            document.getElementById('card-number').focus();
        }

        // Quay lại Bước 1
        function backToBankSelect() {
            document.getElementById('step-card-input').style.display = 'none';
            document.getElementById('step-bank-selection').style.display = 'block';

            document.getElementById('pill-step-2').className = 'step-pill inactive';
            document.getElementById('pill-step-1').className = 'step-pill active';
        }

        // Tiện ích tự điền thẻ test khi người dùng chủ động bấm nút
        function pasteTestCard() {
            document.getElementById('card-number').value = '9704 1985 2619 1432 198';
            document.getElementById('card-holder').value = 'NGUYEN VAN A';
            document.getElementById('card-date').value = '07/15';
        }

        // Chuyển sang Bước 3: Xác thực OTP
        function proceedToOtp() {
            const cardNum = document.getElementById('card-number').value.trim();
            const holder = document.getElementById('card-holder').value.trim();
            const exp = document.getElementById('card-date').value.trim();

            if (!cardNum || !holder || !exp) {
                showNotification('Vui lòng nhập đầy đủ thông tin thẻ!', 'error');
                return;
            }

            document.getElementById('step-card-input').style.display = 'none';
            document.getElementById('step-otp-verification').style.display = 'block';

            document.getElementById('pill-step-2').className = 'step-pill inactive';
            document.getElementById('pill-step-3').className = 'step-pill active';

            document.getElementById('otp-bank-heading').innerText = 'Xác Thực OTP - ' + selectedBankCode;
            document.getElementById('sms-sender-name').innerHTML = '<i class="bi bi-chat-dots-fill me-1"></i> Tin nhắn SMS từ ' + selectedBankCode + '-Bank:';

            // Reset 6 ô OTP để người dùng tự gõ
            for (let i = 1; i <= 6; i++) {
                const box = document.getElementById('otp-' + i);
                box.value = '';
                box.classList.remove('is-invalid');
            }
            document.getElementById('otp-error-alert').style.display = 'none';

            // Focus ô số 1
            setTimeout(() => document.getElementById('otp-1').focus(), 100);

            // Bắt đầu đếm ngược 120s
            startTimer();
        }

        // Quay lại Bước 2
        function backToCardStep() {
            clearInterval(timerInterval);
            document.getElementById('step-otp-verification').style.display = 'none';
            document.getElementById('step-card-input').style.display = 'block';

            document.getElementById('pill-step-3').className = 'step-pill inactive';
            document.getElementById('pill-step-2').className = 'step-pill active';
        }

        // Đồng hồ đếm ngược
        function startTimer() {
            timer = 120;
            if (timerInterval) clearInterval(timerInterval);
            timerInterval = setInterval(() => {
                timer--;
                document.getElementById('timer-text').innerText = timer + 's';
                if (timer <= 0) {
                    clearInterval(timerInterval);
                    showNotification('Mã OTP đã hết hiệu lực (120s). Vui lòng nhấn "Gửi lại mã OTP" để lấy mã mới.', 'warning');
                }
            }, 1000);
        }

        function resendOtp() {
            startTimer();
            showNotification('Mã xác thực mới đã được gửi lại SMS: 123456', 'success');
            for (let i = 1; i <= 6; i++) {
                document.getElementById('otp-' + i).value = '';
            }
            document.getElementById('otp-1').focus();
        }

        // Xử lý di chuyển tự động giữa 6 ô OTP khi người dùng gõ phím
        const otpBoxes = [
            document.getElementById('otp-1'),
            document.getElementById('otp-2'),
            document.getElementById('otp-3'),
            document.getElementById('otp-4'),
            document.getElementById('otp-5'),
            document.getElementById('otp-6')
        ];

        otpBoxes.forEach((box, index) => {
            box.addEventListener('input', (e) => {
                const val = e.target.value.replace(/[^0-9]/g, '');
                e.target.value = val ? val[0] : '';

                if (val && index < 5) {
                    otpBoxes[index + 1].focus();
                }

                // Nếu đã nhập đủ 6 ô -> kiểm tra nút
                checkOtpComplete();
            });

            box.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !box.value && index > 0) {
                    otpBoxes[index - 1].focus();
                } else if (e.key === 'Enter') {
                    handleOtpSubmit();
                }
            });

            // Hỗ trợ paste chuỗi 6 ký tự
            box.addEventListener('paste', (e) => {
                e.preventDefault();
                const pasteData = (e.clipboardData || window.clipboardData).getData('text').trim().replace(/[^0-9]/g, '');
                if (pasteData) {
                    for (let i = 0; i < 6; i++) {
                        if (pasteData[i]) {
                            otpBoxes[i].value = pasteData[i];
                        }
                    }
                    if (pasteData.length >= 6) {
                        otpBoxes[5].focus();
                    } else {
                        otpBoxes[Math.min(pasteData.length, 5)].focus();
                    }
                }
            });
        });

        function checkOtpComplete() {
            let fullOtp = '';
            otpBoxes.forEach(b => fullOtp += b.value);
            return fullOtp;
        }

        // Xác nhận mã OTP do người dùng tự gõ
        function handleOtpSubmit() {
            const enteredOtp = checkOtpComplete();
            const errAlert = document.getElementById('otp-error-alert');

            if (enteredOtp.length < 6) {
                showNotification('Vui lòng tự nhập đủ 6 chữ số mã OTP (Mã SMS: 123456)!', 'error');
                return;
            }

            // Kiểm tra mã OTP: Phải là 123456
            if (enteredOtp !== '123456') {
                errAlert.style.display = 'block';
                otpBoxes.forEach(b => b.classList.add('is-invalid'));
                otpBoxes[0].focus();
                return;
            }

            // Đúng OTP 123456 -> Khóa nút xác nhận & xử lý thành công
            const otpBtn = document.getElementById('btn-confirm-otp');
            if (otpBtn && otpBtn.dataset.vlLoading === '1') {
                return;
            }
            if (window.setButtonLoading && otpBtn) {
                window.setButtonLoading(otpBtn, true, 'Đang xác thực OTP...');
            }

            errAlert.style.display = 'none';
            otpBoxes.forEach(b => b.classList.remove('is-invalid'));

            clearInterval(timerInterval);

            // Hiển thị màn hình xử lý
            document.getElementById('step-otp-verification').style.display = 'none';
            document.getElementById('step-processing').style.display = 'block';

            setTimeout(() => {
                document.getElementById('form-response-code').value = '00';
                document.getElementById('vnpay-return-form').submit();
            }, 1000);
        }
    </script>
</body>
</html>
