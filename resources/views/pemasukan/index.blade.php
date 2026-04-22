@extends('adminlte::page')
@section('title', 'Data Pemasukan Pelanggan')

@section('css')
<style>
.stat-card { border-radius: 15px; padding: 25px; color: white; border: none; }
.stat-card .stat-icon { font-size: 40px; opacity: 0.8; }
.stat-card .stat-number { font-size: 32px; font-weight: 800; }
.stat-card .stat-label { font-size: 14px; opacity: 0.9; }
.badge-proses  { background: #ffc107; color: #000; }
.badge-selesai { background: #17a2b8; color: #fff; }
.badge-diambil { background: #28a745; color: #fff; }

.stat-icon {
    font-size: 40px;
    opacity: 0.8;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;  /* <-- ini yang mencegah meluber */
}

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

@section('content')
<div class="container-fluid py-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- STAT CARDS --}}
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="stat-card card" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Pelanggan</div>
                        <div class="stat-number">{{ $totalPelanggan }}</div>
                    </div>
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="stat-card card" style="background: linear-gradient(135deg, #11998e, #38ef7d);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Pemasukan</div>
                        <div class="stat-number">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                    </div>
                    <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER --}}
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('pemasukan.index') }}" class="row align-items-end">
                <div class="col-md-4 mb-2">
                    <label class="font-weight-bold text-sm">Cari Pelanggan</label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Nama pelanggan..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3 mb-2">
                    <label class="font-weight-bold text-sm">Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control" value="{{ request('dari') }}">
                </div>
                <div class="col-md-3 mb-2">
                    <label class="font-weight-bold text-sm">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control" value="{{ request('sampai') }}">
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="font-weight-bold mb-0">
                <i class="fas fa-table mr-2"></i>Data Pemasukan Pelanggan
            </h6>
            <a href="{{ route('pemasukan.exportPdf', request()->query()) }}" class="btn btn-danger btn-sm">
                <i class="fas fa-file-pdf mr-1"></i> Export PDF
            </a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th width="50">No</th>
                        <th>Kode Transaksi</th>
                        <th>Nama Pelanggan</th>
                        <th>No HP</th>
                        <th>Berat (kg)</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $i => $item)
                    <tr>
                        <td>{{ $data->firstItem() + $i }}</td>
                        <td><span class="badge badge-secondary">{{ $item->kode_transaksi }}</span></td>
                        <td>{{ $item->nama_customer }}</td>
                        <td>{{ $item->no_hp }}</td>
                        <td>{{ $item->berat }} kg</td>
                        <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge badge-{{ $item->status }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data pemasukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop