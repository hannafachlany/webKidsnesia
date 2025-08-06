@extends('layouts.admin')

@section('content')
<h2 class="mb-4">Data Foto Kegiatan</h2>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahFoto">
    Tambah Foto Kegiatan
</button>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Event</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['namaEvent'] }}</td>
                    <td>
                        <img src="{{ $item['fotoKegiatan'] }}" alt="Foto" style="max-height: 80px; cursor:pointer;"
                            class="preview-foto-kegiatan"
                            data-img="{{ $item['fotoKegiatan'] }}">
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditFoto"
                            data-id="{{ $item['idDetailEvent'] }}"
                            data-id-event="{{ $item['idEvent'] }}"
                            data-foto="{{ $item['fotoKegiatan'] }}">
                            Edit
                        </button>
                        <button class="btn btn-sm btn-danger btn-delete-foto"
                            data-id="{{ $item['idDetailEvent'] }}">
                            Hapus
                        </button>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Belum ada foto kegiatan yang ditambahkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('admin.foto_kegiatan.modal_tambah_foto')
@include('admin.foto_kegiatan.modal_edit')
@include('admin.foto_kegiatan.modal_preview')

@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // === SweetAlert untuk submit form tambah ===
    const formTambah = document.getElementById('formTambahFoto');
    if (formTambah) {
        formTambah.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const submitBtn = formTambah.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerText = 'Menyimpan...';

            fetch("{{ route('admin.foto-kegiatan.store') }}", {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
            .then(async res => {
                const data = await res.json();
                if (!res.ok) throw data;

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Foto kegiatan berhasil ditambahkan!',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => location.reload());
            })
            .catch(err => {
            console.log("❌ Error responsenya:", err); // Tambahkan log

            if (err?.errors) {
                const msg = Object.values(err.errors).flat().join('<br>');
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    html: msg
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: err.message || 'Gagal menambahkan data.'
                });
            }
        })

            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerText = 'Simpan';
            });
        });
    }

    // === Isi form edit modal ===
    document.querySelectorAll('[data-bs-target="#modalEditFoto"]').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('edit_id_detail_event').value = this.dataset.id;
            document.getElementById('edit_id_event').value = this.dataset.idEvent;
            document.getElementById('current_foto').src = this.dataset.foto;

            const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditFoto'));
            modal.show();
        });
    });

    // === SweetAlert untuk submit form edit ===
    const formEdit = document.getElementById('formEditFoto');
    if (formEdit) {
        formEdit.addEventListener('submit', function (e) {
            e.preventDefault();
            const id = formEdit.querySelector('#edit_id_detail_event').value;
            const formData = new FormData(formEdit);
            const submitBtn = formEdit.querySelector('button[type="submit"]');

            submitBtn.disabled = true;
            submitBtn.innerText = 'Mengupdate...';

            fetch(`{{ route('admin.foto-kegiatan.update', ['id' => '__ID__']) }}`.replace('__ID__', id), {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
            .then(async res => {
                const data = await res.json();
                if (!res.ok) throw data;

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Foto kegiatan berhasil diperbarui!',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => location.reload());
            })
            .catch(err => {
            console.log("❌ Error responsenya:", err); // Tambahkan log

            if (err?.errors) {
                const msg = Object.values(err.errors).flat().join('<br>');
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    html: msg
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: err.message || 'Gagal mengupdate data.'
                });
            }
        })

            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerText = 'Update';
            });
        });
    }
    // === Modal Preview Gambar ===
    const modalPreview = new bootstrap.Modal(document.getElementById('modalPreviewFotoKegiatan'));
    const previewImg = document.getElementById('previewFotoKegiatan');

    document.querySelectorAll('.preview-foto-kegiatan').forEach(img => {
        img.addEventListener('click', () => {
            previewImg.src = img.dataset.img;
            modalPreview.show();
        });
    });


    // === SweetAlert konfirmasi delete ===
    document.querySelectorAll('.btn-delete-foto').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Foto ini akan dihapus permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) {
                    fetch(`{{ env('API_URL') }}/admin/detail-event/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    })
                    .then(async res => {
                        const data = await res.json();
                        if (!res.ok) throw data;

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Foto berhasil dihapus.',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => location.reload());
                    })
                    .catch(err => {
                        Swal.fire('Gagal', 'Gagal menghapus foto.', 'error');
                        console.error(err);
                    });
                }
            });
        });
    });
        // === Reset form saat modal edit ditutup ===
    const modalEdit = document.getElementById('modalEditFoto');
    if (modalEdit) {
        modalEdit.addEventListener('hidden.bs.modal', function () {
            formEdit.reset();
            document.getElementById('current_foto').src = ''; // Reset preview gambar lama
        });
    }

    // === Reset form saat modal tambah ditutup ===
    const modalTambah = document.getElementById('modalTambahFoto');
    if (modalTambah) {
        modalTambah.addEventListener('hidden.bs.modal', function () {
            formTambah.reset();
        });
    }


    // === SweetAlert dari session Laravel ===
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '{{ session('success') }}',
            timer: 2500,
            showConfirmButton: false
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            html: `{!! implode('<br>', $errors->all()) !!}`
        });
    @endif
});
</script>
@endpush
