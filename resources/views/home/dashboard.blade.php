@extends('layouts.master')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <h1 class="m-0 font-weight-bold">Dashboard</h1>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-6 col-12">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <h6 class="text-muted mb-2">Nomor Sedang Dipanggil</h6>
                        <h1 style="font-size:60px; font-weight:bold;">
                            {{ $nomorDipanggil ?? '-' }}
                        </h1>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-12">
                <div class="card shadow-sm text-center">
                    <div class="card-body">
                        <h6 class="text-muted mb-2">Total Antrian</h6>
                        <h1 style="font-size:60px; font-weight:bold;">
                            {{ $totalAntrian ?? 0 }}
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title">Grafik Antrian 7 Hari Terakhir</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="antrianChart" style="min-height: 300px;"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h3 class="card-title">Antrian Terbaru</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nomor</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($antrianTerbaru ?? [] as $a)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $a->no_antrian }}</td>
                                        <td>
                                            @if ($a->status == 'menunggu')
                                                <span class="badge badge-warning">Menunggu</span>
                                            @elseif ($a->status == 'dipanggil')
                                                <span class="badge badge-primary">Dipanggil</span>
                                            @elseif ($a->status == 'selesai')
                                                <span class="badge badge-success">Selesai</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $a->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">Belum ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('antrianChart');

    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels ?? []),
                datasets: [{
                    label: 'Jumlah Antrian',
                    data: @json($chartData ?? []),
                    borderWidth: 2,
                    fill: false,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
});
</script>

@endsection