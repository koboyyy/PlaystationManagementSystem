@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Profil Pengguna</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pengaturan Profil</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Informasi profil Anda berhasil diperbarui.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('status') === 'password-updated')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Password Anda berhasil diubah.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Update Profile Card -->
        <div class="col-md-6 col-sm-12 mb-30">
            <div class="pd-20 card-box height-100-p">
                <div class="clearfix mb-20">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Informasi Profil</h4>
                        <p class="text-muted">Perbarui nama lengkap dan alamat email akun Anda.</p>
                    </div>
                </div>
                
                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input class="form-control" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                    </div>

                    <div class="form-group">
                        <label>Alamat Email</label>
                        <input class="form-control" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                    </div>

                    <div class="form-group mb-0">
                        <button type="submit" class="btn btn-primary px-4"><i class="fa fa-save"></i> Simpan Profil</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Update Password Card -->
        <div class="col-md-6 col-sm-12 mb-30">
            <div class="pd-20 card-box height-100-p">
                <div class="clearfix mb-20">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Ubah Password</h4>
                        <p class="text-muted">Pastikan akun Anda menggunakan password yang aman dan acak.</p>
                    </div>
                </div>
                
                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="form-group">
                        <label>Password Saat Ini</label>
                        <input class="form-control" type="password" name="current_password" required autocomplete="current-password">
                    </div>

                    <div class="form-group">
                        <label>Password Baru</label>
                        <input class="form-control" type="password" name="password" required autocomplete="new-password">
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input class="form-control" type="password" name="password_confirmation" required autocomplete="new-password">
                    </div>

                    <div class="form-group mb-0">
                        <button type="submit" class="btn btn-warning px-4 text-white"><i class="fa fa-key"></i> Perbarui Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
