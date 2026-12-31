@once
    <style>
        #vl-toast-container {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
            pointer-events: none;
            max-width: min(420px, calc(100vw - 32px));
        }

        .vl-toast {
            pointer-events: auto;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background: #0f172a;
            color: #ffffff;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.25), 0 8px 10px -6px rgba(15, 23, 42, 0.2);
            font-size: 12.5px;
            font-weight: 700;
            line-height: 1.45;
            letter-spacing: 0.01em;
            max-width: 100%;
            word-break: break-word;
            animation: vlToastBounceIn 0.42s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .vl-toast.vl-toast-leaving {
            opacity: 0;
            transform: translateY(-8px) scale(0.96);
        }

        .vl-toast-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .vl-toast--success .vl-toast-icon,
        .vl-toast--info .vl-toast-icon {
            color: #34d399;
        }

        .vl-toast--error .vl-toast-icon {
            color: #f87171;
        }

        .vl-toast--warning .vl-toast-icon {
            color: #fbbf24;
        }

        .vl-toast-msg {
            flex: 1 1 auto;
        }

        .vl-toast-close {
            background: transparent;
            border: 0;
            color: rgba(255, 255, 255, 0.55);
            cursor: pointer;
            padding: 2px;
            margin-left: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            transition: color 0.15s ease, background-color 0.15s ease;
            flex-shrink: 0;
        }

        .vl-toast-close:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
        }

        @keyframes vlToastBounceIn {
            0% {
                opacity: 0;
                transform: translateY(-18px) scale(0.92);
            }
            60% {
                opacity: 1;
                transform: translateY(4px) scale(1.02);
            }
            82% {
                transform: translateY(-2px) scale(0.995);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (max-width: 640px) {
            #vl-toast-container {
                top: 16px;
                right: 16px;
                left: 16px;
                align-items: stretch;
                max-width: none;
            }
        }
    </style>

    <div id="vl-toast-container" aria-live="polite" aria-atomic="true"></div>

    <script>
        (function() {
            const VALID_TYPES = ['success', 'error', 'warning', 'info'];

            function getToastIconSvg(type) {
                if (type === 'success') {
                    return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>';
                }
                if (type === 'error') {
                    return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';
                }
                if (type === 'warning') {
                    return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';
                }
                return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>';
            }

            window.showNotification = function(msg, type = 'info', duration = null) {
                if (!msg) return;
                const safeType = VALID_TYPES.includes(type) ? type : 'info';
                let container = document.getElementById('vl-toast-container');
                if (!container && document.body) {
                    container = document.createElement('div');
                    container.id = 'vl-toast-container';
                    container.setAttribute('aria-live', 'polite');
                    container.setAttribute('aria-atomic', 'true');
                    document.body.appendChild(container);
                }
                if (!container) return;

                const toast = document.createElement('div');
                toast.className = 'vl-toast vl-toast--' + safeType;
                toast.setAttribute('role', safeType === 'error' ? 'alert' : 'status');

                const iconWrap = document.createElement('span');
                iconWrap.className = 'vl-toast-icon';
                iconWrap.innerHTML = getToastIconSvg(safeType);

                const msgSpan = document.createElement('span');
                msgSpan.className = 'vl-toast-msg';
                msgSpan.textContent = String(msg);

                const closeBtn = document.createElement('button');
                closeBtn.type = 'button';
                closeBtn.className = 'vl-toast-close';
                closeBtn.setAttribute('aria-label', 'Đóng thông báo');
                closeBtn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';

                let dismissed = false;
                const dismiss = () => {
                    if (dismissed) return;
                    dismissed = true;
                    toast.classList.add('vl-toast-leaving');
                    setTimeout(() => toast.remove(), 260);
                };

                closeBtn.addEventListener('click', dismiss);

                toast.appendChild(iconWrap);
                toast.appendChild(msgSpan);
                toast.appendChild(closeBtn);
                container.appendChild(toast);

                const timeoutMs = duration || ((safeType === 'error' || safeType === 'warning') ? 4500 : 3500);
                setTimeout(dismiss, timeoutMs);
            };

            // Đồng bộ hàm showToast cũ (cả dạng 1 tham số và 2 tham số) sang chuẩn showNotification
            window.showToast = function(typeOrMsg, maybeMsg = undefined, duration = null) {
                if (typeof maybeMsg === 'undefined') {
                    return window.showNotification(typeOrMsg, 'info', duration);
                }
                const resolvedType = VALID_TYPES.includes(typeOrMsg) ? typeOrMsg : 'info';
                return window.showNotification(maybeMsg, resolvedType, duration);
            };
        })();
    </script>
@endonce

@php
    $vlInitialNotifications = [];
    if (session('success')) {
        $vlInitialNotifications[] = ['type' => 'success', 'message' => session('success')];
    }
    if (session('error')) {
        $vlInitialNotifications[] = ['type' => 'error', 'message' => session('error')];
    }
    if (session('warning') && ! session('dev_reset_url')) {
        $vlInitialNotifications[] = ['type' => 'warning', 'message' => session('warning')];
    }
    if (session('info')) {
        $vlInitialNotifications[] = ['type' => 'info', 'message' => session('info')];
    }
    if (session('toast.message')) {
        $vlInitialNotifications[] = [
            'type' => session('toast.type', 'info'),
            'message' => session('toast.message'),
        ];
    }
    if (isset($toast_message) && $toast_message) {
        $vlInitialNotifications[] = [
            'type' => $toast_type ?? 'info',
            'message' => $toast_message,
        ];
    }
    if (isset($errors) && $errors->any()) {
        $vlInitialNotifications[] = ['type' => 'error', 'message' => $errors->first()];
    }
@endphp

@if (count($vlInitialNotifications) > 0)
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const items = {!! json_encode($vlInitialNotifications, JSON_UNESCAPED_UNICODE) !!};
            items.forEach(function(item, index) {
                setTimeout(function() {
                    if (window.showNotification && item && item.message) {
                        window.showNotification(item.message, item.type || 'info');
                    }
                }, index * 150);
            });
        });
    </script>
@endif
