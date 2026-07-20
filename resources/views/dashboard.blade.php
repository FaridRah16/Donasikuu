@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h1 class="h3 mb-2 text-gray-800">Dashboard Admin</h1>
        <p class="text-muted">Selamat datang Admin di sistem donasiku!</p>
    </div>

    <!-- STATISTIK -->
    <div class="row">

        <div class="col-md-3 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <h6 class="text-primary">Total Donasi</h6>
                    <h4 class="font-weight-bold">{{ $totalDonasi }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <h6 class="text-warning">Pending</h6>
                    <h4 class="font-weight-bold">{{ $pending }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <h6 class="text-info">Disetujui</h6>
                    <h4 class="font-weight-bold">{{ $disetujui }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <h6 class="text-danger">Ditolak</h6>
                    <h4 class="font-weight-bold">{{ $ditolak }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <h6 class="text-success">Selesai</h6>
                    <h4 class="font-weight-bold">{{ $selesai }}</h4>
                </div>
            </div>
        </div>

    </div>

    <!-- TABLE -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">Donasi Terbaru</h6>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($donasiTerbaru as $item)
                        <tr>
                            <td>{{ $item->nama_barang }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td>
                                <span class="badge
                                    @if($item->status_donasi == 'pending') bg-warning
                                    @elseif($item->status_donasi == 'disetujui') bg-info
                                    @elseif($item->status_donasi == 'ditolak') bg-danger
                                    @elseif($item->status_donasi == 'selesai') bg-success
                                    @else bg-secondary
                                    @endif
                                ">
                                    {{ $item->status_donasi }}
                                </span>
                            </td>
                            <td>{{ $item->tanggal_pengiriman }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection