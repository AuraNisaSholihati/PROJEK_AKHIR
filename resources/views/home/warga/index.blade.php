@extends('layouts.master')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 font-weight-bold">Data Warga</h1>
                <small class="text-muted">Daftar data warga yang terdaftar di sistem</small>
            </div>
            <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
                <a href="{{ route('warga.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-1"></i> Tambah Warga
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold mb-0">Tabel Warga</h3>

                <div>
                    <form action="{{ route('warga.destroyAll') }}" method="POST" class="d-inline swal-confirm" data-message="Yakin hapus semua data warga?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-dark btn-sm">
                            <i class="fas fa-trash-alt mr-1"></i> Hapus Semua
                        </button>
                    </form>
                </div>
            </div>

            <div class="card-body">
                <form id="form-bulk-delete-warga" action="{{ route('warga.destroySelected') }}" method="POST" class="swal-confirm" data-message="Yakin hapus data warga yang dipilih?">
                    @csrf
                </form>

                <div class="mb-3">
                    <button type="submit" class="btn btn-danger btn-sm" form="form-bulk-delete-warga">
                        <i class="fas fa-trash mr-1"></i> Hapus Terpilih
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="text-center">
                            <tr>
                                <th style="width:50px">
                                    <input type="checkbox" id="checkAllWarga">
                                </th>
                                <th style="width: 70px;">No</th>
                                <th>Nama Warga</th>
                                <th style="width: 220px;">NIK</th>
                                <th>Alamat</th>
                                <th style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($warga as $w)
                                <tr>
                                    <td class="text-center align-middle">
                                        <input type="checkbox" name="ids[]" value="{{ $w->id }}" class="checkItemWarga" form="form-bulk-delete-warga">
                                    </td>

                                    <td class="text-center align-middle">{{ $loop->iteration }}</td>
                                    <td class="align-middle">{{ $w->nama_warga }}</td>
                                    <td class="align-middle">{{ $w->nik }}</td>
                                    <td class="align-middle">{{ $w->alamat }}</td>
                                    <td class="text-center align-middle">
                                        <a href="{{ route('warga.edit', $w->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <form action="{{ route('warga.destroy', $w->id) }}" method="POST" class="d-inline swal-confirm" data-message="Yakin ingin menghapus data warga ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Data warga belum ada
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
        const checkAll = document.getElementById('checkAllWarga');
        const checkItems = document.querySelectorAll('.checkItemWarga');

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