<!-- Sidebar Offcanvas untuk layar kecil -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="offcanvasSidebar"
     aria-labelledby="offcanvasSidebarLabel"
     style="width: 280px;" data-bs-backdrop="true" data-bs-scroll="false">
  <div class="offcanvas-header" style="background-color: #8FC2EC;">
    <h5 class="offcanvas-title text-white" id="offcanvasSidebarLabel">Menu Admin</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body p-0 sidebar-custom no-scroll">
    @include('partials.sidebar-content')
  </div>
</div>

<!-- Sidebar permanen untuk layar besar -->
<div class="d-none d-lg-block sidebar-custom no-scroll" style="width: 280px; position: fixed; top: 70px; bottom: 0; left: 0;">
  @include('partials.sidebar-content')
</div>

<style>
  .sidebar-custom {
    background-color: #8FC2EC;
  }

  .sidebar-custom img {
    max-width: 150px;
    margin: 1rem auto;
    display: block;
  }

  #main-menu {
    padding-left: 0;
    margin-bottom: 0;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
  }

  #main-menu li a,
  .logout-button {
    color: white;
    display: flex;
    align-items: center;
    padding: 12px 30px;
    text-decoration: none;
    transition: background-color 0.3s ease;
    font-size: 16px;
    font-family: 'Poppins', sans-serif;
  }

  #main-menu li a i,
  .logout-button i {
    margin-right: 12px;
    min-width: 40px;
    text-align: center;
    font-size: 20px;
  }

  #main-menu li a:hover,
  .logout-button:hover {
    background-color: #A1D1FF;
    color: white;
  }

  .logout-button {
    background: none;
    border: none;
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
  }

  /* Hilangkan scroll di sidebar permanen dan offcanvas */
  .no-scroll {
    overflow: hidden !important;
  }
</style>

<!-- Tambahkan Script Ini di Bawah (setelah style) -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const offcanvasEl = document.getElementById('offcanvasSidebar');
    const bsOffcanvas = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);

    // Fallback: jika ada backdrop diklik (jarang diperlukan, tapi aman ditambahkan)
    document.addEventListener('click', function (e) {
      const backdrop = document.querySelector('.offcanvas-backdrop');
      if (backdrop && e.target === backdrop && offcanvasEl.classList.contains('show')) {
        bsOffcanvas.hide();
      }
    });
  });
</script>
