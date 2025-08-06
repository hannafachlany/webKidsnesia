<!-- Modal Edit Event -->
<div class="modal fade" id="modalEditEvent" tabindex="-1" aria-labelledby="modalEditEventLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form enctype="multipart/form-data" id="formEditEvent">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditEventLabel">Edit Event</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <input type="hidden" name="id_event" id="editIdEvent">

          <div class="mb-3">
            <label for="editNamaEvent" class="form-label">Nama Event</label>
            <input type="text" name="nama_event" id="editNamaEvent" class="form-control" required placeholder="Masukkan nama event">
          </div>
          <div class="mb-3">
            <label for="editDeskripsiEvent" class="form-label">Deskripsi</label>
            <textarea name="deskripsi_event" id="editDeskripsiEvent" class="form-control" rows="3" required placeholder="Masukkan deskripsi event"></textarea>
          </div>
          <div class="mb-3">
            <label for="editJadwalEvent" class="form-label">Jadwal Event</label>
            <input type="datetime-local" name="jadwal_event" id="editJadwalEvent" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="editKuota" class="form-label">Kuota</label>
            <input type="number" name="kuota" id="editKuota" class="form-control" min="0" required placeholder="Jumlah kuota">
          </div>
          <div class="mb-3">
            <label for="editHargaEvent" class="form-label">Harga</label>
            <input type="number" name="harga_event" id="editHargaEvent" class="form-control" min="0" required placeholder="Harga event (Rp)">
          </div>
          <div class="mb-3">
            <label for="editFotoEvent" class="form-label">Foto Event (Kosongkan jika tidak ingin ganti)</label>
            <input type="file" name="foto_event" id="editFotoEvent" class="form-control" accept="image/*">
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </div>
    </form>
  </div>
</div>
