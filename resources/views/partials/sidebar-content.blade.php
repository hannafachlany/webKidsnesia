<ul class="nav flex-column" id="main-menu"
    style="height: 100vh; overflow-y: hidden; display: flex; flex-direction: column;">
<li class="text-center my-3">
    <img src="{{ asset('images/logo-kidsnesia.png') }}" class="img-fluid" alt="Logo Kidsnesia" style="max-width: 150px;" />
  </li>

  <!-- Dashboard -->
  <li>
    <a href="{{ route('admin.dashboard') }}" class="nav-link text-white d-flex align-items-center px-4 py-2">
      <i class="fa fa-dashboard fa-2x me-3"></i> 
      <span class="fs-6">Dashboard</span>
    </a>
  </li>

  <!-- Produk -->
  <li>
    <a href="{{ route('admin.produk') }}" class="nav-link text-white d-flex align-items-center px-4 py-2">
      <i class="fa fa-calendar fa-2x me-3"></i> 
      <span class="fs-6">Produk</span>
    </a>
  </li>

  <!-- Foto Kegiatan-->
  <li class="nav-item">
    <a href="{{ route('admin.foto-kegiatan.index') }}" class="nav-link text-white d-flex align-items-center px-4 py-2">
      <i class="fa fa-camera fa-2x me-3"></i>
      <span class="fs-6">Foto Kegiatan</span>
    </a>
  </li>

<!-- Video -->
  <li class="nav-item">
    <a href="{{ route('admin.videos.index') }} " class="nav-link text-white d-flex align-items-center px-4 py-2">
      <i class="fa fa-video fa-2x me-3"></i>
      <span class="fs-6">Video</span>
    </a>
  </li>

  <!-- Pembelian (Collapse Menu) -->
  <li>
    <a href="#submenuPembelian" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="submenuPembelian"
       class="nav-link text-white d-flex align-items-center px-4 py-2">
      <i class="fa fa-shopping-cart fa-2x me-3"></i> 
      <span class="fs-6">Pembelian</span>
      <i class="fa fa-chevron-down ms-auto"></i>
    </a>
    <ul class="collapse list-unstyled ps-4" id="submenuPembelian">
      <li>
        <a href="{{ route('admin.pembelian.event') }}" class="nav-link text-white py-1">Event</a>
      </li>
      <li>
        <a href="{{ route('admin.pembelian.merch') }}" class="nav-link text-white py-1">Merchandise</a>
      </li>
    </ul>
  </li>

  <!-- Pelanggan -->
  <li>
    <a href="{{ route('admin.pelanggan') }}" class="nav-link text-white d-flex align-items-center px-4 py-2">
      <i class="fa fa-users fa-2x me-3"></i> 
      <span class="fs-6">Pelanggan</span>
    </a>
  </li>

  <!-- Logout -->
  <li>
    <a href="#" class="nav-link text-white d-flex align-items-center px-4 py-2"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
      <i class="fa fa-sign-out fa-2x me-3"></i> 
      <span class="fs-6">Logout</span>
    </a>
    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
      @csrf
    </form>
  </li>
</ul>
