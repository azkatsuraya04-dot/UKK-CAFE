// Interaksi ringan untuk navigasi, notifikasi, dan keamanan input password.
document.addEventListener('DOMContentLoaded', () => {
    // Sidebar pada layar kecil.
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const isMobile = () => window.matchMedia('(max-width: 1023px)').matches;

    if (sidebar && backdrop && sidebarToggle) {
        const closeSidebar = () => {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            backdrop.setAttribute('aria-hidden', 'true');
            sidebarToggle.setAttribute('aria-expanded', 'false');
            sidebarToggle.setAttribute('aria-label', 'Buka menu samping');
            document.body.classList.remove('overflow-hidden');
        };

        const openSidebar = () => {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            backdrop.setAttribute('aria-hidden', 'false');
            sidebarToggle.setAttribute('aria-expanded', 'true');
            sidebarToggle.setAttribute('aria-label', 'Tutup menu samping');
            document.body.classList.add('overflow-hidden');
        };

        sidebarToggle.addEventListener('click', () => {
            const isOpen = sidebarToggle.getAttribute('aria-expanded') === 'true';
            isOpen ? closeSidebar() : openSidebar();
        });

        backdrop.addEventListener('click', closeSidebar);

        sidebar.querySelectorAll('[data-sidebar-link]').forEach((link) => {
            link.addEventListener('click', () => {
                if (isMobile()) closeSidebar();
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeSidebar();
        });

        window.addEventListener('resize', () => {
            if (!isMobile()) closeSidebar();
        });
    }

    // Tombol tampil/sembunyikan password.
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const inputId = button.getAttribute('data-password-toggle');
        const input = inputId ? document.getElementById(inputId) : null;

        if (!input) return;

        const eyeOpen = button.querySelector('[data-eye-open]');
        const eyeClosed = button.querySelector('[data-eye-closed]');

        button.addEventListener('click', () => {
            const showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(showPassword));
            button.setAttribute(
                'aria-label',
                showPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );

            eyeOpen?.classList.toggle('hidden', showPassword);
            eyeClosed?.classList.toggle('hidden', !showPassword);
        });
    });

    // Konfirmasi pembatalan pesanan memakai dialog aplikasi, bukan popup browser.
    const cancelOrderDialog = document.getElementById('cancel-order-dialog');
    const confirmCancelButton = document.getElementById('confirm-cancel-order');
    const cancelOrderNumber = cancelOrderDialog?.querySelector('[data-cancel-order-number]');
    const closeCancelDialogButtons = cancelOrderDialog?.querySelectorAll('[data-close-cancel-dialog]');
    let pendingCancelForm = null;

    if (cancelOrderDialog && confirmCancelButton && typeof cancelOrderDialog.showModal === 'function') {
        document.addEventListener('submit', (event) => {
            const form = event.target;

            if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm-cancel')) {
                return;
            }

            event.preventDefault();
            pendingCancelForm = form;

            if (cancelOrderNumber) {
                cancelOrderNumber.textContent = form.dataset.orderNumber || 'ini';
            }

            cancelOrderDialog.showModal();
            closeCancelDialogButtons?.[0]?.focus();
        });

        closeCancelDialogButtons?.forEach((button) => {
            button.addEventListener('click', () => cancelOrderDialog.close());
        });

        cancelOrderDialog.addEventListener('click', (event) => {
            if (event.target === cancelOrderDialog) {
                cancelOrderDialog.close();
            }
        });

        cancelOrderDialog.addEventListener('close', () => {
            pendingCancelForm = null;
            confirmCancelButton.disabled = false;
        });

        confirmCancelButton.addEventListener('click', () => {
            if (!pendingCancelForm) return;

            const form = pendingCancelForm;
            pendingCancelForm = null;
            confirmCancelButton.disabled = true;
            form.removeAttribute('data-confirm-cancel');
            form.requestSubmit();
        });
    }

    // Pesan berhasil dan peringatan dapat ditutup oleh pengguna.
    document.querySelectorAll('[data-dismiss-alert]').forEach((button) => {
        button.addEventListener('click', () => {
            const alert = button.closest('[data-dismissible-alert]');
            if (!alert) return;

            alert.classList.add('is-dismissing');
            alert.addEventListener('transitionend', () => alert.remove(), { once: true });
            window.setTimeout(() => alert.remove(), 240);
        });
    });
});
