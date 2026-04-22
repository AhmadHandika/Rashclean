@extends('adminlte::page')

@section('title', 'Edit Customer')

@section('content_header')
    <h1>Edit Customer</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('customer.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_pelanggan">Nama Customer</label>
                    <input type="text" name="nama_pelanggan" class="form-control" id="nama_pelanggan" value="{{ $customer->nama_pelanggan }}" required>
                </div>

                <div class="form-group">
                    <label for="no_hp">No Telepon</label>
                    <input type="text" name="no_hp" class="form-control" id="no_hp" value="{{ $customer->no_hp }}" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <input type="text" name="alamat" class="form-control" id="alamat" value="{{ $customer->alamat }}">
                </div>

                <div class="form-group">
                   <label for="foto">Foto Customer</label>
                    
                     @if($customer->foto)
                      <div class="mb-2">
                            <p class="text-muted">Foto saat ini:</p>
                                <img src="{{ asset('storage/' . $customer->foto) }}" alt="Foto Lama" class="img-thumbnail" style="width: 150px;">
                       </div>
                     @endif

                   <input type="file" name="foto" class="form-control-file @error('foto') is-invalid @enderror" id="foto" accept="image/*">
                      <small class="form-text text-muted">
                         Biarkan kosong jika tidak ingin mengubah foto. Format: JPG, PNG. Max 2MB.
                      </small>
                    
                     @error('foto')
                      <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                      </span>
                     @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('customer.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@stop