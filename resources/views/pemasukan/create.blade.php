@extends('adminlte::page')
@section('title', 'Tambah Pemasukan')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow" style="max-width: 600px; margin: auto;">
        <div class="card-header">
            <h6 class="font-weight-bold mb-0"><i class="fas fa-plus mr-2"></i>Tambah Data Pemasukan</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('pemasukan.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="font-weight-bold">Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" class="form-control @error('nama_pelanggan') is-invalid @enderror"
                           value="{{ old('nama_pelanggan') }}" placeholder="Masukkan nama pelanggan">
                    @error('nama_pelanggan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                           value="{{ old('tanggal', date('Y-m-d')) }}">
                    @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Jumlah Pemasukan (Rp)</label>
                    <input type="number" name="jumlah_pemasukan" class="form-control @error('jumlah_pemasukan') is-invalid @enderror"
                           value="{{ old('jumlah_pemasukan') }}" placeholder="Contoh: 50000">
                    @error('jumlah_pemasukan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Keterangan <span class="text-muted">(opsional)</span></label>
                    <textarea name="keterangan" class="form-control" rows="3"
                              placeholder="Contoh: Cuci reguler 3kg">{{ old('keterangan') }}</textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('pemasukan.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop