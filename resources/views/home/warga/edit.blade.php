@extends('layouts.master')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0 font-weight-bold">Edit Warga</h1>
    </div>
</div>

<section class="content">
<div class="container-fluid">

<div class="card shadow-sm border-0">

<div class="card-header bg-white border-bottom">
<h3 class="card-title font-weight-bold mb-0">Form Edit Warga</h3>
</div>

<form action="{{ route('warga.update',$warga->id) }}" method="POST">
@csrf
@method('PUT')

<div class="card-body">

<div class="form-group">
<label>Nama Warga</label>
<input type="text" name="nama_warga" class="form-control"
value="{{ $warga->nama_warga }}">
</div>

<div class="form-group">
<label>NIK</label>
<input type="text" name="nik" class="form-control"
value="{{ $warga->nik }}">
</div>

<div class="form-group">
<label>Alamat</label>
<textarea name="alamat" class="form-control"
rows="3">{{ $warga->alamat }}</textarea>
</div>

</div>

<div class="card-footer text-right">

<a href="{{ route('warga.index') }}" class="btn btn-secondary">
Kembali
</a>

<button type="submit" class="btn btn-primary">
Update
</button>

</div>

</form>

</div>

</div>
</section>

@endsection