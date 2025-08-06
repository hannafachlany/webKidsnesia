<script>
document.addEventListener('DOMContentLoaded', () => {
    const apiBase = "http://localhost:8000/api/admin";

    let originalTambahEvent = {};
    let isSubmittingTambahEvent = false;
    let isSubmittingTambahMerch = false;
    let isSubmittingEditEvent = false;
let isSubmittingEditMerch = false;
    let originalEventValues = {};
    let originalMerchValues = {};

    // ===== Tambah Event Modal
    const formTambahEvent = document.getElementById('formTambahEvent');
    document.getElementById('modalTambahEvent')?.addEventListener('shown.bs.modal', () => {
        if (!formTambahEvent) return;
        originalTambahEvent = {
            nama: formTambahEvent.querySelector('#namaEvent')?.value || '',
            deskripsi: formTambahEvent.querySelector('#deskripsiEvent')?.value || '',
            jadwal: formTambahEvent.querySelector('#jadwalEvent')?.value || '',
            kuota: formTambahEvent.querySelector('#kuotaEvent')?.value || '',
            harga: formTambahEvent.querySelector('#hargaEvent')?.value || '',
        };
    });

    document.getElementById('modalTambahEvent')?.addEventListener('hidden.bs.modal', () => {
        if (isSubmittingTambahEvent) {
            isSubmittingTambahEvent = false;
            return;
        }
        if (!formTambahEvent) return;
        const nowValues = {
            nama: formTambahEvent.querySelector('#namaEvent')?.value || '',
            deskripsi: formTambahEvent.querySelector('#deskripsiEvent')?.value || '',
            jadwal: formTambahEvent.querySelector('#jadwalEvent')?.value || '',
            kuota: formTambahEvent.querySelector('#kuotaEvent')?.value || '',
            harga: formTambahEvent.querySelector('#hargaEvent')?.value || '',
        };
        if (JSON.stringify(nowValues) === JSON.stringify(originalTambahEvent)) {
            formTambahEvent.reset();
        }
    });

    // ===== Tombol EDIT EVENT
    document.querySelectorAll('.btn-edit-event').forEach(btn => {
        btn.addEventListener('click', () => {
            const { id, nama, deskripsi, jadwal, kuota, harga } = btn.dataset;
            document.getElementById('editIdEvent').value = id;
            document.getElementById('editNamaEvent').value = nama;
            document.getElementById('editDeskripsiEvent').value = deskripsi;
            document.getElementById('editJadwalEvent').value = jadwal;
            document.getElementById('editKuota').value = kuota;
            document.getElementById('editHargaEvent').value = harga;
            originalEventValues = { id, nama, deskripsi, jadwal, kuota, harga };
        });
    });

    // ===== Tombol EDIT MERCH
    document.querySelectorAll('.btn-edit-merch').forEach(btn => {
    btn.addEventListener('click', () => {
        const form = document.getElementById('formEditMerch');
        if (!form) return;

        // Reset semua nilai dulu sebelum isi baru
        form.reset();
        form.querySelectorAll('input, textarea').forEach(el => el.value = '');
        const preview = form.querySelector('.preview-img');
        if (preview) preview.src = '';

        // Baru isi dengan data baru
        const { id, nama, deskripsi, harga, stok } = btn.dataset;
        document.getElementById('editIdMerch').value = id;
        document.getElementById('editNamaMerch').value = nama;
        document.getElementById('editDeskripsiMerch').value = deskripsi;
        document.getElementById('editHargaMerch').value = harga;
        document.getElementById('editStok').value = stok;
        originalMerchValues = { id, nama, deskripsi, harga, stok };
    });
});


    // ===== Reset modal edit
    document.getElementById('modalEditEvent')?.addEventListener('hidden.bs.modal', () => {
        const form = document.getElementById('formEditEvent');
        if (!form) return;
        const nowValues = {
            id: form.querySelector('#editIdEvent')?.value,
            nama: form.querySelector('#editNamaEvent')?.value,
            deskripsi: form.querySelector('#editDeskripsiEvent')?.value,
            jadwal: form.querySelector('#editJadwalEvent')?.value,
            kuota: form.querySelector('#editKuota')?.value,
            harga: form.querySelector('#editHargaEvent')?.value
        };
        if (JSON.stringify(nowValues) === JSON.stringify(originalEventValues)) {
            form.reset();
        }
    });

    document.getElementById('modalEditMerchandise')?.addEventListener('hidden.bs.modal', () => {
    const form = document.getElementById('formEditMerch');
    if (!form) return;

    if (!isSubmittingEditMerch) {
        // Kosongkan semua field manual
        form.querySelector('#editIdMerch').value = '';
        form.querySelector('#editNamaMerch').value = '';
        form.querySelector('#editDeskripsiMerch').value = '';
        form.querySelector('#editHargaMerch').value = '';
        form.querySelector('#editStok').value = '';
        form.querySelector('#editGambarMerch').value = ''; // file input harus dikosongkan secara langsung

        // Jika ada preview gambar
        const preview = form.querySelector('.preview-img');
        if (preview) {
            preview.src = ''; // atau ke default image
        }
    }

    isSubmittingEditMerch = false;
});



    // ===== Validasi tambah event
    formTambahEvent?.addEventListener('submit', function (e) {
        isSubmittingTambahEvent = true;
        const maxSize = 2 * 1024 * 1024;
        const fileInput = formTambahEvent.querySelector('input[name="foto_event"]');
        const file = fileInput?.files?.length ? fileInput.files[0] : null;
        if (file && file.size > maxSize) {
            e.preventDefault();
            Swal.fire("Gagal", "Ukuran gambar tidak boleh lebih dari 2MB!", "warning");
        }
    });

    // ===== Validasi tambah merch
    const formTambahMerch = document.getElementById('formTambahMerch');
    formTambahMerch?.addEventListener('submit', function (e) {
        const maxSize = 2 * 1024 * 1024;
        const fileInput = formTambahMerch.querySelector('input[name="foto_merchandise"]');
        const file = fileInput?.files?.length ? fileInput.files[0] : null;
        if (file && file.size > maxSize) {
            e.preventDefault();
            Swal.fire("Gagal", "Ukuran gambar tidak boleh lebih dari 2MB!", "warning");
        }
    });

    // ===== Pilih Kategori Modal
    let nextModalToShow = null;
    document.getElementById('btnPilihEvent')?.addEventListener('click', () => {
        nextModalToShow = 'modalTambahEvent';
        bootstrap.Modal.getInstance(document.getElementById('modalPilihKategori')).hide();
    });

    document.getElementById('btnPilihMerch')?.addEventListener('click', () => {
        nextModalToShow = 'modalTambahMerchandise';
        bootstrap.Modal.getInstance(document.getElementById('modalPilihKategori')).hide();
    });

    document.getElementById('modalPilihKategori')?.addEventListener('hidden.bs.modal', () => {
        if (nextModalToShow) {
            new bootstrap.Modal(document.getElementById(nextModalToShow)).show();
            nextModalToShow = null;
        }
    });

    // ===== Submit Edit Event
    const formEvent = document.getElementById('formEditEvent');
    formEvent?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const id = document.getElementById('editIdEvent').value;
        const formData = new FormData(formEvent);
        formData.append('_method', 'PUT');

        const maxSize = 2 * 1024 * 1024;
        const fileInput = document.getElementById('editGambarEvent');
        const file = fileInput?.files?.length ? fileInput.files[0] : null;
        if (file && file.size > maxSize) {
            Swal.fire("Ukuran Gambar Terlalu Besar", "Ukuran gambar tidak boleh lebih dari 2MB!", "warning");
            return;
        }

        try {
            const res = await fetch(`${apiBase}/event/${id}`, {
                method: 'POST',
                body: formData,
                headers: { 'Accept': 'application/json' }
            });
            const result = await res.json();
            if (res.ok) {
                Swal.fire("Berhasil", "Event berhasil diperbarui!", "success").then(() => window.location.reload());
            } else {
                Swal.fire("Gagal", result.message || 'Terjadi kesalahan saat memperbarui event.', "error");
            }
        } catch {
            Swal.fire("Kesalahan Server", "Tidak dapat terhubung ke server.", "error");
        }
    });

    // ===== Submit Edit Merch
    const formMerch = document.getElementById('formEditMerch');
    formMerch?.addEventListener('submit', async function (e) {
    e.preventDefault();
    isSubmittingEditMerch = true; // ✅ tambahkan ini

    const id = document.getElementById('editIdMerch').value;
    const formData = new FormData(formMerch);
    formData.append('_method', 'PUT');

    const maxSize = 2 * 1024 * 1024;
    const fileInput = document.getElementById('editGambarMerch');
    const file = fileInput?.files?.length ? fileInput.files[0] : null;
    if (file && file.size > maxSize) {
        Swal.fire("Ukuran Gambar Terlalu Besar", "Ukuran gambar tidak boleh lebih dari 2MB!", "warning");
        isSubmittingEditMerch = false;
        return;
    }

    try {
        const res = await fetch(`${apiBase}/merch/${id}`, {
            method: 'POST',
            body: formData,
            headers: { 'Accept': 'application/json' }
        });
        const result = await res.json();
        if (res.ok) {
            Swal.fire("Berhasil", "Merchandise berhasil diperbarui!", "success").then(() => window.location.reload());
        } else {
            Swal.fire("Gagal", result.message || 'Terjadi kesalahan saat memperbarui merchandise.', "error");
        }
    } catch {
        Swal.fire("Kesalahan Server", "Tidak dapat terhubung ke server.", "error");
    } finally {
        isSubmittingEditMerch = false; // ✅ reset flag
    }
});


    // ===== Hapus Event
    document.querySelectorAll('.btn-delete-event').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;
            const confirm = await Swal.fire({
                title: 'Hapus Event?',
                text: 'Data event akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            });

            if (confirm.isConfirmed) {
                try {
                    const res = await fetch(`${apiBase}/event/${id}`, { method: 'DELETE' });
                    if (res.ok) {
                        Swal.fire("Berhasil", "Event berhasil dihapus!", "success").then(() => window.location.reload());
                    } else {
                        const result = await res.json();
                        Swal.fire("Gagal", result.message || "Gagal menghapus event", "error");
                    }
                } catch {
                    Swal.fire("Error", "Tidak bisa terhubung ke server", "error");
                }
            }
        });
    });

    // ===== Hapus Merch
    document.querySelectorAll('.btn-delete-merch').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;
            const confirm = await Swal.fire({
                title: 'Hapus Merchandise?',
                text: 'Data merchandise akan dihapus permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            });

            if (confirm.isConfirmed) {
                try {
                    const res = await fetch(`${apiBase}/merch/${id}`, { method: 'DELETE' });
                    if (res.ok) {
                        Swal.fire("Berhasil", "Merchandise berhasil dihapus!", "success").then(() => window.location.reload());
                    } else {
                        const result = await res.json();
                        Swal.fire("Gagal", result.message || "Gagal menghapus merchandise", "error");
                    }
                } catch {
                    Swal.fire("Error", "Tidak bisa terhubung ke server", "error");
                }
            }
        });
    });
});

// === Preview Gambar (Event dan Merchandise)
document.querySelectorAll('.preview-img').forEach(img => {
    img.addEventListener('click', () => {
        const imageUrl = img.dataset.img;
        const preview = document.getElementById('previewImage');
        if (preview) {
            preview.src = imageUrl;
        }

        const modal = new bootstrap.Modal(document.getElementById('modalPreviewImage'));
        modal.show();
    });
});

</script>
