<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Dashboard</title>

  {{-- Menyimpan URL API dari variabel environment --}}
  <meta name="api-url" content="{{ env('API_URL') }}">

  {{-- Bootstrap CSS --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  {{-- Font Awesome untuk ikon --}}
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

  {{-- Google Fonts: Poppins (diletakkan di bawah agar override font default Bootstrap) --}}
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

  <style>
    /* Mengatur font global dan background dasar halaman */
    html, body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #e9ecef; /* Abu-abu terang */
      height: 100%;
    }

    /* Main content: jarak atas & padding */
    main.main-content {
      padding-top: 90px; /* Menghindari tertutup navbar */
      padding-left: 1rem;
      padding-right: 1rem;
      min-height: calc(100vh - 90px); /* Full height minus navbar */
    }

    /* Jika layar lebar, beri margin kiri agar tidak tertutup sidebar */
    @media (min-width: 992px) {
      main.main-content {
        margin-left: 280px;
      }
    }

    /* Kontainer putih utama dalam halaman */
    main.main-content .wrapper {
      background-color: #fff;
      padding: 20px;
      min-height: 100%;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
      border-radius: 6px;
    }
  </style>

  {{-- CSRF token untuk keamanan AJAX --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- SweetAlert2 untuk notifikasi --}}
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

  {{-- Bootstrap Bundle JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  {{-- Navbar admin (import dari partials) --}}
  @include('partials.navbar')

  {{-- Sidebar admin (import dari partials) --}}
  @include('partials.sidebar')

  {{-- Area konten utama --}}
  <main class="main-content">
    <div class="wrapper">
      {{-- Tempat meletakkan konten dari setiap halaman --}}
      @yield('content')
    </div>
  </main>

  {{-- Script tambahan dari masing-masing halaman --}}
  @yield('scripts')

  {{-- Bootstrap JS ulang (bisa dihapus jika sudah dimuat di atas) --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  {{-- Stack tambahan JS dinamis --}}
  @stack('scripts')
</body>
</html>
