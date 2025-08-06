<div class="modal fade" id="modalPembayaranEvent" tabindex="-1" aria-labelledby="modalPembayaranEventLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalPembayaranEventLabel">Pembayaran Event</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p><strong>Nama Pelanggan:</strong> <span id="nama-pelanggan-bayar"></span></p>
        <p><strong>Bank:</strong> <span id="bank-bayar"></span></p>
        <p><strong>Tanggal Bayar:</strong> <span id="tanggal-bayar"></span></p>
        <div class="mb-3">
          <label class="form-label">Bukti Bayar:</label><br>
          <img id="bukti-bayar-img" src="" alt="Bukti Bayar" class="img-fluid rounded border mb-2"
              style="max-height: 250px; cursor: pointer;" onclick="previewGambar()">
          <p class="text-muted small mb-0" id="bukti-bayar-url"></p>
        </div>
        <div class="mb-3">
          <label for="status-pembayaran" class="form-label">Status Pembayaran</label>
          <select class="form-select" id="status-pembayaran">
            <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
            <option value="Berhasil">Berhasil</option>
            <option value="Gagal">Gagal</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button onclick="updateStatusPembayaran()" class="btn btn-success">Update Status</button>
      </div>
    </div>
  </div>
</div>
<!-- Modal Preview Gambar Bukti Bayar -->
<div class="modal fade" id="modalPreviewGambar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark border-0">
      <div class="modal-body text-center p-2">
        <img id="preview-img" src="" class="img-fluid rounded" alt="Preview Bukti Bayar">
      </div>
    </div>
  </div>
</div>

