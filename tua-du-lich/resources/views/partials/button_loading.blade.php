@once
    <style>
        .vl-btn-spinner {
            display: inline-block;
            width: 1em;
            height: 1em;
            flex-shrink: 0;
            vertical-align: middle;
            animation: vlBtnSpin 0.75s linear infinite;
        }

        [data-vl-loading="1"],
        [data-vl-form-locked="1"] button[type="submit"],
        [data-vl-form-locked="1"] button:not([type]),
        [data-vl-form-locked="1"] input[type="submit"] {
            opacity: 0.78 !important;
            cursor: not-allowed !important;
            pointer-events: none !important;
        }

        @keyframes vlBtnSpin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }
    </style>

    <script>
        (function() {
            const SPINNER_SVG = '<svg class="vl-btn-spinner" viewBox="0 0 24 24" fill="none" aria-hidden="true">' +
                '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity="0.28" stroke-width="3"></circle>' +
                '<path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>' +
                '</svg>';

            function getSubmitControls(form) {
                return Array.from(form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]'));
            }

            window.resetButtonLoading = function(btn) {
                if (!btn) return;
                if (btn.tagName === 'INPUT') {
                    if (typeof btn.dataset.vlOriginalValue !== 'undefined') {
                        btn.value = btn.dataset.vlOriginalValue;
                        delete btn.dataset.vlOriginalValue;
                    }
                } else if (typeof btn.dataset.vlOriginalHtml !== 'undefined') {
                    btn.innerHTML = btn.dataset.vlOriginalHtml;
                    delete btn.dataset.vlOriginalHtml;
                }

                if (typeof btn.dataset.vlOriginalMinWidth !== 'undefined') {
                    btn.style.minWidth = btn.dataset.vlOriginalMinWidth;
                    delete btn.dataset.vlOriginalMinWidth;
                }

                btn.disabled = false;
                delete btn.dataset.vlLoading;
                btn.removeAttribute('aria-busy');
            };

            window.setButtonLoading = function(btn, isLoading = true, customText = null) {
                if (!btn) return;
                if (!isLoading) {
                    window.resetButtonLoading(btn);
                    return;
                }
                if (btn.dataset.vlLoading === '1') return;

                const width = btn.getBoundingClientRect().width;
                btn.dataset.vlOriginalMinWidth = btn.style.minWidth || '';
                if (width > 0) {
                    btn.style.minWidth = width + 'px';
                }

                const loadingLabel = customText || btn.dataset.loadingText || 'Đang xử lý...';

                if (btn.tagName === 'INPUT') {
                    btn.dataset.vlOriginalValue = btn.value;
                    btn.value = loadingLabel;
                } else {
                    const hasVisibleText = (btn.textContent || '').trim().length > 0;
                    btn.dataset.vlOriginalHtml = btn.innerHTML;

                    if (hasVisibleText) {
                        const wrapper = document.createElement('span');
                        wrapper.style.display = 'inline-flex';
                        wrapper.style.alignItems = 'center';
                        wrapper.style.justifyContent = 'center';
                        wrapper.style.gap = '0.45em';
                        wrapper.innerHTML = SPINNER_SVG;

                        const textSpan = document.createElement('span');
                        textSpan.textContent = loadingLabel;
                        wrapper.appendChild(textSpan);

                        btn.innerHTML = '';
                        btn.appendChild(wrapper);
                    } else {
                        btn.innerHTML = SPINNER_SVG;
                    }
                }

                btn.disabled = true;
                btn.dataset.vlLoading = '1';
                btn.setAttribute('aria-busy', 'true');
            };

            window.resetAllLoadingButtons = function() {
                document.querySelectorAll('[data-vl-loading="1"]').forEach(function(btn) {
                    window.resetButtonLoading(btn);
                });
                document.querySelectorAll('form[data-vl-submitting="1"], form[data-vl-form-locked="1"]').forEach(function(form) {
                    delete form.dataset.vlSubmitting;
                    delete form.dataset.vlFormLocked;
                    getSubmitControls(form).forEach(function(ctrl) {
                        ctrl.disabled = false;
                    });
                });
            };

            function lockFormControls(form, activeSubmitter = null) {
                if (!form || form.dataset.noLoading === '1' || form.getAttribute('target') === '_blank') {
                    return false;
                }
                if (form.dataset.vlSubmitting === '1') {
                    return true;
                }

                form.dataset.vlSubmitting = '1';
                form.dataset.vlFormLocked = '1';

                const controls = getSubmitControls(form);
                const primaryBtn = activeSubmitter || controls.find(function(el) {
                    return !el.disabled;
                }) || null;

                setTimeout(function() {
                    if (primaryBtn) {
                        window.setButtonLoading(primaryBtn, true);
                    }
                    controls.forEach(function(ctrl) {
                        if (ctrl !== primaryBtn) {
                            ctrl.disabled = true;
                        }
                    });
                }, 0);

                return false;
            }

            // Chặn double-click cho toàn bộ form submit chuẩn (sau khi các inline onsubmit kiểm tra hợp lệ)
            document.addEventListener('submit', function(e) {
                if (e.defaultPrevented) return;
                const form = e.target;
                if (!form || form.tagName !== 'FORM') return;
                if (form.dataset.noLoading === '1' || form.getAttribute('target') === '_blank') return;

                if (form.dataset.vlSubmitting === '1') {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    return;
                }

                lockFormControls(form, e.submitter || null);
            }, false);

            // Chặn double-click ngay ở sự kiện click khi form đang trong trạng thái gửi
            document.addEventListener('click', function(e) {
                const btn = e.target.closest('button[type="submit"], input[type="submit"], button[data-vl-loading="1"]');
                if (!btn) return;
                if (btn.dataset.vlLoading === '1' || btn.form?.dataset.vlSubmitting === '1') {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                }
            }, true);

            // Bọc HTMLFormElement.prototype.submit để chống double-submit với form gọi form.submit() bằng JS
            if (typeof HTMLFormElement !== 'undefined' && !HTMLFormElement.prototype._vlWrappedSubmit) {
                const nativeFormSubmit = HTMLFormElement.prototype.submit;
                HTMLFormElement.prototype.submit = function() {
                    if (this.dataset.noLoading === '1' || this.getAttribute('target') === '_blank') {
                        return nativeFormSubmit.call(this);
                    }
                    if (this.dataset.vlSubmitting === '1') {
                        return;
                    }
                    lockFormControls(this, null);
                    return nativeFormSubmit.call(this);
                };
                HTMLFormElement.prototype._vlWrappedSubmit = true;
            }

            // Khôi phục trạng thái nút khi người dùng nhấn Back trên trình duyệt (bfcache)
            window.addEventListener('pageshow', function() {
                window.resetAllLoadingButtons();
            });
            document.addEventListener('DOMContentLoaded', function() {
                window.resetAllLoadingButtons();
            });
        })();
    </script>
@endonce
