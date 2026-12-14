{{--
    Halaman Edit Pengguna.
    Menampilkan formulir untuk memperbarui informasi data login dan peran akses pengguna.
--}}
@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Edit Pengguna</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.index') }}">Pengguna</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Pengguna</li>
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
                <h4 class="text-blue h4">Form Edit Pengguna</h4>
                <p>Edit data login untuk pengguna</p>
            </div>
        </div>
        <form action="{{ route('user.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Nama Pengguna</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" type="text" placeholder="Masukkan nama lengkap" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Email</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" type="email" placeholder="Masukkan alamat email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Password baru</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" type="password" placeholder="Kosongkan jika tidak ingin mengubah password" name="password">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">Role Akses</label>
                <div class="col-sm-12 col-md-10">
                    <select class="custom-select col-12" name="role" required>
                        <option value="Admin" {{ old('role', $user->role) == 'Admin' ? 'selected' : '' }}>Admin</option>
                        <option value="Kasir" {{ old('role', $user->role) == 'Kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="Pemilik" {{ old('role', $user->role) == 'Pemilik' ? 'selected' : '' }}>Pemilik</option>
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-12 col-md-10 offset-md-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
