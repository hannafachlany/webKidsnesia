<!-- Modal Edit Foto Kegiatan -->
<div class="modal fade" id="modalEditFoto" tabindex="-1" aria-labelledby="modalEditFotoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditFoto" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PATCH')
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Foto Kegiatan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_detail_event" id="edit_id_detail_event">

          <div class="mb-3">
            <label for="edit_id_event" class="form-label">Pilih Event</label>
            <select class="form-select" name="id_event" id="edit_id_event" required>
              <option value="">-- Pilih Event --</option>
              @foreach ($eventList as $event)
                <option value="{{ $event['idEvent'] }}">{{ $event['namaEvent'] }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label for="edit_foto_kegiatan" class="form-label">Foto Kegiatan Baru (Opsional)</label>
            <input class="form-control" type="file" name="foto_kegiatan" id="edit_foto_kegiatan" accept="image/*">
          </div>

          <div class="mb-3">
            <label class="form-label">Foto Sekarang:</label><br>
            <img src="" id="current_foto" width="100" alt="Foto Sekarang">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>
