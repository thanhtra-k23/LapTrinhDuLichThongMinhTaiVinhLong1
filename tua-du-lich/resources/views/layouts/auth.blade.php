<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Vĩnh Long Tour - Trải nghiệm du lịch thông minh')</title>
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    <!-- Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Font Awesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Login CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}?v={{ time() }}">

    @yield('styles')
    @stack('styles')
</head>

<body>

    <!-- 1. Cinematic Background & Ambient Aurora Mesh -->
    <div class="travel-bg-container">
        <div class="travel-bg-img"></div>
        <div class="travel-overlay"></div>
    </div>

    <!-- Celestial God Rays -->
    <div class="god-rays"></div>

    <!-- Glowing Aurora Orbs -->
    <div class="aurora-container">
        <div class="aurora-orb orb-emerald"></div>
        <div class="aurora-orb orb-amber"></div>
        <div class="aurora-orb orb-cyan"></div>
        <div class="aurora-orb orb-purple"></div>
    </div>

    <!-- Dynamic Interactive Cursor Spotlight Follower -->
    <div class="cursor-spotlight" id="cursorSpotlight"></div>

    <!-- 2. Interactive Canvas: Sao băng, Sóng nước & Đom đóm lân tinh -->
    <canvas id="fireflies-canvas"></canvas>

    <!-- 3. Top Navigation Bar with Branding -->
    <header class="top-navbar">
        <div class="navbar-left">
            <a href="{{ route('home') }}" class="back-home-btn" id="btnBackHome">
                <i class="fas fa-arrow-left"></i>
                <span>Về trang chủ</span>
            </a>
        </div>

        <a href="{{ route('home') }}" class="brand-badge flex-shrink-0 flex items-center gap-2"
            style="text-decoration: none;">
            <i class="fas fa-leaf text-green-600 text-2xl"></i>
            <span class="font-bold text-xl text-gray-900 tracking-tight brand-logo-text">Vĩnh Long<span
                    class="text-green-600">Tour</span></span>
        </a>

        @yield('navbar_extra')
    </header>

    <!-- 4. Left Flank: Di sản & Văn hóa sông nước -->
    <aside class="flank-destinations flank-left">
        <div class="flank-header">
            <i class="fas fa-landmark"></i> Di sản & Văn hóa
        </div>
        <div class="pinned-dest-card" onclick="openDestModal(0)">
            <div class="dest-avatar-wrap avatar-terracotta">
                <i class="fas fa-fire-burner"></i>
            </div>
            <div class="dest-info">
                <div class="dest-tag-row">
                    <span class="live-pulse-dot"></span>
                    <span class="dest-tag">Di sản trăm năm</span>
                </div>
                <span class="dest-name">Lò gạch Mang Thít</span>
            </div>
            <i class="fas fa-chevron-right dest-arrow-icon"></i>
        </div>
        <div class="pinned-dest-card" onclick="openDestModal(1)">
            <div class="dest-avatar-wrap avatar-cyan">
                <i class="fas fa-ship"></i>
            </div>
            <div class="dest-info">
                <div class="dest-tag-row">
                    <span class="live-pulse-dot"></span>
                    <span class="dest-tag">Văn hóa sông nước</span>
                </div>
                <span class="dest-name">Chợ nổi Trà Ôn</span>
            </div>
            <i class="fas fa-chevron-right dest-arrow-icon"></i>
        </div>
        <div class="pinned-dest-card" onclick="openDestModal(2)">
            <div class="dest-avatar-wrap avatar-emerald">
                <i class="fas fa-tree"></i>
            </div>
            <div class="dest-info">
                <div class="dest-tag-row">
                    <span class="live-pulse-dot"></span>
                    <span class="dest-tag">Sinh thái miệt vườn</span>
                </div>
                <span class="dest-name">Cù lao An Bình</span>
            </div>
            <i class="fas fa-chevron-right dest-arrow-icon"></i>
        </div>
    </aside>

    <!-- 5. Right Flank: Biểu tượng & Trải nghiệm độc bản -->
    <aside class="flank-destinations flank-right">
        <div class="flank-header">
            <i class="fas fa-sparkles"></i> Trải nghiệm nổi bật
        </div>
        <div class="pinned-dest-card" onclick="openDestModal(3)">
            <div class="dest-avatar-wrap avatar-amber">
                <i class="fas fa-archway"></i>
            </div>
            <div class="dest-info">
                <div class="dest-tag-row">
                    <span class="live-pulse-dot"></span>
                    <span class="dest-tag">Biểu tượng tự hào</span>
                </div>
                <span class="dest-name">Cầu Mỹ Thuận</span>
            </div>
            <i class="fas fa-chevron-right dest-arrow-icon"></i>
        </div>
        <div class="pinned-dest-card" onclick="openDestModal(4)">
            <div class="dest-avatar-wrap avatar-gold">
                <i class="fas fa-place-of-worship"></i>
            </div>
            <div class="dest-info">
                <div class="dest-tag-row">
                    <span class="live-pulse-dot"></span>
                    <span class="dest-tag">Cổ tự linh thiêng</span>
                </div>
                <span class="dest-name">Chùa Tiên Châu</span>
            </div>
            <i class="fas fa-chevron-right dest-arrow-icon"></i>
        </div>
        <div class="pinned-dest-card" onclick="openDestModal(5)">
            <div class="dest-avatar-wrap avatar-purple">
                <i class="fas fa-landmark"></i>
            </div>
            <div class="dest-info">
                <div class="dest-tag-row">
                    <span class="live-pulse-dot"></span>
                    <span class="dest-tag">Kiến trúc Pháp - Việt</span>
                </div>
                <span class="dest-name">Nhà cổ Cai Cường</span>
            </div>
            <i class="fas fa-chevron-right dest-arrow-icon"></i>
        </div>
    </aside>

    <!-- 6. Main Authentication Card Area -->
    <main class="login-wrapper @yield('wrapper_class')" id="loginWrapper">
        @include('partials.notification_toast')
        @include('partials.button_loading')
        @yield('content')
    </main>

    <!-- 7. Destination Spotlight Modal -->
    <div class="dest-modal-backdrop" id="destModal">
        <div class="dest-modal-card">
            <div class="dest-modal-header">
                <span class="dest-modal-tag" id="modalDestTag">
                    <i class="fas fa-sparkles"></i> Di sản trăm năm
                </span>
                <button type="button" class="dest-modal-close" onclick="closeDestModal()" title="Đóng">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <h3 class="dest-modal-title" id="modalDestTitle">Lò gạch Mang Thít</h3>
            <p class="dest-modal-desc" id="modalDestDesc">
                Vương quốc gạch gốm đỏ rực rỡ bên dòng kênh Thầy Cai, nét chấm phá kiến trúc độc nhất vô nhị vùng đồng
                bằng Mekong.
            </p>
            <div class="dest-modal-actions">
                <button type="button" class="sso-btn sso-btn-google" style="flex: 1;" onclick="closeDestModal()">
                    Đóng
                </button>
                <a href="{{ route('destinations') }}" class="btn-submit"
                    style="flex: 2; padding: 12px 18px; text-decoration: none;">
                    <span>Khám phá điểm đến</span>
                    <i class="fas fa-arrow-right" style="font-size: 13px;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- 8. Forgot Password Glass Modal Dialog -->
    <div class="modal-backdrop" id="forgotModal">
        <div class="modal-card" style="max-width: 480px;">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-key"></i> Khôi phục mật khẩu
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeForgotPasswordModal()" title="Đóng">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <p class="modal-desc">
                Nhập địa chỉ Email tài khoản của bạn. Hệ thống sẽ tạo một mật khẩu mới tạm thời và gửi liên kết đổi mật
                khẩu an toàn đến hộp thư của bạn.
            </p>
            <form method="POST" action="{{ route('password.email') }}" id="formResetPassword">
                @csrf
                <div class="form-group">
                    <label for="forgotEmail" class="form-label">
                        <i class="far fa-envelope"></i> Địa chỉ Email tài khoản
                    </label>
                    <div class="input-box">
                        <i class="fas fa-at input-icon-lead"></i>
                        <input type="email" name="email" id="forgotEmail" required
                            placeholder="nhapemail@example.com" class="form-input" value="{{ old('email') }}">
                    </div>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 22px;">
                    <button type="button" class="sso-btn sso-btn-google" style="flex: 1;"
                        onclick="closeForgotPasswordModal()">
                        Hủy bỏ
                    </button>
                    <button type="submit" class="btn-submit" style="flex: 2; padding: 12px 18px;" data-loading-text="Đang gửi yêu cầu...">
                        <span>Gửi mật khẩu & Link</span>
                        <i class="fas fa-paper-plane" style="font-size: 13px;"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 8.1. Terms of Service Glass Modal Dialog -->
    <div class="modal-backdrop" id="termsModal">
        <div class="modal-card" style="max-width: 520px; max-height: 85vh; overflow-y: auto;">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-file-contract"></i> Điều khoản dịch vụ
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeTermsModal()" title="Đóng">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-desc" style="text-align: left; line-height: 1.6; font-size: 13.5px; color: #cbd5e1;">
                <p style="margin-bottom: 12px;"><strong style="color: #4efbc0;">1. Tài khoản thành viên:</strong> Bạn
                    cam kết cung cấp thông tin chính xác về họ tên, email và số điện thoại khi đăng ký tài khoản tại
                    Vĩnh Long Tour.</p>
                <p style="margin-bottom: 12px;"><strong style="color: #4efbc0;">2. Bảo mật mật khẩu:</strong> Bạn có
                    trách nhiệm bảo vệ mật khẩu của mình và không chia sẻ cho bên thứ ba.</p>
                <p style="margin-bottom: 12px;"><strong style="color: #4efbc0;">3. Quyền lợi thành viên:</strong> Được
                    lưu trữ lịch trình du lịch thông minh tối ưu theo khoảng cách thực tế, nhận thông báo các ưu đãi và
                    vé tour độc quyền.</p>
                <p style="margin-bottom: 12px;"><strong style="color: #4efbc0;">4. Hỗ trợ khách hàng:</strong> Đội ngũ
                    Vĩnh Long Tour sẵn sàng hỗ trợ bạn 24/7 trong suốt chuyến hành trình khám phá miền Tây.</p>
            </div>
            <div style="margin-top: 20px;">
                <button type="button" class="btn-submit" onclick="closeTermsModal()" style="padding: 11px 20px;">
                    <span>Tôi đã hiểu & Đồng ý</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 8.2. Privacy Policy Glass Modal Dialog -->
    <div class="modal-backdrop" id="privacyModal">
        <div class="modal-card" style="max-width: 520px; max-height: 85vh; overflow-y: auto;">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fas fa-user-shield"></i> Chính sách bảo mật
                </h3>
                <button type="button" class="modal-close-btn" onclick="closePrivacyModal()" title="Đóng">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-desc" style="text-align: left; line-height: 1.6; font-size: 13.5px; color: #cbd5e1;">
                <p style="margin-bottom: 12px;"><strong style="color: #4efbc0;">1. Thu thập dữ liệu:</strong> Chúng
                    tôi chỉ thu thập email, số điện thoại và tên hiển thị nhằm mục đích xác thực tài khoản và liên hệ
                    khi bạn đặt tour.</p>
                <p style="margin-bottom: 12px;"><strong style="color: #4efbc0;">2. Mã hóa an toàn:</strong> Mật khẩu
                    của bạn được mã hóa một chiều bằng thuật toán Bcrypt an toàn trước khi lưu trữ.</p>
                <p style="margin-bottom: 12px;"><strong style="color: #4efbc0;">3. Không tiết lộ cho bên thứ
                        ba:</strong> Dữ liệu người dùng được bảo vệ tuyệt đối, cam kết không bán hoặc chia sẻ cho bất kỳ
                    bên quảng cáo nào.</p>
            </div>
            <div style="margin-top: 20px;">
                <button type="button" class="btn-submit" onclick="closePrivacyModal()" style="padding: 11px 20px;">
                    <span>Đóng chính sách</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 9. Interactive Feedback Toast -->
    <div class="toast-msg" id="toastMsg">
        <i class="fas fa-circle-check"></i>
        <span id="toastText">Đang xử lý thông tin...</span>
    </div>

    <!-- 10. SCRIPTS: CURSOR SPOTLIGHT, PARTICLES, METEORS & MODAL CONTROLS -->
    <script>
        // --- 1. Dynamic Cursor Spotlight Follower (Hardware Accelerated) ---
        const cursorSpotlight = document.getElementById('cursorSpotlight');
        if (cursorSpotlight) {
            let spotlightScheduled = false;
            window.addEventListener('mousemove', (e) => {
                if (cursorSpotlight.style.opacity !== '1') {
                    cursorSpotlight.style.opacity = '1';
                }
                if (!spotlightScheduled) {
                    spotlightScheduled = true;
                    requestAnimationFrame(() => {
                        cursorSpotlight.style.transform =
                            `translate3d(${e.clientX - 200}px, ${e.clientY - 200}px, 0)`;
                        spotlightScheduled = false;
                    });
                }
            }, {
                passive: true
            });
        }

        // --- 3. Password Visibility Toggle (Universal for all password fields) ---
        function initPasswordToggles() {
            document.querySelectorAll('.toggle-password-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const passwordInput = document.getElementById(targetId);
                    const toggleIcon = this.querySelector('i');
                    if (passwordInput && toggleIcon) {
                        const isPassword = passwordInput.getAttribute('type') === 'password';
                        passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                        toggleIcon.classList.toggle('fa-eye', !isPassword);
                        toggleIcon.classList.toggle('fa-eye-slash', isPassword);
                    }
                });
            });
        }
        initPasswordToggles();

        // --- 4. Password Strength Meter Helper ---
        function checkPasswordStrength(val) {
            const fill = document.getElementById('regStrengthFill');
            const text = document.getElementById('regStrengthText');
            if (!fill || !text) return;

            if (!val || val.length === 0) {
                fill.style.width = '0%';
                fill.style.background = 'transparent';
                text.textContent = 'Độ mạnh mật khẩu: Chưa nhập';
                text.style.color = '#94a3b8';
                return;
            }

            let score = 0;
            if (val.length >= 6) score++;
            if (val.length >= 8) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            if (score <= 1) {
                fill.style.width = '25%';
                fill.style.background = '#ff5b79';
                text.textContent = 'Độ mạnh: Yếu (tối thiểu 6 ký tự, nên thêm số & ký tự)';
                text.style.color = '#ff5b79';
            } else if (score === 2) {
                fill.style.width = '55%';
                fill.style.background = '#ffaa17';
                text.textContent = 'Độ mạnh: Khá tốt (thêm ký tự đặc biệt)';
                text.style.color = '#ffaa17';
            } else if (score === 3) {
                fill.style.width = '80%';
                fill.style.background = '#05df90';
                text.textContent = 'Độ mạnh: Rất tốt';
                text.style.color = '#05df90';
            } else {
                fill.style.width = '100%';
                fill.style.background = '#00d4ff';
                text.textContent = 'Độ mạnh: Xuất sắc & Bảo mật cao';
                text.style.color = '#4efbc0';
            }
        }

        // --- 5. Button Ripple Effect Helper ---
        function attachRipple(btn) {
            if (!btn) return;
            btn.addEventListener('click', function(e) {
                const rect = this.getBoundingClientRect();
                const ripple = document.createElement('span');
                ripple.className = 'btn-ripple';
                const size = Math.max(rect.width, rect.height);
                ripple.style.width = ripple.style.height = `${size}px`;
                ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
                ripple.style.top = `${e.clientY - rect.top - size / 2}px`;
                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        }
        document.querySelectorAll('.btn-submit').forEach(btn => attachRipple(btn));

        // --- 6. Form Submission Handlers ---
        function handleLoginSubmit(e) {
            const username = document.getElementById('login_username')?.value.trim();
            const password = document.getElementById('login_password')?.value;
            if (!username || !password) {
                e.preventDefault();
                showToast('Vui lòng điền đầy đủ tài khoản và mật khẩu');
                return;
            }
            showToast('Đang xác thực thông tin đăng nhập...');
        }

        function handleRegisterSubmit(e) {
            const ten = document.getElementById('reg_ten')?.value.trim();
            const email = document.getElementById('reg_email')?.value.trim();
            const password = document.getElementById('reg_password')?.value;
            const confirmPass = document.getElementById('reg_password_confirmation')?.value;
            const terms = document.getElementById('reg_terms');

            if (!ten || !email || !password || !confirmPass) {
                e.preventDefault();
                showToast('Vui lòng điền đầy đủ các thông tin bắt buộc (*)');
                return;
            }
            if (password !== confirmPass) {
                e.preventDefault();
                showToast('Mật khẩu xác nhận không trùng khớp!');
                return;
            }
            if (password.length < 6) {
                e.preventDefault();
                showToast('Mật khẩu cần tối thiểu 6 ký tự!');
                return;
            }
            if (terms && !terms.checked) {
                e.preventDefault();
                showToast('Vui lòng đồng ý với Điều khoản dịch vụ và Chính sách bảo mật');
                return;
            }
            showToast('Đang xử lý đăng ký tài khoản mới...');
        }

        // --- 7. Destination Spotlight Data & Modal ---
        const destinationsData = [{
                tag: 'Di sản trăm năm',
                name: 'Lò gạch Mang Thít',
                desc: 'Vương quốc gạch gốm đỏ rực rỡ bên dòng kênh Thầy Cai, di sản kiến trúc lò nung thủ công độc nhất vô nhị vùng đồng bằng Mekong.'
            },
            {
                tag: 'Văn hóa sông nước',
                name: 'Chợ nổi Trà Ôn',
                desc: 'Bức tranh sinh hoạt giao thương nổi đặc sắc trên sông Tiền, rực rỡ sắc màu ghe thuyền, cây bẹo và hương vị ẩm thực sông quê.'
            },
            {
                tag: 'Sinh thái miệt vườn',
                name: 'Cù lao An Bình',
                desc: 'Ốc đảo xanh trù phú cây trái ngọt lành bốn mùa, trải nghiệm đạp xe qua hàng dừa nước rợp bóng và chèo xuồng ba lá thanh bình.'
            },
            {
                tag: 'Biểu tượng tự hào',
                name: 'Cầu Mỹ Thuận',
                desc: 'Cây cầu dây văng lịch sử kết nối nhịp sống đôi bờ sông Tiền, biểu tượng kiêu hãnh rực sáng lung linh khi màn đêm buông xuống.'
            },
            {
                tag: 'Cổ tự linh thiêng',
                name: 'Chùa Tiên Châu',
                desc: 'Ngôi chùa cổ kính hơn 250 năm tuổi tọa lạc bên tả ngạn sông Tiền, lưu giữ không gian tâm linh thanh tịnh và nghệ thuật tạc tượng độc đáo.'
            },
            {
                tag: 'Kiến trúc Pháp - Việt',
                name: 'Nhà cổ Cai Cường',
                desc: 'Sự giao thoa hoàn mỹ giữa nét hoa lệ Tây phương và nghệ thuật chạm khắc gỗ cổ truyền phương Nam thời kỳ đầu thế kỷ 20.'
            }
        ];

        const destModal = document.getElementById('destModal');
        const modalDestTag = document.getElementById('modalDestTag');
        const modalDestTitle = document.getElementById('modalDestTitle');
        const modalDestDesc = document.getElementById('modalDestDesc');

        function openDestModal(index) {
            const data = destinationsData[index];
            if (!data) return;
            if (modalDestTag) modalDestTag.innerHTML = `<i class="fas fa-sparkles"></i> ${data.tag}`;
            if (modalDestTitle) modalDestTitle.textContent = data.name;
            if (modalDestDesc) modalDestDesc.textContent = data.desc;
            if (destModal) destModal.classList.add('open');
        }

        function closeDestModal() {
            if (destModal) destModal.classList.remove('open');
        }

        // --- 8. Modals Dialog Handlers ---
        const forgotModal = document.getElementById('forgotModal');
        const termsModal = document.getElementById('termsModal');
        const privacyModal = document.getElementById('privacyModal');

        function openForgotPasswordModal() {
            if (forgotModal) forgotModal.classList.add('open');
        }

        function closeForgotPasswordModal() {
            if (forgotModal) forgotModal.classList.remove('open');
        }

        function openTermsModal() {
            if (termsModal) termsModal.classList.add('open');
        }

        function closeTermsModal() {
            if (termsModal) termsModal.classList.remove('open');
        }

        function openPrivacyModal() {
            if (privacyModal) privacyModal.classList.add('open');
        }

        function closePrivacyModal() {
            if (privacyModal) privacyModal.classList.remove('open');
        }

        function toggleForgotPass(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) icon.className = 'far fa-eye-slash';
            } else {
                input.type = 'password';
                if (icon) icon.className = 'far fa-eye';
            }
        }

        document.addEventListener('click', (e) => {
            if (e.target === destModal) closeDestModal();
            if (e.target === forgotModal) closeForgotPasswordModal();
            if (e.target === termsModal) closeTermsModal();
            if (e.target === privacyModal) closePrivacyModal();
        });

        // --- 9. Interactive Toast Notification (đồng bộ chuẩn showNotification) ---
        function handleSSO(provider) {
            if (window.showNotification) {
                window.showNotification(`Đang chuyển hướng sang ${provider} để xác thực...`, 'info');
            }
        }

        // --- 10. LIGHTWEIGHT HIGH-PERFORMANCE CANVAS: SHOOTING STARS & MEKONG FIREFLIES ---
        const canvas = document.getElementById('fireflies-canvas');
        if (canvas) {
            const ctx = canvas.getContext('2d', {
                alpha: true
            });
            let width = canvas.width = window.innerWidth;
            let height = canvas.height = window.innerHeight;

            let resizeTimeout;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(() => {
                    width = canvas.width = window.innerWidth;
                    height = canvas.height = window.innerHeight;
                    initParticles();
                }, 200);
            }, {
                passive: true
            });

            // Shooting stars (Sao băng lướt qua bầu trời miền Tây)
            let meteors = [];

            function createMeteor() {
                const startX = Math.random() * (width * 0.7) + (width * 0.15);
                const startY = Math.random() * (height * 0.25);
                const length = Math.random() * 90 + 70;
                const angle = Math.PI / 4 + (Math.random() - 0.5) * 0.15;
                const speed = Math.random() * 8 + 8;
                meteors.push({
                    x: startX,
                    y: startY,
                    vx: Math.cos(angle) * speed,
                    vy: Math.sin(angle) * speed,
                    length: length,
                    alpha: 1,
                    decay: 0.02
                });
            }

            setInterval(() => {
                if (!document.hidden && Math.random() > 0.35 && meteors.length < 2) {
                    createMeteor();
                }
            }, 3500);

            // Gentle Mekong Fireflies (Đom đóm sông Tiền bay êm đềm)
            class Firefly {
                constructor() {
                    this.reset(true);
                }

                reset(initial = false) {
                    this.x = Math.random() * width;
                    this.y = initial ? Math.random() * height : height + 15;
                    this.size = Math.random() * 1.8 + 1.2;
                    this.speedY = Math.random() * 0.35 + 0.18;
                    this.speedX = (Math.random() - 0.5) * 0.3;
                    this.sineFreq = Math.random() * 0.015 + 0.008;
                    this.sineAngle = Math.random() * Math.PI * 2;

                    const colors = [
                        '255, 208, 67', // Vàng ánh hoàng hôn
                        '78, 251, 192', // Xanh ngọc phát quang
                        '255, 170, 23', // Hổ phách
                        '112, 230, 255' // Xanh mây
                    ];
                    this.color = colors[Math.floor(Math.random() * colors.length)];
                    this.alpha = Math.random() * 0.5 + 0.3;
                    this.alphaSpeed = Math.random() * 0.008 + 0.004;
                    this.alphaDirection = Math.random() > 0.5 ? 1 : -1;
                }

                update() {
                    this.sineAngle += this.sineFreq;
                    this.x += Math.sin(this.sineAngle) * 0.35 + this.speedX;
                    this.y -= this.speedY;

                    this.alpha += this.alphaSpeed * this.alphaDirection;
                    if (this.alpha >= 0.85) {
                        this.alpha = 0.85;
                        this.alphaDirection = -1;
                    } else if (this.alpha <= 0.15) {
                        this.alpha = 0.15;
                        this.alphaDirection = 1;
                    }

                    if (this.y < -15 || this.x < -15 || this.x > width + 15) {
                        this.reset(false);
                    }
                }

                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(${this.color}, ${this.alpha})`;
                    ctx.fill();
                }
            }

            let particles = [];
            const PARTICLE_COUNT = 14;

            function initParticles() {
                particles = [];
                for (let i = 0; i < PARTICLE_COUNT; i++) {
                    particles.push(new Firefly());
                }
            }

            let isTabActive = !document.hidden;
            document.addEventListener('visibilitychange', () => {
                isTabActive = !document.hidden;
                if (isTabActive) {
                    requestAnimationFrame(renderLoop);
                }
            });

            function renderLoop() {
                if (!isTabActive) return;

                ctx.clearRect(0, 0, width, height);

                // 1. Meteors (Sao băng)
                for (let i = meteors.length - 1; i >= 0; i--) {
                    const m = meteors[i];
                    m.x += m.vx;
                    m.y += m.vy;
                    m.alpha -= m.decay;

                    if (m.alpha <= 0 || m.x > width + 80 || m.y > height + 80) {
                        meteors.splice(i, 1);
                        continue;
                    }

                    const tailX = m.x - (m.vx / 10) * m.length * 0.1;
                    const tailY = m.y - (m.vy / 10) * m.length * 0.1;

                    ctx.beginPath();
                    ctx.moveTo(tailX, tailY);
                    ctx.lineTo(m.x, m.y);
                    ctx.strokeStyle = `rgba(255, 255, 255, ${m.alpha * 0.85})`;
                    ctx.lineWidth = 1.6;
                    ctx.lineCap = 'round';
                    ctx.stroke();

                    ctx.beginPath();
                    ctx.arc(m.x, m.y, 2, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(78, 251, 192, ${m.alpha})`;
                    ctx.fill();
                }

                // 2. Fireflies (Đom đóm sông Tiền)
                for (let i = 0; i < particles.length; i++) {
                    particles[i].update();
                    particles[i].draw();
                }

                requestAnimationFrame(renderLoop);
            }

            initParticles();
            requestAnimationFrame(renderLoop);
        }
    </script>

    @yield('scripts')
    @stack('scripts')
</body>

</html>
