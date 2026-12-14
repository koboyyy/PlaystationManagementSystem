@extends('layouts.admin')

@section('content')
<div class="card-box pd-20 height-100-p mb-30">
    <div class="row align-items-center">
        <div class="col-md-3 text-center">
            <img src="{{ asset('asset/vendors/images/banner-img.png') }}" alt="" style="max-height: 140px;">
        </div>
        <div class="col-md-9">
            <h4 class="font-20 weight-500 mb-10 text-capitalize">
                Selamat Datang Kembali <div class="weight-600 font-30 text-blue">{{ Auth::user()->name }}!</div>
            </h4>
            <p class="font-16 max-width-600 text-muted">
                Sistem Rental PlayStation terlengkap untuk memantau status bermain, transaksi, pembayaran, dan performa keuangan rental Anda secara real-time.
            </p>
        </div>
    </div>
</div>

<!-- Row 1: PlayStation Statistics -->
<div class="row">
    <div class="col-xl-3 col-lg-6 col-md-6 mb-30">
        <div class="card-box height-100-p pd-20" style="border-left: 4px solid #1b00ff;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h3 mb-0 weight-700 text-blue">{{ $totalPs }}</div>
                    <div class="weight-600 font-14 text-muted">Total PS</div>
                </div>
                <div class="project-icon bg-light-blue text-blue" style="font-size: 24px; padding: 10px; border-radius: 8px;">
                    <i class="fa fa-gamepad"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 mb-30">
        <div class="card-box height-100-p pd-20" style="border-left: 4px solid #28a745;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h3 mb-0 weight-700 text-success">{{ $psTersedia }}</div>
                    <div class="weight-600 font-14 text-muted">PS Tersedia</div>
                </div>
                <div class="project-icon bg-light-success text-success" style="font-size: 24px; padding: 10px; border-radius: 8px;">
                    <i class="fa fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 mb-30">
        <div class="card-box height-100-p pd-20" style="border-left: 4px solid #fd7e14;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h3 mb-0 weight-700 text-warning">{{ $psDigunakan }}</div>
                    <div class="weight-600 font-14 text-muted">PS Digunakan</div>
                </div>
                <div class="project-icon bg-light-warning text-warning" style="font-size: 24px; padding: 10px; border-radius: 8px;">
                    <i class="fa fa-play-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 mb-30">
        <div class="card-box height-100-p pd-20" style="border-left: 4px solid #dc3545;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h3 mb-0 weight-700 text-danger">{{ $psMaintenance }}</div>
                    <div class="weight-600 font-14 text-muted">PS Maintenance</div>
                </div>
                <div class="project-icon bg-light-danger text-danger" style="font-size: 24px; padding: 10px; border-radius: 8px;">
                    <i class="fa fa-wrench"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Customer & Revenue Statistics -->
<div class="row">
    <div class="col-xl-4 col-lg-4 col-md-6 mb-30">
        <div class="card-box height-100-p pd-20" style="border-left: 4px solid #6f42c1;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h3 mb-0 weight-700" style="color: #6f42c1;">{{ $totalCustomer }}</div>
                    <div class="weight-600 font-14 text-muted">Total Pelanggan</div>
                </div>
                <div class="project-icon bg-light text-purple" style="font-size: 24px; padding: 10px; border-radius: 8px; color: #6f42c1;">
                    <i class="fa fa-users"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-lg-4 col-md-6 mb-30">
        <div class="card-box height-100-p pd-20" style="border-left: 4px solid #20c997;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h3 mb-0 weight-700 text-info">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div>
                    <div class="weight-600 font-14 text-muted">Pendapatan Hari Ini</div>
                </div>
                <div class="project-icon bg-light-info text-info" style="font-size: 24px; padding: 10px; border-radius: 8px;">
                    <i class="fa fa-money"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-lg-4 col-md-12 mb-30">
        <div class="card-box height-100-p pd-20" style="border-left: 4px solid #e83e8c;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="h3 mb-0 weight-700" style="color: #e83e8c;">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
                    <div class="weight-600 font-14 text-muted">Pendapatan Bulan Ini</div>
                </div>
                <div class="project-icon bg-light text-danger" style="font-size: 24px; padding: 10px; border-radius: 8px; color: #e83e8c;">
                    <i class="fa fa-calendar"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Revenue Charts -->
<div class="row">
    <div class="col-xl-6 mb-30">
        <div class="card-box height-100-p pd-20">
            <h4 class="h4 mb-20 text-blue">Grafik Pendapatan Harian (7 Hari Terakhir)</h4>
            <div id="chart-daily"></div>
        </div>
    </div>
    <div class="col-xl-6 mb-30">
        <div class="card-box height-100-p pd-20">
            <h4 class="h4 mb-20 text-blue">Grafik Pendapatan Bulanan (Tahun Ini)</h4>
            <div id="chart-monthly"></div>
        </div>
    </div>
</div>

<!-- Row 4: Recent Activities -->
<div class="row">
    <div class="col-xl-6 mb-30">
        <div class="card-box height-100-p pd-20">
            <div class="clearfix mb-20">
                <div class="pull-left">
                    <h4 class="h4 text-blue">Aktivitas Rental Terbaru</h4>
                </div>
                <div class="pull-right">
                    <a href="{{ route('rental.index') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th>PlayStation</th>
                            <th>Mulai</th>
                            <th>Durasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentRentals as $rental)
                        <tr>
                            <td>{{ $rental->customer->nama }}</td>
                            <td><span class="badge badge-secondary">{{ $rental->playstation->kode_ps }}</span></td>
                            <td>{{ $rental->jam_mulai->format('H:i') }}</td>
                            <td>{{ $rental->formatted_durasi }}</td>
                            <td>
                                @if($rental->status == 'Berjalan')
                                    <span class="badge badge-warning">Berjalan</span>
                                @else
                                    <span class="badge badge-success">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada aktivitas rental.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-6 mb-30">
        <div class="card-box height-100-p pd-20">
            <div class="clearfix mb-20">
                <div class="pull-left">
                    <h4 class="h4 text-blue">Pembayaran Terbaru</h4>
                </div>
                <div class="pull-right">
                    <a href="{{ route('payment.index') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPayments as $payment)
                        <tr>
                            <td>{{ $payment->rental->customer->nama }}</td>
                            <td>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</td>
                            <td><span class="badge badge-info">{{ $payment->metode }}</span></td>
                            <td>
                                @if($payment->status == 'Lunas')
                                    <span class="badge badge-success">Lunas</span>
                                @else
                                    <span class="badge badge-danger">Belum Lunas</span>
                                @endif
                            </td>
                            <td>{{ $payment->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada aktivitas pembayaran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Daily Chart
        var dailyOptions = {
            series: [{
                name: 'Pendapatan',
                data: @json($dailyRevenue['data'])
            }],
            chart: {
                height: 300,
                type: 'area',
                toolbar: {
                    show: false
                }
            },
            colors: ['#007bff'],
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth'
            },
            xaxis: {
                categories: @json($dailyRevenue['labels'])
            },
            yaxis: {
                labels: {
                    formatter: function (value) {
                        return "Rp " + value.toLocaleString('id-ID');
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "Rp " + val.toLocaleString('id-ID');
                    }
                }
            }
        };
        var dailyChart = new ApexCharts(document.querySelector("#chart-daily"), dailyOptions);
        dailyChart.render();

        // Monthly Chart
        var monthlyOptions = {
            series: [{
                name: 'Pendapatan',
                data: @json($monthlyRevenue['data'])
            }],
            chart: {
                height: 300,
                type: 'bar',
                toolbar: {
                    show: false
                }
            },
            colors: ['#28a745'],
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                    endingShape: 'rounded'
                },
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: @json($monthlyRevenue['labels'])
            },
            yaxis: {
                labels: {
                    formatter: function (value) {
                        return "Rp " + value.toLocaleString('id-ID');
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "Rp " + val.toLocaleString('id-ID');
                    }
                }
            }
        };
        var monthlyChart = new ApexCharts(document.querySelector("#chart-monthly"), monthlyOptions);
        monthlyChart.render();
    });
</script>
@endsection