@extends('layouts.admin')

@section('content')
<h4>Daftar Pembelian Merchandise</h4>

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
    <tbody id="tabel-pembelian-merch">
      {{-- Data akan diisi lewat JavaScript --}}
    </tbody>
  </table>
</div>

@include('admin.pembelian.merch.modal_detail_merch')
@include('admin.pembelian.merch.modal_edit_pembayaran')
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const baseUrl = 'http://localhost:8000/api'; // base API langsung

document.addEventListener("DOMContentLoaded", () => {
    fetch(`${baseUrl}/admin/pembelian-merch`)
        .then(res => res.json())
        .then(({ data }) => {
            const tbody = document.getElementById('tabel-pembelian-merch');
            tbody.innerHTML = '';

            (data ?? []).forEach((item, index) => {
                tbody.innerHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.nama_pelanggan}</td>
                        <td>${item.tanggal_pembelian}</td>
                        <td>${item.status_pembelian}</td>
                        <td>Rp${Number(item.total_pembelian).toLocaleString('id-ID')}</td>
                        <td>
                            <button class="btn btn-info btn-sm" onclick="showDetailPembelian(${item.id_pembelianMerch})">
                                <i class="fas fa-info-circle"></i> Detail
                            </button>
                            <button class="btn btn-warning btn-sm" onclick="showPembayaran(${item.id_pembayaranMerch})">
                                <i class="fas fa-money-bill-wave"></i> Pembayaran
                            </button>
                        </td>
                    </tr>`;
            });
        })
        .catch(() => {
            Swal.fire('Gagal', 'Tidak dapat memuat data pembelian.', 'error');
        });
});

function showDetailPembelian(id) {
    fetch(`${baseUrl}/admin/pembelian-merch/${id}`)
        .then(res => res.json())
        .then(({ detail }) => {
            const isi = document.getElementById('tbody-detail-merch');
            isi.innerHTML = '';

            detail.forEach((d, i) => {
                isi.innerHTML += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${d.nama_merchandise}</td>
                        <td>${d.jumlah}</td>
                        <td>Rp${Number(d.harga).toLocaleString('id-ID')}</td>
                        <td>Rp${Number(d.subtotal).toLocaleString('id-ID')}</td>
                    </tr>`;
            });

            new bootstrap.Modal(document.getElementById('modalDetailMerch')).show();
        })
        .catch(() => {
            Swal.fire('Error', 'Gagal mengambil detail pembelian.', 'error');
        });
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

    fetch(`${baseUrl}/admin/pembayaran-merch/${id}`)
        .then(res => res.json())
        .then(({ data }) => {
            if (!data) {
                throw new Error('Data pembayaran tidak ditemukan.');
            }

            document.getElementById('nama-pelanggan-merch').innerText = data.nama_pelanggan;
            document.getElementById('bank-merch').innerText = data.bank || '-';
            document.getElementById('tanggal-bayar-merch').innerText = data.tanggal_bayar || '-';

            const buktiUrl = data.bukti_bayar_merch
                ? `http://localhost:8000/storage/bukti-merch/${data.bukti_bayar_merch}`
                : null;

            const img = document.getElementById('bukti-bayar-img-merch');
            const label = document.getElementById('bukti-bayar-url-merch');

            const selectStatus = document.getElementById('status-pembayaran-merch');
            const btnUpdate = document.querySelector('#modalPembayaranMerch .btn-success');

            // ⛔️ Jika belum upload bukti bayar
            if (!buktiUrl) {
                img.style.display = 'none';
                label.innerText = 'Belum upload bukti bayar.';
                selectStatus.disabled = true;
                btnUpdate.disabled = true;
            } else {
                img.src = buktiUrl;
                img.style.display = 'block';
                label.innerText = '';
                const disable = data.status_pembayaran === 'Berhasil';
                selectStatus.disabled = disable;
                btnUpdate.disabled = disable;
            }

            selectStatus.value = data.status_pembayaran;
            selectStatus.dataset.id = data.id_pembayaranMerch;

            new bootstrap.Modal(document.getElementById('modalPembayaranMerch')).show();
        })
        .catch(() => {
            Swal.fire('Gagal', 'Pelanggan belum memilih bank atau data tidak ditemukan.', 'error');
        });
}


function updateStatusPembayaranMerch() {
    const select = document.getElementById('status-pembayaran-merch');
    const id = select.dataset.id;

    const formData = new FormData();
    formData.append('status_pembayaran', select.value);
    formData.append('tanggal_bayar', new Date().toISOString().slice(0, 19).replace('T', ' '));

    fetch(`${baseUrl}/admin/pembayaran-merch/${id}/status`, {
        method: 'POST',
        headers: {
            'X-HTTP-Method-Override': 'PATCH'
        },
        body: formData
    })
    .then(res => res.json())
    .then(({ error, message }) => {
        if (!error) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Status pembayaran berhasil diperbarui.'
            }).then(() => location.reload());
        } else {
            Swal.fire('Gagal', message || 'Update gagal.', 'error');
        }
    })
    .catch(() => {
        Swal.fire('Gagal', 'Terjadi kesalahan saat update.', 'error');
    });
}

function previewGambarMerch() {
    const src = document.getElementById('bukti-bayar-img-merch').src;
    document.getElementById('preview-img-merch').src = src;
    new bootstrap.Modal(document.getElementById('modalPreviewGambarMerch')).show();
}
</script>
@endpush
