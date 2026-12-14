{{--
    Halaman Edit TV.
    Menampilkan formulir untuk memperbarui nomor TV dan status unit TV.
--}}
@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Edit TV</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('tv.index') }}">Data TV</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit TV</li>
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
                <h4 class="text-blue h4">Form Edit TV</h4>
                <p>Ubah detail nomor TV</p>
            </div>
        </div>
        <form action="{{ route('tv.update', $tv->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Nomor TV</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" type="text" placeholder="Contoh: TV 01" name="nomor_tv" value="{{ old('nomor_tv', $tv->nomor_tv) }}" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Status</label>
                <div class="col-sm-12 col-md-10">
                    <select class="custom-select col-12" name="status" required>
                        <option value="Tersedia" {{ old('status', $tv->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Digunakan" {{ old('status', $tv->status) == 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
                        <option value="Maintenance" {{ old('status', $tv->status) == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-12 col-md-10 offset-md-2">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('tv.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
