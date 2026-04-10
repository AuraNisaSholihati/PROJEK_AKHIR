<!DOCTYPE html>
<html lang="en">
<head>
<style>

/* Sidebar width */
.main-sidebar{
    width: 290px !important;
    background: #E8F5E9 !important; /* warna sidebar tetap */
}

/* Geser konten utama */
.content-wrapper,
.main-footer,
.main-header{
    margin-left: 290px !important;
}

/* Sidebar collapse */
.sidebar-collapse .main-sidebar{
    margin-left: -290px !important;
}

.sidebar-collapse .content-wrapper,
.sidebar-collapse .main-footer,
.sidebar-collapse .main-header{
    margin-left: 0 !important;
}

/* Warna menu */
.nav-sidebar .nav-link{
    color:#2d6a4f !important;
}

/* Hover menu */
.nav-sidebar .nav-link:hover{
    background:#c8e6c9 !important;
}

/* Active menu */
.nav-sidebar .nav-link.active{
    background:#2d6a4f !important;
    color:white !important;
}

/* Background dashboard gradient */
.content-wrapper{
    background: linear-gradient(180deg, #B4E0B8 0%, #ffffff 100%) !important;
}

/* biar card tetap putih dan kontras */
.card{
    border-radius:10px;
}

/* header dashboard */
.content-header h1{
    font-weight:600;
}

/* Header tabel */
.table thead th{
    background:#67996B !important;
    color:white !important;
    border-color:#5b8a5e !important;
}

/* Baris tabel */
.table tbody tr{
    background:white;
}

/* Hover tabel biar lebih enak */
.table tbody tr:hover{
    background:#f3f7f3;
}

/* Border tabel lebih soft */
.table td, .table th{
    border-color:#e2e8e2;
}
</style>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Aplikasi Antrian</title>

<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

<link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">

<link rel="stylesheet" href="{{ asset('assets/css/adminlte.min.css') }}">

<link rel="stylesheet" href="{{ asset('assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">

<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet">

</head>



<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">


<div class="preloader flex-column justify-content-center align-items-center">
<img class="animation__shake"
src="{{ asset('assets/img/AdminLTELogo.png') }}"
alt="Logo"
height="60"
width="60">
</div>



<nav class="main-header navbar navbar-expand navbar-white navbar-light">

<ul class="navbar-nav">

<li class="nav-item">

<a class="nav-link" data-widget="pushmenu" href="#">
<i class="fas fa-bars"></i>

</a>

</li>

</ul>

</nav>



<aside class="main-sidebar elevation-4">

<a href="{{ url('/') }}" class="brand-link">


<a href="{{ route('dashboard') }}" 
   class="brand-link text-center"
   style="display:flex; flex-direction:column; align-items:center; padding:15px 10px;">

    <img src="{{ asset('assets/gambar/logodesa.png') }}"
         alt="Logo Desa"
         style="height:80px; margin-bottom:10px;">

    <div style="line-height:1.3;">
        <div style="font-size:18px; font-weight:600; color:#2d6a4f;">
            Sistem Antrian
        </div>

        <div style="font-size:14px; color:#388e3c;">
            Bantuan Sosial
        </div>

        <div style="font-size:12px; color:#666;">
            Desa Margahayu Selatan
        </div>
    </div>

</a>
</a>



<div class="sidebar">

<div class="user-panel mt-3 pb-3 mb-3 d-flex">

<div class="image">
<img src="{{ asset('assets/gambar/logo-desa.png') }}"
         alt="Logo-Desa"
class="img-circle elevation-2">
</div>

<div class="info">
<a href="#" class="d-block">Admin Desa</a>
</div>

</div>


@include('layouts.sidebar')

</div>

</aside>



<div class="content-wrapper">

@yield('content')

</div>



<footer class="main-footer">

<strong>
Copyright © {{ date('Y') }}
Aplikasi Antrian
</strong>

<div class="float-right d-none d-sm-inline-block">
<b>Version</b> 1.0
</div>

</footer>


<aside class="control-sidebar control-sidebar-dark"></aside>

</div>



<script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>

<script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<script src="{{ asset('assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>

<script src="{{ asset('assets/js/adminlte.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

<script>

$(document).ready(function(){

$('.select2').select2({
placeholder: "Cari nama atau NIK warga",
allowClear: true,
width: '100%'
});

});

</script>

@yield('scripts')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success') || session('error'))
<script>
  (function () {
    const successMsg = @json(session('success'));
    const errorMsg = @json(session('error'));

    if (successMsg) {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: successMsg,
        timer: 2500,
        showConfirmButton: false
      });
    } else if (errorMsg) {
      Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: errorMsg,
        timer: 3000,
        showConfirmButton: false
      });
    }
  })();
</script>
@endif

<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form.swal-confirm').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        // Biar aman dari double-submit saat form.submit() dipanggil lagi.
        if (form.dataset.swalConfirmed === '1') return;

        e.preventDefault();

        const message = form.getAttribute('data-message') || 'Apakah Anda yakin?';
        Swal.fire({
          title: 'Konfirmasi',
          text: message,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Ya, lanjutkan',
          cancelButtonText: 'Batal',
          reverseButtons: true
        }).then((result) => {
          if (result.isConfirmed) {
            form.dataset.swalConfirmed = '1';
            form.submit();
          }
        });
      });
    });
  });
</script>

</body>
</html>