<!-- Navbar Admin -->
<nav class="navbar navbar-expand-lg navbar-light" style="background-color: #8FC2EC; height: 70px; position: fixed; top: 0; left: 0; width: 100%; z-index: 1030;">
  <div class="container-fluid d-flex align-items-center px-3" style="height: 70px;">
    
    <!-- Tombol burger (muncul di mobile untuk toggle sidebar) -->
    <button class="btn btn-link text-white d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar">
      <i class="fa fa-bars fa-2x"></i>
    </button>

    <!-- Kanan navbar: salam admin + notifikasi -->
    <div class="ms-auto text-white d-flex align-items-center gap-3 position-relative">
      <h4 class="mb-0">Halo, {{ session('admin.nama', 'Admin') }}!</h4>

      <!-- Tombol ikon notifikasi -->
      <div id="notifikasiEventDekat" class="position-relative">
        <button class="btn text-white position-relative" type="button" title="Notifikasi event">
          <i class="fa fa-bell fa-lg"></i>
          <!-- Badge jumlah notifikasi -->
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="jumlahEventDekat">0</span>
        </button>

        <!-- Bubble (popup) notifikasi -->
        <div class="notification-bubble d-none" id="bubbleNotifikasi">
          <div class="arrow-up"></div>
          <div id="isiBubbleNotifikasi">Memuat notifikasi...</div>
        </div>
      </div>
    </div>
  </div>
</nav>

<!-- CSS untuk bubble notifikasi -->
<style>
.notification-bubble {
  position: absolute;
  top: 60px;
  right: 0;
  width: 300px;
  background-color: #ffffff;
  border: 1px solid #ccc;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  z-index: 1050;
  padding: 10px;
}

.notification-bubble .arrow-up {
  position: absolute;
  top: -10px;
  right: 15px;
  width: 0;
  height: 0;
  border-left: 10px solid transparent;
  border-right: 10px solid transparent;
  border-bottom: 10px solid #ffffff;
}

.notification-item {
  font-size: 14px;
  padding: 6px 8px;
  border-bottom: 1px solid #eee;
}

.notification-item:last-child {
  border-bottom: none;
}

.notification-item a {
  text-decoration: none;
  color: #333;
}

.notification-item a:hover {
  text-decoration: underline;
}
</style>

<!-- Bootstrap bundle (diperlukan untuk offcanvas & dropdown) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script untuk notifikasi event yang dekat -->
<script>
document.addEventListener('DOMContentLoaded', async () => {
  const jumlahBadge = document.getElementById('jumlahEventDekat');
  const bubble = document.getElementById('bubbleNotifikasi');
  const isiBubble = document.getElementById('isiBubbleNotifikasi');
  const tombolBel = document.querySelector('#notifikasiEventDekat button');

  // Saat ikon bel diklik, toggle tampilan bubble
  tombolBel.addEventListener('click', () => {
    bubble.classList.toggle('d-none');
  });

  try {
    // Ambil data event dari API admin
    const res = await fetch("http://localhost:8000/api/admin/event"); // Ganti jika endpoint berbeda
    const data = await res.json();
    const listEvent = data.listEvent || [];

    const today = new Date();
    today.setHours(0, 0, 0, 0); // Reset waktu agar perbandingan tanggal lebih akurat

    const eventDekat = [];

    //mengambil evnt yang memenuhi kategori
    listEvent.forEach(evt => {
      if (!evt.tanggalEvent) return;

      const [dd, mm, yyyy] = evt.tanggalEvent.split("-");
      const eventDate = new Date(`${yyyy}-${mm}-${dd}T00:00:00`);
      const selisihHari = (eventDate - today) / (1000 * 60 * 60 * 24); // Selisih hari

      // Tentukan pesan notifikasi
      let message = null;
      if (selisihHari === 1) {
        message = `Event '${evt.namaEvent}' akan segera berakhir!`;
      } else if (selisihHari === 0) {
        message = `Event '${evt.namaEvent}' sedang berlangsung hari ini!`;
      } else if (selisihHari < 0) {
        message = `Event '${evt.namaEvent}' sudah melewati tanggal pelaksanaan!`;
      }

      // Tambahkan ke daftar notifikasi jika relevan
      if (message) {
        eventDekat.push({ message });
      }
    });

    // Tampilkan notifikasi
    if (eventDekat.length > 0) {
      jumlahBadge.innerText = eventDekat.length;
      isiBubble.innerHTML = '';

      // Buat item notifikasi satu per satu
      eventDekat.forEach(evt => {
        const div = document.createElement('div');
        div.className = 'notification-item';
        div.innerHTML = `<a href="{{ route('admin.produk') }}">🔔 ${evt.message}</a>`;
        isiBubble.appendChild(div);
      });

    } else {
      // Tidak ada notifikasi
      isiBubble.innerHTML = `<div class="notification-item text-muted">Tidak ada notifikasi</div>`;
      jumlahBadge.classList.add('d-none');
    }

  } catch (error) {
    // Jika gagal fetch
    console.error("Gagal memuat notifikasi event:", error);
    isiBubble.innerHTML = `<div class="notification-item text-danger">Gagal memuat notifikasi</div>`;
  }
});
</script>
