<div class="modal fade" id="modalTambahVideo" tabindex="-1" aria-labelledby="modalTambahVideoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formTambahVideo" method="POST" enctype="multipart/form-data">  
      @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahVideoLabel">Tambah Video</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="judul_video" class="form-label">Judul Video</label>
            <input type="text" class="form-control" name="judul_video" required>
          </div>
          <div class="mb-3">
            <label for="deskripsi_video" class="form-label">Deskripsi</label>
            <textarea class="form-control" name="deskripsi_video" rows="3"></textarea>
          </div>
          <div class="mb-3">
              <label for="thumbnail" class="form-label">Thumbnail (opsional)</label>
              <input type="file" class="form-control" name="thumbnail" accept="image/*"id="thumbnail">
          </div>
          <div class="mb-3">
            <label for="file_video" class="form-label">File Video</label>
            <input type="file" class="form-control" name="file_video" accept="video/*" id="file_video" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>
