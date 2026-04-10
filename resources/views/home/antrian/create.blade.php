@extends('layouts.master')

@section('content')

<div class="content-header">
<div class="container-fluid">
<div class="row mb-2 align-items-center">

<div class="col-sm-6">
<h1 class="m-0 font-weight-bold">Tambah Antrian</h1>
<small class="text-muted">Masukkan warga ke dalam antrian bantuan sosial</small>
</div>

</div>
</div>
</div>

<section class="content">
<div class="container-fluid">

<div class="card shadow-sm border-0">

<div class="card-header bg-white border-bottom">
<h3 class="card-title font-weight-bold mb-0">Form Tambah Antrian</h3>
</div>

<form action="{{ route('antrian.store') }}" method="POST">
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

<label>Pilih Warga</label>

<select name="id_warga" id="wargaSelect" class="form-control">

<option value="">Cari nama atau NIK warga</option>

@foreach ($warga as $w)

<option value="{{ $w->id }}">
{{ $w->nama_warga }} - {{ $w->nik }}
</option>

@endforeach

</select>

</div>

<div class="card-footer text-right">

<a href="{{ route('antrian.index') }}" class="btn btn-secondary">
Kembali
</a>

<button type="submit" class="btn btn-primary">
Tambahkan ke Antrian
</button>

</div>

</form>

</div>

</div>
</section>

@endsection


@section('scripts')

<script>

$(document).ready(function(){

$('#wargaSelect').select2({
placeholder: "Ketik nama atau NIK warga",
width: '100%'
});

});

</script>

@endsection