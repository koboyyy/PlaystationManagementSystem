{{--
    Halaman Daftar PlayStation.
    Menampilkan daftar seluruh unit PlayStation beserta TV terhubung, tarif, status, dan opsi pengeditan/penghapusan.
--}}
@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Data PlayStation</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data PlayStation</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 col-sm-12 text-right">
                <a class="btn btn-primary" href="{{ route('playstation.create') }}">
                    <i class="fa fa-plus"></i> Tambah PlayStation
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
            <h4 class="text-blue h4">Daftar PlayStation</h4>
        </div>
        <div class="pb-20">
            <table class="table hover multiple-select-row data-table-export nowrap">
                <thead>
                    <tr>
                        <th class="table-plus datatable-nosort">No</th>
                        <th>Kode PS</th>
                        <th>Nama PlayStation</th>
                        <th>Tipe</th>
                        <th>TV Terhubung</th>
                        <th>Tarif Per Jam</th>
                        <th>Status</th>
                        <th class="datatable-nosort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($playstations as $index => $ps)
                    <tr>
                        <td class="table-plus">{{ $index + 1 }}</td>
                        <td><span class="badge badge-secondary">{{ $ps->kode_ps }}</span></td>
                        <td>{{ $ps->nama_ps }}</td>
                        <td><span class="badge badge-info">{{ $ps->tipe }}</span></td>
                        <td>
                            @if($ps->tv)
                                <span class="badge badge-primary">{{ $ps->tv->nomor_tv }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($ps->tarif_per_jam, 0, ',', '.') }}</td>
                        <td>
                            @if($ps->status == 'Tersedia')
                                <span class="badge badge-success">Tersedia</span>
                            @elseif($ps->status == 'Digunakan')
                                <span class="badge badge-warning">Digunakan</span>
                            @else
                                <span class="badge badge-danger">Maintenance</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('playstation.edit', $ps->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('playstation.destroy', $ps->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data PlayStation ini?')" title="Hapus">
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
