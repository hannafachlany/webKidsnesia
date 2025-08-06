<!-- Modal Tambah Event -->
<div class="modal fade" id="modalTambahEvent" tabindex="-1" aria-labelledby="modalTambahEventLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
    <form action="{{ route('produk.event.store') }}" method="POST" enctype="multipart/form-data" id="formTambahEvent">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahEventLabel">Tambah Event</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Nama Event</label>
            <input type="text" name="nama_event" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Harga Event</label>
            <input type="number" name="harga_event" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Jadwal Event</label>
            <input type="datetime-local" name="jadwal_event" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Foto Event</label>
            <input type="file" name="foto_event" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Deskripsi Event</label>
            <textarea name="deskripsi_event" class="form-control" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label>Kuota</label>
            <input type="number" name="kuota" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>
