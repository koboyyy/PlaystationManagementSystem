{{--
    Halaman Checkout Pembayaran Rental.
    Menampilkan ringkasan detail sewa dan formulir untuk memilih metode serta status pembayaran.
--}}
@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Checkout Rental PlayStation</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('rental.index') }}">Transaksi Rental</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Rental Details Summary -->
        <div class="col-md-7 col-sm-12 mb-30">
            <div class="card-box pd-20 height-100-p">
                <h4 class="text-blue h4 mb-20">Ringkasan Rental</h4>
                
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">Nomor Transaksi</th>
                        <td><strong>TRX-{{ str_pad($rental->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                    </tr>
                    <tr>
                        <th>{{ strpos(strtoupper($rental->customer->nama), 'TV') === 0 ? 'Nomor TV' : 'Pelanggan' }}</th>
                        <td>{{ $rental->customer->nama }}</td>
                    </tr>
                    <tr>
                        <th>PlayStation</th>
                        <td>
                            <span class="badge badge-secondary">{{ $rental->playstation->kode_ps }}</span>
                            {{ $rental->playstation->nama_ps }} [{{ $rental->playstation->tipe }}]
                        </td>
                    </tr>
                    <tr>
                        <th>Tarif PlayStation</th>
                        <td>Rp {{ number_format($rental->playstation->tarif_per_jam, 0, ',', '.') }} / jam</td>
                    </tr>
                    <tr>
                        <th>Waktu Rental</th>
                        <td>
                            Mulai : {{ $rental->jam_mulai->format('d/m/Y H:i') }}<br>
                            Selesai: {{ $rental->jam_selesai->format('d/m/Y H:i') }}
                        </td>
                    </tr>
                    <tr>
                        <th>Durasi Bermain</th>
                        <td>{{ $rental->formatted_durasi }}</td>
                    </tr>
                    <tr class="table-active">
                        <th>Total yang Harus Dibayar</th>
                        <td><h4 class="text-blue font-weight-bold">Rp {{ number_format($rental->total_bayar, 0, ',', '.') }}</h4></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Payment input form -->
        <div class="col-md-5 col-sm-12 mb-30">
            <div class="card-box pd-20 height-100-p">
                <h4 class="text-blue h4 mb-20">Proses Pembayaran</h4>

                <form action="{{ route('payment.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="rental_id" value="{{ $rental->id }}">

                    <!-- Payment Method -->
                    <div class="form-group">
                        <label class="weight-600">Metode Pembayaran</label>
                        <select class="custom-select form-control" name="metode" required>
                            <option value="Tunai" {{ old('metode', $rental->payment->metode ?? '') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="QRIS" {{ old('metode', $rental->payment->metode ?? '') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                            <option value="Transfer" {{ old('metode', $rental->payment->metode ?? '') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                        </select>
                    </div>

                    <!-- Payment Status -->
                    <div class="form-group">
                        <label class="weight-600">Status Pembayaran</label>
                        <select class="custom-select form-control" name="status" required>
                            <option value="Lunas" {{ old('status', $rental->payment->status ?? '') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="Belum Lunas" {{ old('status', $rental->payment->status ?? '') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        </select>
                    </div>

                    <!-- Confirm Button -->
                    <div class="pt-10">
                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                            <i class="fa fa-check-circle"></i> Selesaikan Pembayaran
                        </button>
                        <a href="{{ route('rental.index') }}" class="btn btn-secondary btn-block">
                            Kembali ke Rental Berjalan
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
