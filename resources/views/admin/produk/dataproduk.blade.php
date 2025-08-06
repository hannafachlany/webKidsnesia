@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center my-3">
        <h2>Data Produk</h2>
        <form action="{{ route('admin.produk') }}" method="GET" class="d-flex align-items-center gap-2" role="search">
            <input type="text" name="search" class="form-control" placeholder="Cari Event/Merchandise..." value="{{ request('search') }}">
            <button class="btn btn-outline-primary" type="submit">Cari</button>
            
            @if(request()->has('search') && request('search') != '')
                <a href="{{ route('admin.produk', ['page_event' => 1, 'page_merch' => 1]) }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalPilihKategori">
        + Tambah Data Produk
    </button>

    {{-- Event Table --}}
    <h4>Event</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Foto</th>
                    <th>Harga Tiket</th>
                    <th>Jadwal</th>
                    <th>Kuota</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php
  $no = ($pageEvent - 1) * 5 + 1;
@endphp
@forelse ($events as $event)
    @php
        // Gabungkan tanggal + jam agar bisa di-parse dengan benar
        $tanggalGabung = \Carbon\Carbon::createFromFormat('d-m-Y H:i', $event['tanggalEvent'] . ' ' . $event['jadwalEvent']);
            @endphp
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $event['namaEvent'] }}</td>
                <td>{{ $event['deskripsiEvent'] }}</td>
                <td>
                    <img src="{{ $event['fotoEvent'] }}" alt="foto" width="80" class="preview-img" data-img="{{ $event['fotoEvent'] }}">
                </td>
                <td>{{ $event['hargaEvent'] }}</td>
                <td>{{ $tanggalGabung->format('d-m-Y H:i') }}</td>
                <td>{{ $event['kuota'] }}</td>
                <td>
                    <button class="btn btn-warning btn-sm btn-edit-event"
                        data-id="{{ $event['idEvent'] }}"
                        data-nama="{{ $event['namaEvent'] }}"
                        data-deskripsi="{{ $event['deskripsiEvent'] }}"
                        data-jadwal="{{ $tanggalGabung->format('Y-m-d\TH:i') }}"
                        data-kuota="{{ $event['kuota'] }}"
                        data-harga="{{ $event['hargaEvent'] }}"
                        data-bs-toggle="modal" data-bs-target="#modalEditEvent">Edit</button>
                    <button class="btn btn-danger btn-sm btn-delete-event" data-id="{{ $event['idEvent'] }}">Hapus</button>
                </td>
            </tr>
        @empty
            <tr><td colspan="8">Tidak ada data event.</td></tr>
        @endforelse

            </tbody>
        </table>
    </div>

    {{-- Pagination Event --}}
    <nav class="d-flex justify-content-center my-3">
        <ul class="pagination">
            @if ($pageEvent > 1)
                <li class="page-item">
                    <a class="page-link" href="{{ route('admin.produk', ['page_event' => $pageEvent - 1, 'page_merch' => $pageMerch, 'search' => request('search')]) }}">&laquo;</a>
                </li>
            @endif
            @for ($i = 1; $i <= $totalPagesEvent; $i++)
                <li class="page-item {{ $i == $pageEvent ? 'active' : '' }}">
                    <a class="page-link" href="{{ route('admin.produk', ['page_event' => $i, 'page_merch' => $pageMerch, 'search' => request('search')]) }}">{{ $i }}</a>
                </li>
            @endfor
            @if ($pageEvent < $totalPagesEvent)
                <li class="page-item">
                    <a class="page-link" href="{{ route('admin.produk', ['page_event' => $pageEvent + 1, 'page_merch' => $pageMerch, 'search' => request('search')]) }}">&raquo;</a>
                </li>
            @endif
        </ul>
    </nav>

    {{-- Merchandise Table --}}
    <h4>Merchandise</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Foto</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = ($pageMerch - 1) * 5 + 1; @endphp
                @forelse ($merches as $merch)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $merch['namaMerchandise'] ?? '-' }}</td>
                        <td>{{ $merch['deskripsiMerchandise'] ?? '-' }}</td>
                        <td>Rp {{ number_format($merch['hargaMerchandise'], 0, ',', '.') }}</td>
                        <td>
                            <img src="{{ $merch['fotoMerchandise'] }}" alt="foto" width="80" class="preview-img" data-img="{{ $merch['fotoMerchandise'] }}">
                        </td>
                        <td>{{ $merch['stok'] }}</td>
                        <td>
                            <button class="btn btn-warning btn-sm btn-edit-merch"
                                data-id="{{ $merch['idMerchandise'] }}"
                                data-nama="{{ $merch['namaMerchandise'] }}"
                                data-deskripsi="{{ $merch['deskripsiMerchandise'] }}"
                                data-harga="{{ $merch['hargaMerchandise'] }}"
                                data-stok="{{ $merch['stok'] }}"
                                data-bs-toggle="modal" data-bs-target="#modalEditMerch">Edit</button>
                            <button class="btn btn-danger btn-sm btn-delete-merch" data-id="{{ $merch['idMerchandise'] }}">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Tidak ada data merchandise.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Merchandise --}}
    <nav class="d-flex justify-content-center my-3">
        <ul class="pagination">
            @if ($pageMerch > 1)
                <li class="page-item">
                    <a class="page-link" href="{{ route('admin.produk', ['page_merch' => $pageMerch - 1, 'page_event' => $pageEvent, 'search' => request('search')]) }}">&laquo;</a>
                </li>
            @endif
            @for ($i = 1; $i <= $totalPagesMerch; $i++)
                <li class="page-item {{ $i == $pageMerch ? 'active' : '' }}">
                    <a class="page-link" href="{{ route('admin.produk', ['page_merch' => $i, 'page_event' => $pageEvent, 'search' => request('search')]) }}">{{ $i }}</a>
                </li>
            @endfor
            @if ($pageMerch < $totalPagesMerch)
                <li class="page-item">
                    <a class="page-link" href="{{ route('admin.produk', ['page_merch' => $pageMerch + 1, 'page_event' => $pageEvent, 'search' => request('search')]) }}">&raquo;</a>
                </li>
            @endif
        </ul>
    </nav>
</div>


{{-- Include Modal --}}
@include('admin.produk.modal_tambah_event')
@include('admin.produk.modal_tambah_merchandise')
@include('admin.produk.modal_edit_event')
@include('admin.produk.modal_edit_merchandise')
@include('admin.produk.modal_preview')

{{-- Modal Pilih Kategori --}}
<div class="modal fade" id="modalPilihKategori" tabindex="-1" aria-labelledby="modalPilihKategoriLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Pilih Kategori Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center">
                <button type="button" class="btn btn-primary me-2" id="btnPilihEvent">Event</button>
                <button type="button" class="btn btn-secondary" id="btnPilihMerch">Merchandise</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table-responsive {
        overflow-x: auto;
    }
    .table {
        min-width: 900px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@include('admin.produk.scripts')

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modalPilihKategoriEl = document.getElementById('modalPilihKategori');
    const modalPilihKategori = new bootstrap.Modal(modalPilihKategoriEl);
    let nextModalToShow = null;

    function removeBackdrop() {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(bd => bd.remove());
        document.body.classList.remove('modal-open');
        document.body.style = ""; // jaga-jaga
    }

    document.getElementById('btnPilihEvent')?.addEventListener('click', () => {
        nextModalToShow = 'modalTambahEvent';
        bootstrap.Modal.getInstance(modalPilihKategoriEl)?.hide();
        // ❌ Hapus removeBackdrop dari sini
    });

    document.getElementById('btnPilihMerch')?.addEventListener('click', () => {
        nextModalToShow = 'modalTambahMerchandise';
        bootstrap.Modal.getInstance(modalPilihKategoriEl)?.hide();
        // ❌ Hapus removeBackdrop dari sini
    });

    modalPilihKategoriEl.addEventListener('hidden.bs.modal', () => {
        removeBackdrop(); // ✅ Di sini yang paling aman

        if (nextModalToShow) {
            const modalElement = document.getElementById(nextModalToShow);
            if (modalElement) {
                const modalToShow = new bootstrap.Modal(modalElement);
                modalToShow.show();
            }
            nextModalToShow = null;
        }
    });
    // Saat modal Tambah Event ditutup
// Saat modal Tambah Event ditutup
document.getElementById('modalTambahEvent')?.addEventListener('hidden.bs.modal', () => {
    removeBackdrop();
    // ✅ Beri delay untuk memastikan modal benar-benar hilang
    setTimeout(() => {
        const modal = new bootstrap.Modal(document.getElementById('modalPilihKategori'));
        modal.show();
    }, 200); // cukup 200ms, bisa disesuaikan
});

// Saat modal Tambah Merchandise ditutup
document.getElementById('modalTambahMerchandise')?.addEventListener('hidden.bs.modal', () => {
    removeBackdrop();
    setTimeout(() => {
        const modal = new bootstrap.Modal(document.getElementById('modalPilihKategori'));
        modal.show();
    }, 200);
});


});


</script>


@if (session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: @json(session('success')),
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif

@if (session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: @json(session('error')),
});
</script>
@endif
@endpush
