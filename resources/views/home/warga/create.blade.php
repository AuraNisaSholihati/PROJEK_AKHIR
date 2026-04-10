@extends('layouts.master')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 font-weight-bold">Tambah Warga</h1>
                <small class="text-muted">Masukkan data warga baru</small>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

<div class="card shadow-sm border-0">

<div class="card-header bg-white border-bottom">
<h3 class="card-title font-weight-bold mb-0">Form Tambah Warga</h3>
</div>

<form action="{{ route('warga.store') }}" method="POST">
@csrf

<div class="card-body">

@if ($errors->any())
<div class="alert alert-danger">
<ul class="mb-0">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<div class="form-group">
<label>Nama Warga</label>
<input type="text" name="nama_warga" class="form-control" placeholder="Masukkan nama warga">
</div>

<div class="form-group">
<label>NIK</label>
<input type="text" name="nik" class="form-control" placeholder="Masukkan NIK">
</div>


<div class="form-group">
<label>Alamat</label>
<textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat"></textarea>
</div>

</div>

<div class="card-footer text-right">
<a href="{{ route('warga.index') }}" class="btn btn-secondary">
Kembali
</a>

<button type="submit" class="btn btn-primary">
Simpan
</button>
</div>

</form>

</div>

</div>
</section>

@endsection