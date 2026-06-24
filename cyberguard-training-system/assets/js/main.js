(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', init);

    function init() {
        initFlashToast();
        initNavToggle();
        initSidebar();
        initFAQ();
        initCounters();
        initFormValidation();
        initDeleteConfirm();
    }

    function initFlashToast() {
        const flash = document.getElementById('flashToast');
        if (!flash) return;
        showToast(flash.dataset.message, flash.dataset.type || 'info');
    }

    window.showToast = function (message, type = 'info') {
        const container = document.querySelector('.toast-container') || createToastContainer();
        const toast = document.createElement('div');
        toast.className = 'toast ' + type;
        toast.textContent = message;
        container.appendChild(toast);
        setTimeout(() => toast.remove(), 4000);
    };

    function createToastContainer() {
        const c = document.createElement('div');
        c.className = 'toast-container';
        document.body.appendChild(c);
        return c;
    }

    function initNavToggle() {
        const toggle = document.querySelector('.nav-toggle');
        const nav = document.querySelector('.navbar-nav');
        if (toggle && nav) {
            toggle.addEventListener('click', () => nav.classList.toggle('active'));
        }
    }

    function initSidebar() {
        const toggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('adminSidebar');
        if (toggle && sidebar) {
            toggle.addEventListener('click', () => sidebar.classList.toggle('active'));
        }
    }

    function initFAQ() {
        document.querySelectorAll('.faq-question').forEach(q => {
            q.addEventListener('click', () => {
                const item = q.closest('.faq-item');
                item.classList.toggle('active');
            });
        });
    }

    function initCounters() {
        const counters = document.querySelectorAll('[data-counter]');
        if (!counters.length) return;

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(c => observer.observe(c));
    }

    function animateCounter(el) {
        const target = parseInt(el.dataset.counter, 10);
        const duration = 2000;
        const start = performance.now();
        function update(now) {
            const progress = Math.min((now - start) / duration, 1);
            el.textContent = Math.floor(progress * target).toLocaleString();
            if (progress < 1) requestAnimationFrame(update);
        }
        requestAnimationFrame(update);
    }

    function initFormValidation() {
        document.querySelectorAll('form[data-validate]').forEach(form => {
            form.addEventListener('submit', function (e) {
                let valid = true;
                form.querySelectorAll('[required]').forEach(field => {
                    clearError(field);
                    if (!field.value.trim()) {
                        showError(field, 'This field is required');
                        valid = false;
                    }
                });

                const email = form.querySelector('[type="email"]');
                if (email && email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
                    showError(email, 'Invalid email address');
                    valid = false;
                }

                const password = form.querySelector('[name="password"]');
                const confirm = form.querySelector('[name="confirm_password"]');
                if (password && password.value.length > 0 && password.value.length < 8) {
                    showError(password, 'Password must be at least 8 characters');
                    valid = false;
                }
                if (password && confirm && password.value !== confirm.value) {
                    showError(confirm, 'Passwords do not match');
                    valid = false;
                }

                if (!valid) e.preventDefault();
            });
        });
    }

    function showError(field, msg) {
        field.classList.add('error');
        const err = document.createElement('div');
        err.className = 'form-error';
        err.textContent = msg;
        field.parentNode.appendChild(err);
    }

    function clearError(field) {
        field.classList.remove('error');
        const err = field.parentNode.querySelector('.form-error');
        if (err) err.remove();
    }

    function initDeleteConfirm() {
        document.querySelectorAll('[data-confirm-delete]').forEach(el => {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                const url = this.href || this.dataset.url;
                const name = this.dataset.name || 'this item';
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Delete ' + name + '? This cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#EF4444',
                    confirmButtonText: 'Yes, delete it'
                }).then(result => {
                    if (result.isConfirmed) window.location.href = url;
                });
            });
        });
    }

    window.exportReport = function (type, report) {
        window.open(window.BASE_URL + '/exports/export.php?type=' + type + '&report=' + report, '_blank');
    };

    window.printReport = function () {
        window.print();
    };
})();
