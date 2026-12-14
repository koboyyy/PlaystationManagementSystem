{{--
    Halaman Pengaturan Tarif PlayStation.
    Menyajikan daftar tarif tipe PlayStation yang bisa diedit langsung secara massal, serta form tambah tipe PS baru.
--}}
@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Pengaturan Tarif PlayStation</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pengaturan Tarif</li>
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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{--tarif--}}
    
    <div class="row">
        <div class="col-md-8 col-sm-12 mb-30">
            <div class="pd-20 card-box">
                <div class="clearfix mb-20">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Tarif per Jam berdasarkan Tipe PS</h4>
                        <p class="text-muted">Perubahan tarif di sini akan otomatis memperbarui harga rental unit PlayStation yang bersangkutan.</p>
                    </div>
                </div>

                <form action="{{ route('tarif.update') }}" method="POST">
                    @csrf

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="40%">Tipe PlayStation</th>
                                <th width="40%">Tarif per Jam (Rp)</th>
                                <th width="20%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tariffs as $index => $t)
                            <tr>
                                <td>
                                    <h5 class="weight-600">{{ $t->tipe_ps }}</h5>
                                    <input type="hidden" name="tariffs[{{ $index }}][id]" value="{{ $t->id }}">
                                </td>
                                <td>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="number" class="form-control" name="tariffs[{{ $index }}][tarif]" value="{{ (int)$t->tarif }}" min="0" required>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-sm" onclick="event.preventDefault(); if(confirm('Apakah Anda yakin ingin menghapus tipe PlayStation {{ $t->tipe_ps }}?')) { document.getElementById('delete-tariff-{{ $t->id }}').submit(); }" title="Hapus Tipe PS">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="text-right pt-10">
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="fa fa-save"></i> Simpan Pengaturan
                        </button>
                    </div>
                </form>

                @foreach($tariffs as $t)
                <form id="delete-tariff-{{ $t->id }}" action="{{ route('tarif.destroy', $t->id) }}" method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>
                @endforeach
            </div>
        </div>

        <div class="col-md-4 col-sm-12">
            <!-- Add New Type Card -->
            <div class="pd-20 card-box mb-30">
                <h5 class="text-blue h5 mb-20">Tambah Tipe PlayStation</h5>
                <form action="{{ route('tarif.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Tipe PlayStation</label>
                        <input class="form-control" type="text" name="tipe_ps" placeholder="Contoh: PS5 PRO, PS VR" required>
                    </div>
                    <div class="form-group">
                        <label>Tarif per Jam (Rp)</label>
                        <div class="input-group">
                            <input class="form-control" type="number" name="tarif" min="0" placeholder="Contoh: 12000" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fa fa-plus"></i> Tambah Tipe PS
                    </button>
                </form>
            </div>

            <!-- Catatan Tarif Info Box -->
            <div class="pd-20 card-box bg-light-blue text-blue mb-30" style="border: 1px solid rgba(27, 0, 255, 0.1);">
                <h5 class="h5 text-blue mb-15"><i class="fa fa-info-circle"></i> Catatan Tarif</h5>
                <p class="font-14" style="line-height: 1.6;">
                    * Mengubah tarif tipe PS (misalnya PS5 dari 10.000 menjadi 12.000) akan secara otomatis memperbarui kolom tarif per jam dari <strong>semua unit PS5</strong> yang ada di database.
                </p>
                <p class="font-14" style="line-height: 1.6;">
                    * Rental yang sedang berjalan <strong>tidak akan terpengaruh</strong> oleh perubahan tarif tengah jalan untuk menghindari kebingungan tagihan pelanggan. Tarif baru hanya berlaku untuk sesi rental baru yang dimulai setelah perubahan ini disimpan.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
