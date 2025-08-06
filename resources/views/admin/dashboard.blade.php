@extends('layouts.admin')

@section('content')
<style>
  .card-stat {
    border: 1px solid #ddd;
    border-left: 5px solid;
    border-radius: 8px;
    padding: 16px;
    background-color: #ffffff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    transition: 0.2s ease-in-out;
    height: 100%;
  }

  .card-stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }

  .card-stat .icon {
    font-size: 20px;
    margin-bottom: 4px;
    display: inline-block;
  }

  .card-stat h6 {
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 8px;
  }

  .card-stat .number {
    font-size: 1.5rem;
    font-weight: bold;
    margin-bottom: 4px;
  }

  .text-muted-sm {
    font-size: 0.85rem;
    color: #666;
  }

  .border-primary   { border-color: #2f80ed !important; }
  .border-danger    { border-color: #eb5757 !important; }
  .border-info      { border-color: #56ccf2 !important; }
  .border-success   { border-color: #27ae60 !important; }

  .bg-light-primary { background-color: #eaf3ff; }
  .bg-light-danger  { background-color: #fdeaea; }
  .bg-light-info    { background-color: #eaf9fd; }
  .bg-light-success { background-color: #e9f9ee; }
</style>

<div class="container-fluid py-4">
  <div class="row g-3">
    <!-- Total Pengguna -->
    <div class="col-lg-3 col-md-6 col-12">
      <div class="card-stat border-info bg-light-info">
        <div class="icon text-info"><i class="fa fa-user-friends"></i> Total Pengguna</div>
        <h6>Total Pengguna</h6>
        <div class="number">{{ $jumlahPelanggan }}</div>
        <div class="text-muted-sm">Pengguna telah mendaftar.</div>
      </div>
    </div>

    <!-- Pembayaran Tiket -->
    <div class="col-lg-3 col-md-6 col-12">
      <div class="card-stat border-primary bg-light-primary">
        <div class="icon text-primary"><i class="fa fa-ticket-alt"></i> Pembayaran Tiket</div>
        <h6>Jumlah Pembayaran Tiket</h6>
        <div class="number">{{ $jumlahPembayaran }}</div>
        <div class="text-muted-sm">Total Rp {{ number_format($totalPembayaranTiket, 0, ',', '.') }}</div>
      </div>
    </div>

    <!-- Pembayaran Merchandise -->
    <div class="col-lg-3 col-md-6 col-12">
      <div class="card-stat border-danger bg-light-danger">
        <div class="icon text-danger"><i class="fa fa-box-open"></i> Pembayaran Merchandise</div>
        <h6>Jumlah Merchandise Terjual</h6>
        <div class="number">{{ $jumlahPembayaranMerch }}</div>
        <div class="text-muted-sm">Total Rp {{ number_format($totalPembayaranMerch, 0, ',', '.') }}</div>
      </div>
    </div>

    <!-- Tiket Terjual -->
    <div class="col-lg-3 col-md-6 col-12">
      <div class="card-stat border-success bg-light-success">
        <div class="icon text-success"><i class="fa fa-ticket-alt"></i> Tiket Terjual</div>
        <h6>Tiket Terjual</h6>
        <div class="number">{{ $jumlahTiketTerjual }}</div>
        <div class="text-muted-sm">Tiket telah terjual.</div>
      </div>
    </div>
  </div>
<hr class="my-4">

    {{-- Panggil laporan (form + konten laporan) --}}
    @include('admin.laporan')
  </div>
  
@endsection
@section('scripts')
  @include('admin.laporan-script')
@endsection