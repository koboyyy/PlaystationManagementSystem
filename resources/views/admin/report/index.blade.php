{{--
    Halaman Laporan Pendapatan.
    Menyajikan rekapitulasi data pendapatan harian dan bulanan dengan fitur ekspor Excel dan PDF.
--}}
@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Laporan Pendapatan</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Laporan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Daily Report Column -->
        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 mb-30">
            <div class="card-box pd-20 height-100-p">
                <div class="clearfix mb-20">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Laporan Harian</h4>
                    </div>
                </div>
                
                <!-- Kalender tanggal Filter -->
                <form method="GET" action="{{ route('report.index') }}" class="mb-20">
                    <div class="row align-items-end">
                        <div class="col-md-8 col-sm-12">
                            <div class="form-group mb-0">
                                <label>Pilih Tanggal</label>
                                <input class="form-control" type="date" name="date" value="{{ $dateStr }}" onchange="this.form.submit()">
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12">
                            <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-refresh"></i> Update</button>
                        </div>
                    </div>
                </form>

                <!-- Daily Summary Stats -->
                <div class="row mb-25">
                    <div class="col-6">
                        <div class="card bg-light-blue text-blue pd-15 text-center rounded">
                            <div class="font-12 uppercase weight-600">Jumlah Transaksi</div>
                            <div class="h3 font-weight-bold mb-0">{{ $dailyCount }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card bg-light-success text-success pd-15 text-center rounded">
                            <div class="font-12 uppercase weight-600">Pendapatan</div>
                            <div class="h5 font-weight-bold mb-0" style="font-size: 15px; margin-top: 5px;">Rp {{ number_format($dailyIncome, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Export Options -->
                <div class="mb-20 text-center">
                    <a href="{{ route('report.export.excel', ['type' => 'daily', 'date' => $dateStr]) }}" class="btn btn-success btn-sm mr-2">
                        <i class="fa fa-file-excel-o"></i> Export Excel
                    </a>
                    <a href="{{ route('report.export.pdf', ['type' => 'daily', 'date' => $dateStr]) }}" target="_blank" class="btn btn-danger btn-sm">
                        <i class="fa fa-file-pdf-o"></i> Export PDF (Cetak)
                    </a>
                </div>

                <!-- Daily Transactions Table -->
                <h5 class="h6 text-secondary mb-10">Transaksi Hari Ini</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pelanggan</th>
                                <th>PS</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dailyPayments as $index => $pay)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $pay->rental->customer->nama }}</td>
                                <td><span class="badge badge-secondary">{{ $pay->rental->playstation->kode_ps }}</span></td>
                                <td>Rp {{ number_format($pay->jumlah, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada transaksi selesai.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <!-- Monthly Report Column -->
        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 mb-30">
            <div class="card-box pd-20 height-100-p">
                <div class="clearfix mb-20">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Laporan Bulanan</h4>
                    </div>
                </div>

                <!-- Month Filter -->
                <form method="GET" action="{{ route('report.index') }}" class="mb-20">
                    <div class="row align-items-end">
                        <div class="col-md-8 col-sm-12">
                            <div class="form-group mb-0">
                                <label>Pilih Bulan</label>
                                <input class="form-control" type="month" name="month" value="{{ $monthStr }}" onchange="this.form.submit()">
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-12">
                            <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-refresh"></i> Update</button>
                        </div>
                    </div>
                </form>

                <!-- Monthly Summary Stats -->
                <div class="row mb-25">
                    <div class="col-6">
                        <div class="card bg-light-blue text-blue pd-15 text-center rounded">
                            <div class="font-12 uppercase weight-600">Total Transaksi</div>
                            <div class="h3 font-weight-bold mb-0">{{ $monthlyCount }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card bg-light-success text-success pd-15 text-center rounded">
                            <div class="font-12 uppercase weight-600">Total Pendapatan</div>
                            <div class="h5 font-weight-bold mb-0" style="font-size: 15px; margin-top: 5px;">Rp {{ number_format($monthlyIncome, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Export Options -->
                <div class="mb-20 text-center">
                    <a href="{{ route('report.export.excel', ['type' => 'monthly', 'month' => $monthStr]) }}" class="btn btn-success btn-sm mr-2">
                        <i class="fa fa-file-excel-o"></i> Export Excel
                    </a>
                    <a href="{{ route('report.export.pdf', ['type' => 'monthly', 'month' => $monthStr]) }}" target="_blank" class="btn btn-danger btn-sm">
                        <i class="fa fa-file-pdf-o"></i> Export PDF (Cetak)
                    </a>
                </div>

                <!-- Monthly Transactions Table -->
                <h5 class="h6 text-secondary mb-10">Transaksi Bulan Ini</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pelanggan</th>
                                <th>PS</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($monthlyPayments as $index => $pay)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $pay->rental->customer->nama }}</td>
                                <td><span class="badge badge-secondary">{{ $pay->rental->playstation->kode_ps }}</span></td>
                                <td>Rp {{ number_format($pay->jumlah, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada transaksi selesai.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
