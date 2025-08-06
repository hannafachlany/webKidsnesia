<div class="modal fade" id="modalEditVideo" tabindex="-1" aria-labelledby="modalEditVideoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formEditVideo" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <input type="hidden" name="id_video" id="edit_id_video">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditVideoLabel">Edit Video</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Judul Video</label>
            <input type="text" class="form-control" name="judul_video" id="edit_judul_video" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea class="form-control" name="deskripsi_video" id="edit_deskripsi_video" rows="3"></textarea>
          </div>
          <div class="mb-3">
              <label class="form-label">Thumbnail Baru (jika ingin mengganti)</label>
              <input type="file" class="form-control" name="thumbnail" accept="image/*">
          </div>
          <div class="mb-3">
            <label class="form-label">File Video (jika ingin mengganti)</label>
            <input type="file" class="form-control" name="file_video" accept="video/*">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>
