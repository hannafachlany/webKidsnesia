@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="my-3">Data Pelanggan</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Status Membership</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = ($page - 1) * 5 + 1; @endphp
                @foreach ($pelanggans as $item)
                   @php
                        $membership = $item['membership'] ?? null;
                        $pembayaran = $membership['pembayaran'] ?? null;
                        $statusMembership = $membership['status'] ?? 'Tidak Aktif';
                        $statusPembayaran = $pembayaran['status_pembayaran'] ?? null;

                        // Solusi: tetap tampilkan tombol kalau status membership-nya Pending
                        $showButton = $statusMembership === 'Pending' || in_array($statusPembayaran, ['Pending', 'Gagal']);
                    @endphp
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $item['nama_pelanggan'] }}</td>
                        <td>{{ $item['email'] }}</td>
                        <td>{{ $item['no_hp_pelanggan'] }}</td>
                        <td>
                            @if ($statusMembership === 'Aktif')
                                <span class="badge bg-success">Aktif</span>
                            @elseif ($statusMembership === 'Pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                @if ($showButton)
                                    <button type="button"
                                        class="btn btn-sm btn-info btn-lihat-pembayaran"
                                        data-id-membership="{{ $membership['id_membership'] }}"
                                        data-nama="{{ $item['nama_pelanggan'] }}">
                                        Lihat Pembayaran
                                    </button>
                                @endif
                                <form class="form-hapus-pelanggan" data-id="{{ $item['id_pelanggan'] }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <nav class="d-flex justify-content-center">
        <ul class="pagination">
            @for ($i = 1; $i <= $totalPages; $i++)
                <li class="page-item {{ $i == $page ? 'active' : '' }}">
                    <a class="page-link" href="{{ route('admin.pelanggan', ['page' => $i]) }}">{{ $i }}</a>
                </li>
            @endfor
        </ul>
    </nav>
</div>

@include('admin.pelanggan.modal') {{-- pisahkan modal kalau mau rapi --}}
@endsection
@push('scripts')
<script>
    // Inisialisasi variabel API_URL dari backend ke JS
    const API_URL = "{{ env('API_URL') }}";

    document.addEventListener('DOMContentLoaded', () => {
        const modal = new bootstrap.Modal(document.getElementById('modalPembayaranMembership'));
        const form = document.getElementById('formUpdateMembership');

        // Tombol lihat pembayaran
        document.querySelectorAll('.btn-lihat-pembayaran').forEach(button => {
            button.addEventListener('click', () => {
                const id = button.dataset.idMembership;
                const nama = button.dataset.nama;

                fetch(`${API_URL}/admin/pembayaran-membership/${id}`)
                    .then(res => res.json())
                    .then(res => {
                        if (res.error) return Swal.fire('Gagal', 'Data gagal dimuat.', 'error');

                        const data = res.data;
                        document.getElementById('namaPelanggan').innerText = nama;
                        document.getElementById('bankPengirim').innerText = data.bank_pengirim;
                        document.getElementById('jumlahTransfer').innerText = `Rp${Number(data.jumlah_transfer).toLocaleString()}`;
                        document.getElementById('status_pembayaran').value = data.status_pembayaran;
                    
                        const buktiTransferImage = document.getElementById('buktiTransferImage');
                        const buktiTransferContainer = document.getElementById('buktiTransferContainer');
                        const buktiTransferKosong = document.getElementById('buktiTransferKosong');

                        const btnUpdate = document.getElementById('btnUpdateMembership');
                        const selectStatus = document.getElementById('status_pembayaran');

                        if (data.bukti_transfer) {
                            const baseUrl = API_URL.replace('/api', '');
                            buktiTransferImage.src = `${baseUrl}/storage/bukti-member/${data.bukti_transfer}`;
                            buktiTransferContainer.style.display = 'block';
                            buktiTransferKosong.style.display = 'none';

                            btnUpdate.disabled = false;          // ✅ tombol bisa diklik
                            selectStatus.disabled = false;       // ✅ dropdown bisa diklik
                        } else {
                            buktiTransferImage.src = '';
                            buktiTransferContainer.style.display = 'none';
                            buktiTransferKosong.style.display = 'block';

                            btnUpdate.disabled = true;           // ❌ tombol tidak bisa diklik
                            selectStatus.disabled = true;        // ❌ dropdown tidak bisa diklik
                        }



                        form.dataset.idPembayaran = data.id_pembayaranMembership;
                        modal.show();
                    })
                    .catch(() => Swal.fire('Error', 'Gagal mengambil data.', 'error'));
            });
        });

        // Submit form update pembayaran
        form.addEventListener('submit', e => {
            e.preventDefault();
            const id = form.dataset.idPembayaran;
            const status = document.getElementById('status_pembayaran').value;

            fetch(`${API_URL}/admin/pembayaran-membership/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ status_pembayaran: status })
            })
            .then(res => res.json())
            .then(res => {
                if (res.error) return Swal.fire('Gagal', res.message, 'error');
                Swal.fire({ icon: 'success', title: 'Sukses', timer: 1800, showConfirmButton: false })
                    .then(() => location.reload());
            })
            .catch(() => Swal.fire('Error', 'Gagal update status.', 'error'));
        });

        // Tombol hapus pelanggan
        document.querySelectorAll('.form-hapus-pelanggan').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const id = form.dataset.id;

                Swal.fire({
                    title: 'Yakin?',
                    text: 'Data pelanggan akan dihapus.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya',
                    cancelButtonText: 'Batal'
                }).then(result => {
                    if (result.isConfirmed) {
                        fetch(`${API_URL}/admin/pelanggan/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(res => res.json())
                        .then(res => {
                            if (res.error) return Swal.fire('Gagal', res.message, 'error');
                            Swal.fire({ icon: 'success', title: 'Terhapus', timer: 1500, showConfirmButton: false })
                                .then(() => location.reload());
                        })
                        .catch(() => Swal.fire('Error', 'Gagal menghapus data.', 'error'));
                    }
                });
            });
        });
    });

    // Fungsi modal preview gambar bukti transfer
    function previewGambar() {
        const src = document.getElementById('buktiTransferImage').src;
        document.getElementById('preview-img').src = src;
        new bootstrap.Modal(document.getElementById('modalPreviewGambar')).show();
    }

    

</script>
@endpush
