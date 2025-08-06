<!-- Modal Tambah Foto Kegiatan -->
<div class="modal fade" id="modalTambahFoto" tabindex="-1" aria-labelledby="modalTambahFotoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formTambahFoto" action="{{ route('admin.foto-kegiatan.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahFotoLabel">Tambah Foto Kegiatan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="id_event" class="form-label">Pilih Event</label>
            <select class="form-select" name="id_event" id="id_event" required>
              <option value="">-- Pilih Event --</option>

              @if (is_array($eventList) && count($eventList) > 0)
                @foreach ($eventList as $event)
                  <option value="{{ $event['idEvent'] }}">{{ $event['namaEvent'] }}</option>
                @endforeach
              @else
                <option disabled>Tidak ada event tersedia</option>
              @endif

            </select>
          </div>
          <div class="mb-3">
            <label for="foto_kegiatan" class="form-label">Foto Kegiatan</label>
            <input type="file" name="foto_kegiatan" id="foto_kegiatan" class="form-control" accept="image/*" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>
