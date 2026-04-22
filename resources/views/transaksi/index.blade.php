@extends('adminlte::page')

@section('title', 'Data Transaksi')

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

</style>
@stop

@section('content_header')
    <h1>Riwayat Transaksi Laundry</h1>
@stop

@section('content')
<section class="content">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                {{ session('info') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Transaksi</h3>
                <div class="card-tools">
                    <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Transaksi
                    </a>
                </div>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Nama Customer</th>
                            <th>No. HP</th>
                            <th>Service</th>
                            <th>Berat (Kg)</th>
                            <th>Harga / Kg</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $trx)
                        <tr>
                            <td>{{ $loop->iteration + ($transaksis->currentPage() - 1) * $transaksis->perPage() }}</td>
                            <td><strong>{{ $trx->kode_transaksi }}</strong></td>
                            <td>{{ $trx->nama_customer }}</td>
                            <td>{{ $trx->no_hp }}</td>
                            <td>{{ $trx->service->nama_service }}</td>
                            <td>{{ $trx->berat }} Kg</td>
                            <td>Rp {{ number_format($trx->harga_per_kilo, 0, ',', '.') }}</td>
                            <td>
                                <strong class="text-success">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</strong>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($trx->status == 'selesai') badge-success
                                    @elseif($trx->status == 'proses') badge-warning
                                    @elseif($trx->status == 'diambil') badge-info
                                    @else badge-secondary
                                    @endif">
                                    {{ ucfirst($trx->status) }}
                                </span>
                            </td>
                            <td>{{ $trx->created_at->format('d-m-Y H:i') }}</td>
                            <td>
                                <!-- Tombol Cetak Struk -->
                                <a href="{{ route('transaksi.cetak', $trx->id) }}" 
                                class="btn btn-info btn-sm"
                                title="Cetak Struk"
                                target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>

                                @if($trx->status !== 'selesai')
                                    <form action="{{ route('transaksi.selesai', $trx->id) }}"
                                        method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-success btn-sm"
                                                onclick="return confirm('Selesaikan transaksi ini?')"
                                                title="Selesaikan">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                <a href="{{ route('transaksi.edit', $trx->id) }}" 
                                   class="btn btn-warning btn-sm"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('transaksi.destroy', $trx->id) }}"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-danger btn-sm"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center">Belum ada data transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@stop