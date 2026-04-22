@extends('adminlte::page')

@section('title', 'Tambah Customer')

@section('content_header')
    <h1>Tambah Customer</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
             <form action="{{ route('customer.store') }}" method="POST" enctype="multipart/form-data">
                @csrf 

                <div class="form-group">
                    <label for="nama_pelanggan">Nama Customer</label>
                    <input type="text" name="nama_pelanggan" class="form-control @error('nama_pelanggan') is-invalid @enderror" id="nama_pelanggan" required value="{{ old('nama_pelanggan') }}">
                    @error('nama_pelanggan')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="no_hp">No Telepon</label>
                    <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" id="no_hp" required placeholder="08XX XXXX XXX" value="{{ old('no_hp') }}">
                    @error('no_hp')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror" id="alamat" required value="{{ old('alamat') }}">
                    @error('alamat')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="foto">Foto</label>
                    <input type="file" name="foto" class="form-control-file @error('foto') is-invalid @enderror" id="foto" accept="image/*">
                     <small class="form-text form-muted">Format: JPG, JPEG, PNG. Maksimal 2MB.</small>
                        @error('foto')
                              <span class="text-danger" role="alert">
                                 <strong>{{ $message }}</strong>
                              </span>
                        @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('customer.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@stop