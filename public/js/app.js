// Dialog konfirmasi bersama: tombol dengan data-konfirmasi mengisi judul, pesan, dan tujuan form.
const dialog = document.getElementById('dialog-konfirmasi');

if (dialog) {
    const form = dialog.querySelector('form');
    const catatan = dialog.querySelector('[data-bagian="catatan"]');

    document.querySelectorAll('[data-konfirmasi]').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            const d = tombol.dataset;
            form.action = d.action;
            form.querySelector('input[name="_method"]').value = d.method || 'DELETE';
            dialog.querySelector('[data-bagian="judul"]').textContent = d.judul;
            dialog.querySelector('[data-bagian="pesan"]').textContent = d.pesan;
            dialog.querySelector('[data-bagian="kirim"]').textContent = d.tombol;
            catatan.hidden = d.catatan === undefined;
            catatan.querySelector('textarea').disabled = d.catatan === undefined;
            dialog.showModal();
        });
    });

    dialog.querySelectorAll('[data-tutup]').forEach((b) => b.addEventListener('click', () => dialog.close()));
    // klik di luar kotak dialog menutupnya
    dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
}

// Keadaan memuat: tombol kirim pada form POST dinonaktifkan agar tidak terkirim dua kali
document.querySelectorAll('form[method="POST"]').forEach((form) => {
    form.addEventListener('submit', (e) => {
        const tombol = e.submitter || form.querySelector('[type="submit"]');
        if (!tombol || tombol.classList.contains('tombol-teks')) return;
        tombol.disabled = true;
        tombol.setAttribute('aria-busy', 'true');
        tombol.textContent = 'Memproses…';
    });
});

// Menu sidebar admin di layar kecil
const tombolMenu = document.querySelector('.tombol-menu');
if (tombolMenu) {
    tombolMenu.addEventListener('click', () => {
        const sidebar = tombolMenu.closest('.sidebar');
        const buka = sidebar.classList.toggle('terbuka');
        tombolMenu.setAttribute('aria-expanded', String(buka));
        tombolMenu.setAttribute('aria-label', buka ? 'Tutup menu' : 'Buka menu');
    });
}
