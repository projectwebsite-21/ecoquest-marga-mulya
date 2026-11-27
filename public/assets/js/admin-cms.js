document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-confirm]').forEach(form => {
        form.addEventListener('submit', (e) => {
            if (!confirm(form.dataset.confirm || 'Yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });

    const adminBtn = document.getElementById('admin-menu-btn');
    const adminNav = document.getElementById('admin-sidebar-nav');
    adminBtn?.addEventListener('click', () => {
        adminNav?.classList.toggle('hidden');
    });
});