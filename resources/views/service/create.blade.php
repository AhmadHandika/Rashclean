@extends('adminlte::page')

@section('title', 'Tambah Service')

@section('content_header')
    <h1>Tambah Service</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
             <form action="{{ route('service.store') }}" method="POST" enctype="multipart/form-data">
                @csrf 

                <div class="form-group">
                    <label for="nama_service">Nama service</label>
                    <input type="text" name="nama_service" class="form-control @error('nama_service') is-invalid @enderror" id="nama_service" required  placeholder="(Cuci biasa, Cuci + Gosok, Cuci Karpet)" value="{{ old('nama_service') }}">
                    @error('nama_service')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="harga_per_kilo">Harga Per KG</label>
                    <input type="text" name="harga_per_kilo" class="form-control @error('harga_per_kilo') is-invalid @enderror" id="harga_per_kilo" required value="{{ old('harga_per_kilo') }}">
                    @error('harga_per_kilo')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="estimasi">Estimasi</label>
                    <input type="text" name="estimasi" class="form-control @error('estimasi') is-invalid @enderror" id="estimasi" required value="{{ old('estimasi') }}">
                    @error('estimasi')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <input type="text" name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" value="{{ old('deskripsi') }}">
                    @error('deskripsi')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('service.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@stop