<div class="modal fade" id="modalEditMerch" tabindex="-1" aria-labelledby="modalEditMerchLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditMerch" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditMerchLabel">Edit Merchandise</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <input type="hidden" name="id_merchandise" id="editIdMerch">

          <div class="mb-3">
            <label for="editNamaMerch" class="form-label">Nama Merchandise</label>
            <input type="text" name="nama_merchandise" id="editNamaMerch" class="form-control" required placeholder="Masukkan nama merchandise">
          </div>
          <div class="mb-3">
            <label for="editDeskripsiMerch" class="form-label">Deskripsi</label>
            <textarea name="deskripsi_merchandise" id="editDeskripsiMerch" class="form-control" rows="3" required placeholder="Masukkan deskripsi merchandise"></textarea>
          </div>
          <div class="mb-3">
            <label for="editHargaMerch" class="form-label">Harga</label>
            <input type="number" name="harga_merchandise" id="editHargaMerch" class="form-control" min="0" required placeholder="Harga merchandise (Rp)">
          </div>
          <div class="mb-3">
            <label for="editStok" class="form-label">Stok</label>
            <input type="number" name="stok" id="editStok" class="form-control" min="0" required placeholder="Jumlah stok">
          </div>
          <div class="mb-3">
            <label for="editFotoMerch" class="form-label">Foto Merchandise (Kosongkan jika tidak ingin ganti)</label>
            <input type="file" name="foto_merchandise" id="editFotoMerch" class="form-control" accept="image/*">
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
