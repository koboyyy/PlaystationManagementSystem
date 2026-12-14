{{--
    Halaman Riwayat Transaksi Pembayaran.
    Menyediakan formulir filter pencarian dan tabel daftar riwayat transaksi pembayaran.
--}}
@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Riwayat Transaksi</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Riwayat Transaksi</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card-box mb-30 pd-20">
        <h5 class="text-blue h5 mb-20">Filter Transaksi</h5>
        <form method="GET" action="{{ route('payment.index') }}">
            <div class="row">
                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <label>Tanggal Mulai</label>
                        <input class="form-control" type="date" name="start_date" value="{{ request('start_date') }}">
                    </div>
                </div>
                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <label>Tanggal Selesai</label>
                        <input class="form-control" type="date" name="end_date" value="{{ request('end_date') }}">
                    </div>
                </div>
                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <label>Cari Pelanggan</label>
                        <input class="form-control" type="text" name="customer" placeholder="Nama pelanggan..." value="{{ request('customer') }}">
                    </div>
                </div>
                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <label>Cari PlayStation</label>
                        <input class="form-control" type="text" name="playstation" placeholder="Kode atau nama PS..." value="{{ request('playstation') }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12 text-right">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filter</button>
                    <a href="{{ route('payment.index') }}" class="btn btn-secondary"><i class="fa fa-refresh"></i> Reset</a>
                </div>
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Transactions List Table -->
    <div class="card-box mb-30">
        <div class="pd-20">
            <h4 class="text-blue h4">Daftar Pembayaran & Riwayat</h4>
        </div>
        <div class="pb-20">
            <table class="table hover multiple-select-row data-table-export nowrap">
                <thead>
                    <tr>
                        <th class="table-plus">No</th>
                        <th>Nomor Transaksi</th>
                        <th>Pelanggan</th>
                        <th>PlayStation</th>
                        <th>Durasi Bermain</th>
                        <th>Total Bayar</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="datatable-nosort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $index => $payment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>TRX-{{ str_pad($payment->rental->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                        <td>{{ $payment->rental->customer->nama }}</td>
                        <td>
                            <span class="badge badge-secondary">{{ $payment->rental->playstation->kode_ps }}</span>
                            <small class="d-block text-muted">{{ $payment->rental->playstation->nama_ps }}</small>
                        </td>
                        <td>{{ $payment->rental->formatted_durasi }}</td>
                        <td>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-info">{{ $payment->metode }}</span>
                        </td>
                        <td>
                            @if($payment->status == 'Lunas')
                                <span class="badge badge-success">Lunas</span>
                            @else
                                <span class="badge badge-danger">Belum Lunas</span>
                            @endif
                        </td>
                        <td>{{ $payment->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if($payment->status == 'Belum Lunas')
                            <a href="{{ route('payment.checkout', $payment->rental->id) }}" class="btn btn-warning btn-sm" title="Bayar Sekarang">
                                <i class="fa fa-credit-card"></i> Bayar
                            </a>
                            @endif
                            <a href="{{ route('payment.receipt', $payment->id) }}" class="btn btn-light btn-sm" title="Cetak Struk">
                                <i class="fa fa-print"></i> Struk
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
