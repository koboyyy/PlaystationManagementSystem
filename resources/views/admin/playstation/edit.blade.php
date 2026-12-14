{{--
    Halaman Edit PlayStation.
    Menampilkan formulir untuk memperbarui detail data unit PlayStation.
--}}
@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Edit PlayStation</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('playstation.index') }}">Data PlayStation</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit PlayStation</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="pd-20 card-box mb-30">
        <div class="clearfix mb-20">
            <div class="pull-left">
                <h4 class="text-blue h4">Form Edit PlayStation</h4>
                <p>Edit detail unit PlayStation</p>
            </div>
        </div>
        <form action="{{ route('playstation.update', $playstation->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Kode PlayStation</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" type="text" placeholder="Contoh: PS5-01" name="kode_ps" value="{{ old('kode_ps', $playstation->kode_ps) }}" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Nama PlayStation</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" type="text" placeholder="Contoh: Sony PlayStation 5 Disc Edition" name="nama_ps" value="{{ old('nama_ps', $playstation->nama_ps) }}" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Tipe PlayStation</label>
                <div class="col-sm-12 col-md-10">
                    <select class="custom-select col-12" name="tipe" required>
                        @foreach($tariffs as $t)
                            <option value="{{ $t->tipe_ps }}" {{ old('tipe', $playstation->tipe) == $t->tipe_ps ? 'selected' : '' }}>
                                {{ $t->tipe_ps }} (Tarif: Rp {{ number_format($t->tarif, 0, ',', '.') }}/jam)
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Status</label>
                <div class="col-sm-12 col-md-10">
                    <select class="custom-select col-12" name="status" required>
                        <option value="Tersedia" {{ old('status', $playstation->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Digunakan" {{ old('status', $playstation->status) == 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
                        <option value="Maintenance" {{ old('status', $playstation->status) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">TV Terhubung</label>
                <div class="col-sm-12 col-md-10">
                    <select class="custom-select col-12" name="tv_id">
                        <option value="" {{ old('tv_id', $playstation->tv_id) == null ? 'selected' : '' }}>-- Tidak Terhubung / Bebas --</option>
                        @foreach($tvs as $tv)
                            <option value="{{ $tv->id }}" {{ old('tv_id', $playstation->tv_id) == $tv->id ? 'selected' : '' }}>
                                {{ $tv->nomor_tv }} (Status: {{ $tv->status }})
                            </option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">Hubungkan PlayStation ini ke TV tertentu secara permanen (Kosongkan jika tipe Playbox/bawa pulang)</small>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-12 col-md-10 offset-md-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('playstation.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
