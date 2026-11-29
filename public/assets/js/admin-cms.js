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

    // Modal Lightbox Lihat Gambar Bukti Lapangan
    const modal = document.getElementById('admin-img-modal');
    const preview = document.getElementById('admin-img-preview');
    const titleEl = document.getElementById('admin-img-title');
    const senderEl = document.getElementById('admin-img-sender');
    const dlLink = document.getElementById('admin-img-download');

    const closeModal = () => {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        if (preview) preview.src = '';
    };

    document.querySelectorAll('[data-admin-view-img]').forEach(btn => {
        btn.addEventListener('click', () => {
            if (!modal || !preview) return;
            const src = btn.dataset.src || '';
            preview.src = src;
            if (titleEl) titleEl.textContent = btn.dataset.title || 'Bukti Foto Lapangan';
            if (senderEl) senderEl.textContent = btn.dataset.sender || '';
            if (dlLink) {
                dlLink.href = src;
                dlLink.setAttribute('download', btn.dataset.filename || 'bukti-laporan.jpg');
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    document.getElementById('admin-img-close')?.addEventListener('click', closeModal);
    document.getElementById('admin-img-close-btn')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeModal();
    });
});