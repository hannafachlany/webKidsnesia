<h4>Laporan Transaksi</h4>

<!-- Form Filter -->
<form class="row g-3 mb-4" id="formFilter" onsubmit="return false;">
  <div class="col-md-4">
    <label>Tanggal Mulai</label>
    <input type="date" id="tglm" class="form-control" required>
  </div>
  <div class="col-md-4">
    <label>Tanggal Selesai</label>
    <input type="date" id="tgls" class="form-control" required>
  </div>
  <div class="col-md-4 d-flex align-items-end">
    <button type="submit" class="btn btn-primary w-100" id="btnLihatLaporan">
      Lihat Laporan
    </button>
  </div>
</form>

<!-- Tempat render laporan -->
<div class="row gy-4" id="laporanWrapper"></div>
