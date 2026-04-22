@extends('adminlte::page')
@section('title', 'Edit Pemasukan')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow" style="max-width: 600px; margin: auto;">
        <div class="card-header">
            <h6 class="font-weight-bold mb-0"><i class="fas fa-edit mr-2"></i>Edit Data Pemasukan</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('pemasukan.update', $pemasukan->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="form-group">
                    <label class="font-weight-bold">Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" class="form-control @error('nama_pelanggan') is-invalid @enderror"
                           value="{{ old('nama_pelanggan', $pemasukan->nama_pelanggan) }}">
                    @error('nama_pelanggan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                           value="{{ old('tanggal', $pemasukan->tanggal) }}">
                    @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Jumlah Pemasukan (Rp)</label>
                    <input type="number" name="jumlah_pemasukan" class="form-control @error('jumlah_pemasukan') is-invalid @enderror"
                           value="{{ old('jumlah_pemasukan', $pemasukan->jumlah_pemasukan) }}">
                    @error('jumlah_pemasukan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Keterangan <span class="text-muted">(opsional)</span></label>
                    <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $pemasukan->keterangan) }}</textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('pemasukan.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop