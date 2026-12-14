{{--
    Halaman Edit Pelanggan.
    Menampilkan formulir untuk memperbarui data pelanggan yang sudah ada di database.
--}}
@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Edit Pelanggan</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('customer.index') }}">Pelanggan</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Pelanggan</li>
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
                <h4 class="text-blue h4">Form Edit Pelanggan</h4>
                <p>Edit data pelanggan</p>
            </div>
        </div>
        <form action="{{ route('customer.update', $customer->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Nama Lengkap</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" type="text" placeholder="Masukkan nama pelanggan" name="nama" value="{{ old('nama', $customer->nama) }}" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Nomor HP</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" type="text" placeholder="Contoh: 08123456789" name="no_hp" value="{{ old('no_hp', $customer->no_hp) }}" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Alamat</label>
                <div class="col-sm-12 col-md-10">
                    <textarea class="form-control" placeholder="Masukkan alamat lengkap" name="alamat">{{ old('alamat', $customer->alamat) }}</textarea>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-12 col-md-10 offset-md-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('customer.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
