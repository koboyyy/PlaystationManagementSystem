{{--
    Halaman Cetak Laporan Pendapatan (Print Layout).
    Menyajikan halaman cetak laporan harian atau bulanan yang bersih dengan trigger window.print().
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <!-- CSS Bootstrap 4 -->
    <link rel="stylesheet" href="{{ asset('asset/vendors/styles/core.css') }}">
    <!-- Styling khusus cetak (kertas putih, teks hitam, sembunyikan tombol aksi) -->
    <style>
        body {
            background-color: #fff;
            color: #000;
            padding: 30px;
            font-family: 'Inter', sans-serif;
        }
        .header-print {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 3px double #000;
            padding-bottom: 20px;
        }
        .table-print th {
            background-color: #f8f9fa !important;
            color: #000 !important;
            border: 1px solid #000 !important;
        }
        .table-print td {
            border: 1px solid #000 !important;
            color: #000 !important;
        }
        .total-box {
            margin-top: 30px;
            text-align: right;
        }
        .total-box h4 {
            font-weight: 700;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="container-fluid">
        {{-- Tombol aksi cetak ulang dan tutup halaman (disembunyikan saat dicetak menggunakan kelas .no-print) --}}
        <div class="text-right mb-4 no-print">
            <button onclick="window.print()" class="btn btn-primary"><i class="fa fa-print"></i> Cetak Ulang</button>
            <button onclick="window.close()" class="btn btn-secondary">Tutup Halaman</button>
        </div>

        {{-- Bagian Header Laporan Pendapatan --}}
        <div class="header-print">
            <h2>RENTAL PLAYSTATION</h2>
            <h4>{{ $title }}</h4>
            <p class="mb-0">Sistem Informasi Manajemen Rental PlayStation</p>
        </div>

        {{-- Tabel Laporan Transaksi Pendapatan --}}
        <table class="table table-bordered table-print">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Transaksi</th>
                    <th>Pelanggan</th>
                    <th>PlayStation</th>
                    <th>Durasi Bermain</th>
                    <th>Total Bayar</th>
                    <th>Metode Pembayaran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                {{-- Loop data transaksi sewa yang lunas --}}
                @forelse($payments as $index => $pay)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>TRX-{{ str_pad($pay->rental->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                    <td>{{ $pay->rental->customer->nama }}</td>
                    <td>{{ $pay->rental->playstation->kode_ps }} ({{ $pay->rental->playstation->tipe }})</td>
                    <td>{{ $pay->rental->formatted_durasi }}</td>
                    <td>Rp {{ number_format($pay->jumlah, 0, ',', '.') }}</td>
                    <td>{{ $pay->metode }}</td>
                    <td>{{ $pay->status }}</td>
                </tr>
                @empty
                {{-- Tampilkan baris kosong jika data transaksi tidak tersedia --}}
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Kotak Ringkasan Total Pendapatan Laporan --}}
        <div class="total-box">
            <h4>Total Pendapatan: <span class="text-blue">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span></h4>
        </div>
    </div>

</body>
</html>
