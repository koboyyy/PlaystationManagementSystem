{{--
    Halaman Detail & Riwayat Pelanggan.
    Menampilkan informasi profil pelanggan beserta tabel riwayat sewa PlayStation yang telah dilakukan.
--}}
@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Riwayat Pelanggan</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('customer.index') }}">Pelanggan</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail & Riwayat</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Customer Info Card -->
    <div class="card-box mb-30 pd-20">
        <h4 class="text-blue h4 mb-15">Profil Pelanggan</h4>
        <div class="row">
            <div class="col-md-4">
                <p class="mb-5"><strong>Nama Lengkap:</strong></p>
                <h5 class="text-secondary">{{ $customer->nama }}</h5>
            </div>
            <div class="col-md-4">
                <p class="mb-5"><strong>Nomor HP:</strong></p>
                <h5 class="text-secondary">{{ $customer->no_hp }}</h5>
            </div>
            <div class="col-md-4">
                <p class="mb-5"><strong>Alamat:</strong></p>
                <h5 class="text-secondary">{{ $customer->alamat ?? '-' }}</h5>
            </div>
        </div>
    </div>

    <!-- Rental History List -->
    <div class="card-box mb-30">
        <div class="pd-20">
            <h4 class="text-blue h4">Riwayat Rental PlayStation</h4>
        </div>
        <div class="pb-20">
            <table class="table hover multiple-select-row data-table-export nowrap">
                <thead>
                    <tr>
                        <th class="table-plus">No</th>
                        <th>PlayStation</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Durasi</th>
                        <th>Total Bayar</th>
                        <th>Status Rental</th>
                        <th>Status Pembayaran</th>
                        <th class="datatable-nosort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customer->rentals as $index => $rental)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <span class="badge badge-secondary">{{ $rental->playstation->kode_ps }}</span> 
                            <small class="d-block text-muted">{{ $rental->playstation->nama_ps }}</small>
                        </td>
                        <td>{{ $rental->jam_mulai->format('d/m/Y H:i') }}</td>
                        <td>{{ $rental->jam_selesai->format('d/m/Y H:i') }}</td>
                        <td>{{ $rental->formatted_durasi }}</td>
                        <td>Rp {{ number_format($rental->total_bayar, 0, ',', '.') }}</td>
                        <td>
                            @if($rental->status == 'Berjalan')
                                <span class="badge badge-warning">Berjalan</span>
                            @else
                                <span class="badge badge-success">Selesai</span>
                            @endif
                        </td>
                        <td>
                            @if($rental->payment)
                                @if($rental->payment->status == 'Lunas')
                                    <span class="badge badge-success">Lunas</span>
                                @else
                                    <span class="badge badge-danger">Belum Lunas</span>
                                @endif
                            @else
                                <span class="badge badge-secondary">-</span>
                            @endif
                        </td>
                        <td>
                            @if($rental->payment)
                                <a href="{{ route('payment.receipt', $rental->payment->id) }}" class="btn btn-light btn-sm" title="Cetak Struk">
                                    <i class="fa fa-print"></i> Struk
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
