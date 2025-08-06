<!-- Modal Tambah Merchandise -->
<div class="modal fade" id="modalTambahMerchandise" tabindex="-1" aria-labelledby="modalTambahMerchLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
    <form action="{{ route('produk.merch.store') }}" method="POST" enctype="multipart/form-data" form id="formTambahMerch">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahMerchLabel">Tambah Merchandise</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Nama Merchandise</label>
            <input type="text" name="nama_merchandise" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Harga Merchandise</label>
            <input type="number" name="harga_merchandise" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Deskripsi Merchandise</label>
            <textarea name="deskripsi_merchandise" class="form-control" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Foto Merchandise</label>
            <input type="file" name="foto_merchandise" class="form-control" required>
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
