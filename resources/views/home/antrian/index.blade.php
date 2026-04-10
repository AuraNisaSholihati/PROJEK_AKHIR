@extends('layouts.master')

@section('content')

<div class="content-header">
<div class="container-fluid">

<div class="row mb-2 align-items-center">

<div class="col-sm-6">
<h1 class="m-0 font-weight-bold">Data Antrian</h1>
<small class="text-muted">Daftar antrian bantuan sosial</small>
</div>

<div class="col-sm-6 text-right">
<a href="{{ route('antrian.create') }}" class="btn btn-primary">
<i class="fas fa-plus mr-1"></i> Tambah Antrian
</a>
</div>

</div>
</div>
</div>


<section class="content">
<div class="container-fluid">

<div class="card shadow-sm border-0">

<div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
<h3 class="card-title font-weight-bold mb-0">Tabel Antrian</h3>

<div>
    <form action="{{ route('antrian.destroyAll') }}" method="POST" class="d-inline swal-confirm" data-message="Yakin hapus semua data antrian?">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-dark btn-sm">
            <i class="fas fa-trash-alt mr-1"></i> Hapus Semua
        </button>
    </form>
</div>
</div>


<div class="card-body">

<form id="form-bulk-delete" action="{{ route('antrian.destroySelected') }}" method="POST" class="swal-confirm" data-message="Yakin hapus data yang dipilih?">
@csrf
</form>

<div class="mb-3">
    <button type="submit" class="btn btn-danger btn-sm" form="form-bulk-delete">
        <i class="fas fa-trash mr-1"></i> Hapus Terpilih
    </button>
</div>

<div class="table-responsive">

<table class="table table-hover table-bordered text-center">

<thead class="thead-light">

<tr>

<th style="width:50px">
    <input type="checkbox" id="checkAll">
</th>

<th style="width:70px">No</th>

<th>Nama Warga</th>

<th style="width:130px">No Antrian</th>

<th style="width:140px">Status</th>

<th style="width:160px">Tanggal</th>

<th style="width:140px">Aksi</th>

</tr>

</thead>


<tbody>

@forelse ($antrian as $a)

<tr>

<td class="align-middle">
    <input type="checkbox" name="ids[]" value="{{ $a->id }}" class="checkItem" form="form-bulk-delete">
</td>

<td class="align-middle">
{{ $loop->iteration }}
</td>


<td class="align-middle text-left">
{{ $a->warga->nama_warga }}
</td>


<td class="align-middle">

<span class="badge badge-primary p-2">
{{ $a->no_antrian }}
</span>

</td>


<td class="align-middle">

@if($a->status == 'menunggu')

<span class="badge badge-warning">
Menunggu
</span>

@else

<span class="badge badge-success">
Selesai
</span>

@endif

</td>


<td class="align-middle">
{{ $a->tanggal }}
</td>


<td class="align-middle">

<div class="d-flex justify-content-center">

@if($a->status == 'menunggu')

<a href="{{ route('antrian.panggil',$a->id) }}"
class="btn btn-success btn-sm mr-1">

<i class="fas fa-bullhorn"></i>

</a>

@else

<button class="btn btn-secondary btn-sm mr-1" disabled>

<i class="fas fa-check"></i>

</button>

@endif


<form action="{{ route('antrian.destroy',$a->id) }}"
method="POST" class="swal-confirm" data-message="Hapus antrian ini?">

@csrf
@method('DELETE')

<button type="submit"
class="btn btn-danger btn-sm">

<i class="fas fa-trash"></i>

</button>

</form>

</div>

</td>

</tr>

@empty

<tr>

<td colspan="7" class="text-muted py-4">
Data antrian belum ada
</td>

</tr>

@endforelse

</tbody>

</table>

</div>



</div>
</div>

</div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkAll = document.getElementById('checkAll');
    const checkItems = document.querySelectorAll('.checkItem');

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            checkItems.forEach(item => {
                item.checked = this.checked;
            });
        });
    }
});
</script>

@endsection