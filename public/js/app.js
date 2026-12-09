// public/js/app.js
// Interaksi kecil di sisi klien: tombol cetak dan konfirmasi hapus.
document.querySelectorAll('[data-print]').forEach((button) => {
    button.addEventListener('click', () => window.print());
});

// <form data-confirm="..."> meminta konfirmasi sebelum dikirim.
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});
