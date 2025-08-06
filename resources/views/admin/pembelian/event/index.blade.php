@extends('layouts.admin')

@section('content')
<h2 class="mb-4">Data Pembelian Event</h2>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal Pembelian</th>
                <th>Status Pembelian</th>
                <th>Total Pembelian</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="tabel-pembelian-event">
            {{-- Akan diisi lewat JavaScript --}}
        </tbody>
    </table>
</div>

@include('admin.pembelian.event.modal_event_detail')
@include('admin.pembelian.event.modal_event_pembayaran')
@endsection

@push('scripts')
<script>
const apiBase = 'http://localhost:8000'; // Ganti kalau API kamu bukan di localhost

document.addEventListener("DOMContentLoaded", function () {
    fetch(`${apiBase}/api/admin/pembelian-event`)
        .then(response => response.json())
        .then(response => {
            const data = response.data ?? [];
            const tbody = document.getElementById('tabel-pembelian-event');
            tbody.innerHTML = '';
            data.forEach((item, index) => {
                const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.nama_pelanggan}</td>
                        <td>${item.tanggal_pembelian}</td>
                        <td>${item.status_pembelian}</td>
                        <td>Rp${Number(item.total_pembelian).toLocaleString('id-ID')}</td>
                        <td>
                            <button class="btn btn-primary btn-sm" onclick="showDetailPembelian(${item.id_pembelian})">
                                <i class="fas fa-info-circle"></i> Detail
                            </button>
                            <button class="btn btn-success btn-sm" onclick="showPembayaran(${item.id_pembayaran})">
                                <i class="fas fa-money-bill-wave"></i> Pembayaran
                            </button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        })
        .catch(err => {
            console.error("Gagal fetch data pembelian:", err);
        });
});

function showDetailPembelian(id) {
    fetch(`${apiBase}/api/admin/pembelian-event/${id}`)
        .then(res => res.json())
        .then(response => {
            const detail = response.detail.detail_produk ?? [];
            const isi = document.getElementById('isi-detail-event');
            isi.innerHTML = '';
            detail.forEach((d, i) => {
                isi.innerHTML += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${d.nama_event}</td>
                        <td>${d.jadwal_event}</td>
                        <td>${d.jumlah}</td>
                        <td>Rp${Number(d.harga).toLocaleString('id-ID')}</td>
                        <td>Rp${Number(d.subtotal).toLocaleString('id-ID')}</td>
                    </tr>
                `;
            });
            new bootstrap.Modal(document.getElementById('modalDetailEvent')).show();
        })
        .catch(err => console.error("Gagal ambil detail:", err));
}

function showPembayaran(id) {
    if (!id) {
        Swal.fire({
            icon: 'warning',
            title: 'Gagal',
            text: 'Pelanggan belum memilih bank.'
        });
        return;
    }

    fetch(`${apiBase}/api/admin/pembayaran-event/${id}`)
        .then(res => res.json())
        .then(res => {
            const data = res.data;

            if (!data) {
                throw new Error('Data pembayaran tidak ditemukan.');
            }

            document.getElementById('nama-pelanggan-bayar').innerText = data.nama_pelanggan;
            document.getElementById('bank-bayar').innerText = data.bank || '-';
            document.getElementById('tanggal-bayar').innerText = data.tanggal_bayar || '-';

            const buktiUrl = data.bukti_bayar_event
                ? `${apiBase}/storage/bukti-event/${data.bukti_bayar_event}`
                : null;

            const buktiText = document.getElementById('bukti-bayar-url');
            const buktiImg = document.getElementById('bukti-bayar-img');

            const selectStatus = document.getElementById('status-pembayaran');
            const btnUpdate = document.querySelector('#modalPembayaranEvent .btn-success');

            if (!buktiUrl) {
                buktiImg.style.display = 'none';
                buktiText.innerText = 'Belum upload bukti bayar.';
                selectStatus.disabled = true;
                btnUpdate.disabled = true;
            } else {
                buktiImg.src = buktiUrl;
                buktiImg.style.display = 'block';
                buktiText.innerText = '';
                const disable = data.status_pembayaran === 'Berhasil';
                selectStatus.disabled = disable;
                btnUpdate.disabled = disable;
            }

            selectStatus.value = data.status_pembayaran;
            selectStatus.dataset.id = data.id_pembayaran;

            new bootstrap.Modal(document.getElementById('modalPembayaranEvent')).show();
        })
        .catch(err => {
            console.error("Gagal ambil data pembayaran:", err);
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Data pembayaran tidak ditemukan. Mungkin pelanggan belum memilih bank.'
            });
        });
}


function previewGambar() {
    const src = document.getElementById('bukti-bayar-img').src;
    document.getElementById('preview-img').src = src;
    new bootstrap.Modal(document.getElementById('modalPreviewGambar')).show();
}


function updateStatusPembayaran() {
    const select = document.getElementById('status-pembayaran');
    const id = select.dataset.id;

    if (!id || select.disabled) {
        Swal.fire({
            icon: 'error',
            title: 'Tidak Bisa Diupdate',
            text: 'Status tidak dapat diubah. Pastikan bukti bayar sudah diunggah'
        });
        return;
    }

    const formData = new FormData();
    formData.append('status_pembayaran', select.value);
    formData.append('tanggal_bayar', new Date().toISOString().slice(0, 19).replace('T', ' '));

    fetch(`${apiBase}/api/admin/pembayaran-event/${id}/status`, {
        method: 'POST',
        headers: {
            'X-HTTP-Method-Override': 'PATCH'
        },
        body: formData
    })
    .then(response => {
        if (!response.ok) throw new Error('HTTP error ' + response.status);
        return response.json();
    })
    .then(data => {
        if (!data.error) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Status pembayaran berhasil diperbarui!',
                timer: 2000,
                showConfirmButton: false
            }).then(() => location.reload());
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Update',
                text: data.message || 'Gagal memperbarui status'
            });
        }
    })
    .catch(err => {
        console.error("Gagal update status:", err);
        Swal.fire({
            icon: 'error',
            title: 'Gagal Update',
            text: 'Status tidak dapat diubah karena pelanggan belum upload bukti bayar'
        });
    });
}



</script>
@endpush
