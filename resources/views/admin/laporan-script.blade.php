<script>
// Variabel global untuk menyimpan tanggal yang dipilih, supaya bisa digunakan saat cetak
let tglmGlobal = '';
let tglsGlobal = '';

// Fungsi utama untuk ambil data laporan dari API
function loadLaporan() {
  const tglm = document.getElementById('tglm').value; // Ambil tanggal mulai dari input
  const tgls = document.getElementById('tgls').value; // Ambil tanggal selesai dari input

  if (!tglm || !tgls) {
    alert('Isi kedua tanggal terlebih dahulu.');
    return;
  }

  // Simpan ke variabel global agar bisa dipakai nanti saat cetak
  tglmGlobal = tglm;
  tglsGlobal = tgls;

  // Ambil base API URL dari <meta> tag di head
  const apiBase = document.querySelector('meta[name="api-url"]').content;
  const finalUrl = `${apiBase}/admin/dashboard/laporan?tglm=${tglm}&tgls=${tgls}`; // Bangun URL lengkap

  // Ambil data dari API
  fetch(finalUrl)
    .then(res => res.json())
    .then(res => {
      if (!res.error) {
        renderAllTables(res.data); // Tampilkan ke UI jika sukses
      } else {
        alert(res.message); // Tampilkan pesan error
      }
    })
    .catch(err => {
      console.error('FETCH ERROR:', err);
      alert("Gagal mengambil data."); // Jika gagal fetch
    });
}

// Fungsi untuk menampilkan semua tabel laporan (event, merch, membership)
function renderAllTables(data) {
  const wrapper = document.getElementById('laporanWrapper');
  wrapper.innerHTML = ''; // Kosongkan dulu isinya agar tidak dobel saat reload

  // Tambahkan setiap tabel secara terpisah
  wrapper.appendChild(renderTable('Laporan Event', data.event, ['Nama Pelanggan', 'Tanggal Pembelian', 'Total', 'Status'], 'eventTable'));
  wrapper.appendChild(renderTable('Laporan Merchandise', data.merchandise, ['Nama Pelanggan', 'Tanggal Pembelian', 'Total', 'Status'], 'merchTable'));
  wrapper.appendChild(renderTable('Laporan Membership', data.membership, ['Nama Pelanggan', 'Waktu Transfer', 'Jumlah Transfer', 'Status'], 'memberTable'));
}

// Fungsi untuk render satu tabel laporan
function renderTable(title, data, headers, tableId) {
  let total = 0; // Untuk akumulasi total rupiah
  let rows = '';

  data.forEach((item, i) => {
    const values = Object.values(item); // Ambil nilai dari object (td)
    const row = values.map(v => `<td>${v}</td>`).join(''); // Buat baris <td>
    rows += `<tr><td>${i + 1}</td>${row}</tr>`; // Tambahkan ke <tr>
    total += Number(values[2]); // Hitung total dari kolom ke-3 (Total)
  });

  // Return HTML <div> berisi <table>
  return htmlToElement(`
    <div class="col-lg-4 col-12">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>${title}</strong>
          <button class="btn btn-sm btn-outline-secondary" onclick="printTable('${tableId}')">Print</button>
        </div>
        <div class="card-body table-responsive">
          <table class="table table-bordered" id="${tableId}">
            <thead><tr><th>No</th>${headers.map(h => `<th>${h}</th>`).join('')}</tr></thead>
            <tbody>${rows}</tbody>
            <tfoot>
              <tr><th colspan="${headers.length}">Total</th><th>Rp ${total.toLocaleString()}</th></tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  `);
}

// Fungsi untuk mencetak tabel laporan tertentu ke tab baru
function printTable(tableId) {
  const table = document.getElementById(tableId).outerHTML; // Ambil HTML tabel
  let rawTitle = tableId.replace('Table', '').replace(/([A-Z])/g, ' $1').trim(); // Format nama tabel

  // Ubah ke bentuk kapital tiap kata
  const title = rawTitle
    .split(' ')
    .map(word => word.charAt(0).toUpperCase() + word.slice(1))
    .join(' ');

  // Buat tab baru untuk print
  const win = window.open('', '_blank');
  win.document.write(`
    <html>
    <head>
      <title>Laporan Pembelian ${title} pada ${tglmGlobal} sampai ${tglsGlobal}</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
      <style>
        body {
          font-family: 'Poppins', sans-serif;
          margin: 40px;
          color: #333;
        }
        h3 {
          text-align: center;
          margin-bottom: 30px;
        }
        table {
          font-size: 14px;
        }
        th {
          background-color: #f0f4f8;
          font-weight: 600;
        }
        tfoot th {
          background-color: #e2eefc;
          font-weight: bold;
        }
      </style>
    </head>
    <body>
      <h3>Laporan Pembelian ${title}<br><small>Periode: ${tglmGlobal} sampai ${tglsGlobal}</small></h3>
      <div class="table-responsive">
        ${table}
      </div>
    </body>
    </html>
  `);
  win.document.close(); // Tutup dokumen HTML
  win.print(); // Trigger print
}

// Utility: ubah string HTML jadi DOM element
function htmlToElement(html) {
  const template = document.createElement('template');
  template.innerHTML = html.trim();
  return template.content.firstChild;
}

// Saat halaman siap, setup tombol
document.addEventListener('DOMContentLoaded', function () {
  document.getElementById('btnLihatLaporan').addEventListener('click', function (e) {
    e.preventDefault();
    loadLaporan(); // Panggil load data saat tombol diklik
  });
});
</script>
