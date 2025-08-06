<!-- Modal Pembayaran -->
<div class="modal fade" id="modalPembayaranMembership" tabindex="-1">
    <div class="modal-dialog">
        <form id="formUpdateMembership" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Status Pembayaran Membership</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Nama:</strong> <span id="namaPelanggan"></span></p>
                    <p><strong>Bank Pengirim:</strong> <span id="bankPengirim"></span></p>
                    <p><strong>Jumlah Transfer:</strong> <span id="jumlahTransfer"></span></p>
                    <div class="mb-2">
                        <strong>Bukti Transfer:</strong><br>
                        <div id="buktiTransferContainer" style="display: none;">
                            <img id="buktiTransferImage" onclick="previewGambar()" src=""
                                class="img-fluid border rounded"
                                style="max-height: 250px; cursor: pointer;" alt="Bukti Transfer">
                        </div>
                        <div id="buktiTransferKosong" class="text-muted" style="display: none;">
                            Belum upload bukti bayar
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <label for="status_pembayaran">Status Pembayaran:</label>
                        <select id="status_pembayaran" name="status_pembayaran" class="form-select">
                            <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                            <option value="Berhasil">Berhasil</option>
                            <option value="Gagal">Gagal</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="btnUpdateMembership">>Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Preview Gambar -->
<div class="modal fade" id="modalPreviewGambar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img id="preview-img" src="" class="img-fluid" alt="Preview Bukti Transfer">
            </div>
        </div>
    </div>
</div>
