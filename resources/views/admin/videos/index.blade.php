@extends('layouts.admin')

@section('content')
<h2 class="mb-4">Data Video</h2>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahVideo">
    Tambah Video
</button>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Thumbnail</th>
                <th>Preview</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php $no=1 @endphp
            @forelse($videos as $video)
               <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $video['judul_video'] }}</td>
                    <td>{{ $video['deskripsi_video'] }}</td>
                    <td>
                        @if(!empty($video['thumbnail_url']))
                            <img src="{{ $video['thumbnail_url'] }}"
                                alt="Thumbnail" width="100"
                                class="thumbnail-preview"
                                data-img="{{ $video['thumbnail_url'] }}"
                                style="cursor: pointer;">
                        @else
                            <span class="text-muted">Tidak ada</span>
                        @endif
                    </td>
                    <td>
                        <video width="200" controls>
                            <source src="{{ $video['file_path'] }}" type="video/mp4">
                            Browser tidak mendukung tag video.
                        </video>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditVideo"
                            data-id="{{ $video['id_video'] }}"
                            data-judul="{{ $video['judul_video'] }}"
                            data-deskripsi="{{ $video['deskripsi_video'] }}">
                            Edit
                        </button>
                        <button type="button"
                            class="btn btn-sm btn-danger btn-konfirmasi-hapus"
                            data-id="{{ $video['id_video'] }}">
                            Hapus
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada video yang ditambahkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@include('admin.videos.modal_tambah')
@include('admin.videos.modal_edit')
@include('admin.videos.modal_preview')

@endsection

@push('scripts')
<script>
const API_URL = "{{ url('api/admin') }}"; 
const BASE_URL = "{{ url('/') }}";
const CSRF_TOKEN = "{{ csrf_token() }}";

document.addEventListener('DOMContentLoaded', function () {
    console.log('DOM Content Loaded');

    // Modal Preview Thumbnail
    const modalThumbnailEl = document.getElementById('modalPreviewThumbnail');
    if (modalThumbnailEl) {
        const previewThumbnailModal = new bootstrap.Modal(modalThumbnailEl);
        const previewThumbnailImg = document.getElementById('previewThumbnailImg');

        document.querySelectorAll('.thumbnail-preview').forEach(img => {
            img.addEventListener('click', () => {
                const src = img.dataset.img;
                previewThumbnailImg.src = src;
                previewThumbnailModal.show();
            });
        });
    }

    // =======================
    // 🔹 FORM TAMBAH VIDEO
    // =======================
    const formTambah = document.getElementById('formTambahVideo');
    if (formTambah) {
        formTambah.addEventListener('submit', async function (e) {
            e.preventDefault();

            const thumbnail = this.querySelector('input[name="thumbnail"]').files[0];
            const video = this.querySelector('input[name="file_video"]').files[0];

            let errorMessages = [];

            if (thumbnail && thumbnail.size > 2 * 1024 * 1024) {
                errorMessages.push('Ukuran file thumbnail melebihi 2MB.');
            }

            if (!video) {
                errorMessages.push('File video wajib diunggah.');
            } else if (video.size > 50 * 1024 * 1024) {
                errorMessages.push('Ukuran file video melebihi 50MB.');
            }

            if (errorMessages.length > 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    html: errorMessages.join('<br>')
                });
                return;
            }

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            try {
                const response = await fetch("{{ route('admin.videos.store') }}", {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: formData
                });

                if (!response.ok) {
                    throw new Error('Gagal menyimpan video.');
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Video berhasil ditambahkan',
                    timer: 2000,
                    showConfirmButton: false
                });

                bootstrap.Modal.getInstance(document.getElementById('modalTambahVideo')).hide();
                this.reset();

                setTimeout(() => window.location.reload(), 2100);
            } catch (err) {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan saat menyimpan video.'
                });
            } finally {
                submitBtn.disabled = false;
            }
        });
    }

    // =======================
    // 🔹 FORM EDIT VIDEO
    // =======================
    const formEdit = document.getElementById('formEditVideo');
    if (formEdit) {
        formEdit.addEventListener('submit', async function (e) {
            e.preventDefault();

            const id = document.getElementById('edit_id_video').value;
            const thumbnail = this.querySelector('input[name="thumbnail"]').files[0];
            const video = this.querySelector('input[name="file_video"]').files[0];

            let errorMessages = [];

            if (thumbnail && thumbnail.size > 2 * 1024 * 1024) {
                errorMessages.push('Ukuran file thumbnail melebihi 2MB.');
            }

            if (video && video.size > 50 * 1024 * 1024) {
                errorMessages.push('Ukuran file video melebihi 50MB.');
            }

            if (errorMessages.length > 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Update',
                    html: errorMessages.join('<br>')
                });
                return;
            }

            const formData = new FormData(this);
            formData.append('_method', 'PATCH');

            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            try {
                const response = await fetch(`${BASE_URL}/admin/videos/${id}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: formData
                });

                if (!response.ok) {
                    throw new Error('Gagal update video.');
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Video berhasil diupdate',
                    timer: 2000,
                    showConfirmButton: false
                });

                bootstrap.Modal.getInstance(document.getElementById('modalEditVideo')).hide();
                this.reset();

                setTimeout(() => window.location.reload(), 2100);
            } catch (err) {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan saat mengupdate video.'
                });
            } finally {
                submitBtn.disabled = false;
            }
        });
    }

    // =======================
    // 🔹 ISI MODAL EDIT
    // =======================
    document.querySelectorAll('[data-bs-target="#modalEditVideo"]').forEach(button => {
    button.addEventListener('click', function () {
        const id = this.getAttribute('data-id');
        const judul = this.getAttribute('data-judul');
        const deskripsi = this.getAttribute('data-deskripsi');

        document.getElementById('edit_id_video').value = id;
        document.getElementById('edit_judul_video').value = judul;
        document.getElementById('edit_deskripsi_video').value = deskripsi;

        const form = document.getElementById('formEditVideo');
        form.setAttribute('data-id', id);
    });
});


    // =======================
    // 🔹 PREVIEW VIDEO MODAL
    // =======================
    const modalPreviewVideo = document.getElementById('modalPreviewVideo');
    if (modalPreviewVideo) {
        const previewVideoModal = new bootstrap.Modal(modalPreviewVideo);
        const previewVideo = document.getElementById('previewVideoPlayer');

        document.querySelectorAll('.btn-preview-video').forEach(btn => {
            btn.addEventListener('click', () => {
                const src = btn.dataset.src;
                previewVideo.querySelector('source').src = src;
                previewVideo.load();
                previewVideoModal.show();
            });
        });

        window.stopPreviewVideo = () => {
            previewVideo.pause();
            previewVideo.currentTime = 0;
        };
    }

    // =======================
    // 🔹 HAPUS VIDEO - FIXED VERSION
    // =======================
    document.body.addEventListener('click', function (e) {
        const target = e.target;
        if (target.classList.contains('btn-konfirmasi-hapus')) {
            const id = target.dataset.id;
            console.log('Delete button clicked for ID:', id);

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Video ini akan dihapus permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        // Gunakan URL yang benar
                        const deleteUrl = `${BASE_URL}/admin/videos/${id}`;
                        console.log('Delete URL:', deleteUrl);

                        const response = await fetch(deleteUrl, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        });

                        console.log('Response status:', response.status);
                        console.log('Response ok:', response.ok);

                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }

                        const data = await response.json();
                        console.log('Response data:', data);

                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Video berhasil dihapus',
                                timer: 2000,
                                showConfirmButton: false
                            });

                            setTimeout(() => window.location.reload(), 2100);
                        } else {
                            console.error('Gagal menghapus:', data);
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: data.message || 'Terjadi kesalahan saat menghapus video.'
                            });
                        }
                    } catch (err) {
                        console.error('Exception:', err);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan pada sistem: ' + err.message
                        });
                    }
                }
            });
        }
    });

    // =======================
    // 🔹 RESET FORM MODAL
    // =======================
    const modalTambah = document.getElementById('modalTambahVideo');
    if (modalTambah) {
        modalTambah.addEventListener('hidden.bs.modal', function () {
            modalTambah.querySelector('form').reset();
        });
    }

    const modalEdit = document.getElementById('modalEditVideo');
    if (modalEdit) {
        modalEdit.addEventListener('hidden.bs.modal', function () {
            const form = document.getElementById('formEditVideo');
            form.reset();
            form.removeAttribute('action');
        });
    }
});
</script>
@endpush