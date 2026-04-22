@extends('adminlte::page')

@section('title', 'Edit Service')

@section('content_header')
    <h1>Edit Service</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('service.update', $service->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_service">Nama Service</label>
                    <input type="text" name="nama_service" class="form-control" id="nama_service" value="{{ $service->nama_service }}" required>
                </div>

                <div class="form-group">
                    <label for="harga_per_kilo">Harga Per KG</label>
                    <input type="text" name="harga_per_kilo" class="form-control" id="harga_per_kilo" value="{{ $service->harga_per_kilo }}" required>
                </div>


                <div class="form-group">
                    <label for="estimasi">Estimasi</label>
                    <input type="text" name="estimasi" class="form-control" id="estimasi" value="{{ $service->estimasi }}">
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <input type="text" name="deskripsi" class="form-control" id="deskripsi" value="{{ $service->deskripsi }}">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('service.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@stop