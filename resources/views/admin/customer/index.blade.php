{{--
    Halaman Daftar Pelanggan.
    Menampilkan tabel data seluruh pelanggan beserta tombol aksi (riwayat rental, edit, hapus).
--}}
@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Pelanggan</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pelanggan</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 col-sm-12 text-right">
                <a class="btn btn-primary" href="{{ route('customer.create') }}">
                    <i class="fa fa-plus"></i> Tambah Pelanggan
                </a>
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

    <div class="card-box mb-30">
        <div class="pd-20">
            <h4 class="text-blue h4">Daftar Pelanggan</h4>
        </div>
        <div class="pb-20">
            <table class="table hover multiple-select-row data-table-export nowrap">
                <thead>
                    <tr>
                        <th class="table-plus datatable-nosort">No</th>
                        <th>Nama Pelanggan</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                        <th class="datatable-nosort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $index => $c)
                    <tr>
                        <td class="table-plus">{{ $index + 1 }}</td>
                        <td><strong>{{ $c->nama }}</strong></td>
                        <td>{{ $c->no_hp }}</td>
                        <td>{{ $c->alamat ?? '-' }}</td>
                        <td>
                            <a href="{{ route('customer.show', $c->id) }}" class="btn btn-info btn-sm" title="Riwayat Rental">
                                <i class="fa fa-history"></i> Riwayat
                            </a>
                            <a href="{{ route('customer.edit', $c->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('customer.destroy', $c->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini? Semua data riwayat rentalnya juga akan terhapus.')" title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
