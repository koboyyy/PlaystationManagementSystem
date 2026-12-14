{{--
    Halaman Struk Pembayaran (Kuitansi).
    Menampilkan struk bertema kasir dengan opsi cetak langsung via window.print().
--}}
@extends('layouts.admin')

@section('content')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .receipt-print-area, .receipt-print-area * {
            visibility: visible;
        }
        .receipt-print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            border: none !important;
            box-shadow: none !important;
        }
        .no-print {
            display: none !important;
        }
    }
</style>

<div class="min-height-200px">
    <div class="page-header no-print">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Cetak Struk Pembayaran</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('payment.index') }}">Pembayaran</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Struk</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-xl-5 col-lg-6 col-md-8 mb-30">
            <!-- Receipt Card -->
            <div class="card-box pd-30 receipt-print-area" style="background-color: #fff; font-family: 'Courier New', Courier, monospace; border: 1px solid #ddd; box-shadow: 0 0 10px rgba(0,0,0,0.05); color: #000;">
                <div class="text-center mb-20">
                    <h3 class="weight-700 font-20" style="letter-spacing: 2px; color: #000; margin-bottom: 5px;">===================</h3>
                    <h2 class="weight-800 font-22" style="letter-spacing: 3px; color: #000; margin-bottom: 5px;">RENTAL PS</h2>
                    <h3 class="weight-700 font-20" style="letter-spacing: 2px; color: #000; margin-top: 5px;">===================</h3>
                    <p class="font-12 mb-0" style="color: #555;">{{ $payment->created_at->format('d M Y - H:i') }}</p>
                    <p class="font-12" style="color: #555;">No: TRX-{{ str_pad($payment->rental->id, 5, '0', STR_PAD_LEFT) }}</p>
                </div>

                <div class="font-14" style="line-height: 1.6; color: #000;">
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ strpos(strtoupper($payment->rental->customer->nama), 'TV') === 0 ? 'Nomor TV' : 'Pelanggan' }} :</span>
                        <strong>{{ $payment->rental->customer->nama }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>PS        :</span>
                        <strong>{{ $payment->rental->playstation->kode_ps }} ({{ $payment->rental->playstation->tipe }})</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Durasi    :</span>
                        <strong>{{ $payment->rental->formatted_durasi }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tarif     :</span>
                        <strong>Rp {{ number_format($payment->rental->playstation->tarif_per_jam, 0, ',', '.') }} / jam</strong>
                    </div>
                    <div class="text-center my-3">
                        <span style="letter-spacing: 1px;">-----------------------------</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size: 16px;">
                        <span>Total     :</span>
                        <strong>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Metode    :</span>
                        <strong>{{ $payment->metode }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Status    :</span>
                        <strong>
                            @if($payment->status == 'Lunas')
                                <span class="text-success">[LUNAS]</span>
                            @else
                                <span class="text-danger">[BELUM LUNAS]</span>
                            @endif
                        </strong>
                    </div>
                </div>

                <div class="text-center mt-30">
                    <h3 class="weight-700 font-20" style="letter-spacing: 2px; color: #000; margin-bottom: 5px;">===================</h3>
                    <h5 class="weight-700 font-16" style="color: #000; margin: 10px 0;">Terima Kasih</h5>
                    <h3 class="weight-700 font-20" style="letter-spacing: 2px; color: #000; margin-top: 5px;">===================</h3>
                </div>
            </div>

            <!-- Printing Action Buttons -->
            <div class="text-center mt-20 no-print">
                <button onclick="window.print()" class="btn btn-primary btn-lg px-4 mr-2">
                    <i class="fa fa-print"></i> Cetak Struk
                </button>
                <a href="{{ route('payment.index') }}" class="btn btn-secondary btn-lg px-4">
                    Kembali ke Riwayat
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
