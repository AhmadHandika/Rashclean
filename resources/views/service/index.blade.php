@extends('adminlte::page')

@section('title', 'Data service')

@section('css')
<style>
/* SEMUA STATE SIDEBAR - TRANSPARAN */

/* Menu aktif biasa */
.sidebar-light-primary .nav-sidebar .nav-link.active {
    background-color: rgba(0, 123, 255, 0.12) !important;
    color: #007bff !important;
    box-shadow: none !important;
}

/* Parent menu ketika dibuka/diklik */
.sidebar-light-primary .nav-sidebar .nav-item.menu-open > .nav-link {
    background-color: rgba(0, 123, 255, 0.12) !important;
    color: #007bff !important;
    box-shadow: none !important;
}

/* Submenu aktif */
.sidebar-light-primary .nav-treeview .nav-link.active {
    background-color: rgba(0, 123, 255, 0.08) !important;
    color: #007bff !important;
}

/* Hover semua menu */
.sidebar-light-primary .nav-sidebar .nav-link:hover,
.sidebar-light-primary .nav-treeview .nav-link:hover {
    background-color: rgba(0, 123, 255, 0.08) !important;
    color: #007bff !important;
}

/*SIDE BAR*/
.main-sidebar {
    position: fixed !important;
    top: 0;
    left: 0;
    height: 100vh;
    overflow-y: auto;
}
</style>
@stop

@section('content_header')
    <h1>Data service</h1>
@stop

@section('content')
    <div class="card">
        {{-- Header dengan Style AdminLTE (Title di kiri, Tools di kanan) --}}
        <div class="card-header">
            <h3 class="card-title">Daftar service</h3>
            <div class="card-tools">
                <a href="{{ route('service.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah service
                </a>
            </div>
        </div>
        
        {{-- Bagian Pencarian & Alert (Diberi padding agar rapi) --}}
        <div class="card-body pb-0">
            <form action="{{ route('service.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama service" value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </div>
                </div>
            </form>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
        </div>

        {{-- Bagian Tabel (Style disamakan dengan Data Guru: p-0, table-hover, text-nowrap) --}}
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th style="width: 10px">No</th>
                        <th>Nama service</th>
                        <th>Harga Per KG</th>
                        <th>Estimasi</th>
                        <th>Deskripsi</th> 
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $key => $service)
                    <tr>
                        <td>{{ $services->firstItem() + $key }}</td>
                        <td>{{ $service->nama_service }}</td>
                        <td>{{ $service->harga_per_kilo }}</td>
                        <td>{{ $service->estimasi }}</td>
                        <td>{{ $service->deskripsi }}</td> 
                        <td>
                            {{-- Tombol Aksi disinkronkan stylenya (btn-sm, icon only) --}}
                            <a class="btn btn-info btn-sm" href="{{ route('service.show', $service->id) }}" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('service.edit', $service->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('service.destroy', $service->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Data tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@stop