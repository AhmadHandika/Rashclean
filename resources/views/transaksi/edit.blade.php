@extends('adminlte::page')

@section('title', 'Edit Transaksi Laundry')

@section('content_header')
    <h1>Edit Transaksi Laundry</h1>
@stop

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    Form Edit Transaksi: {{ $transaksi->kode_transaksi }}
                </h3>
            </div>

            <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">

                    {{-- Data Customer --}}
                    <h5 class="text-bold mb-3">
                        <i class="fas fa-user mr-2"></i>Data Customer
                    </h5>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Customer <span class="text-danger">*</span></label>
                                <input type="text" name="nama_customer" 
                                       class="form-control @error('nama_customer') is-invalid @enderror" 
                                       value="{{ old('nama_customer', $transaksi->nama_customer) }}"
                                       placeholder="Masukkan nama customer" required>
                                @error('nama_customer')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>No. HP <span class="text-danger">*</span></label>
                                <input type="text" name="no_hp" 
                                       class="form-control @error('no_hp') is-invalid @enderror"
                                       value="{{ old('no_hp', $transaksi->no_hp) }}"
                                       placeholder="Contoh: 081234567890" required>
                                @error('no_hp')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alamat (Opsional)</label>
                        <textarea name="alamat" 
                                  class="form-control @error('alamat') is-invalid @enderror" 
                                  rows="2" 
                                  placeholder="Masukkan alamat customer">{{ old('alamat', $transaksi->alamat) }}</textarea>
                        @error('alamat')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <hr>

                    {{-- Detail Laundry --}}
                    <h5 class="text-bold mb-3">
                        <i class="fas fa-tshirt mr-2"></i>Detail Laundry
                    </h5>

                    {{-- Service --}}
                    <div class="form-group">
                        <label>Pilih Service Laundry <span class="text-danger">*</span></label>
                        <select name="service_id" id="select_service"
                                class="form-control select2" required>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}"
                                    data-harga="{{ $service->harga_per_kilo }}"
                                    {{ old('service_id', $transaksi->service_id) == $service->id ? 'selected' : '' }}>
                                    {{ $service->nama_service }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Info Harga --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Harga per Kg (Info)</label>
                                <input type="text" id="info_harga_text"
                                       class="form-control text-primary text-bold"
                                       readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Harga per Kg (Input)</label>
                                <input type="number" name="harga_per_kilo"
                                       id="harga_per_kilo"
                                       class="form-control"
                                       value="{{ old('harga_per_kilo', $transaksi->harga_per_kilo) }}"
                                       readonly>
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Berat & Total --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Berat Cucian (Kg) <span class="text-danger">*</span></label>
                                <input type="number" step="0.1"
                                       name="berat" id="berat"
                                       class="form-control @error('berat') is-invalid @enderror"
                                       value="{{ old('berat', $transaksi->berat) }}"
                                       required>
                                <small class="text-muted">Contoh: 2.5 Kg</small>
                                @error('berat')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Harga (Rp)</label>
                                <input type="number"
                                       name="total_harga"
                                       id="total_harga"
                                       class="form-control text-bold text-primary"
                                       value="{{ old('total_harga', $transaksi->total_harga) }}"
                                       readonly>
                            </div>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="form-group">
                        <label>Status Laundry <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="proses" {{ old('status', $transaksi->status) == 'proses' ? 'selected' : '' }}>Proses</option>
                            <option value="selesai" {{ old('status', $transaksi->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="diambil" {{ old('status', $transaksi->status) == 'diambil' ? 'selected' : '' }}>Diambil</option>
                        </select>
                    </div>

                    {{-- Keterangan --}}
                    <div class="form-group">
                        <label>Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="2" 
                                  placeholder="Tambahkan catatan khusus jika ada">{{ old('keterangan', $transaksi->keterangan) }}</textarea>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-2"></i>Update Transaksi
                    </button>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    const selectService = document.getElementById('select_service');
    const hargaInput   = document.getElementById('harga_per_kilo');
    const hargaText    = document.getElementById('info_harga_text');
    const beratInput   = document.getElementById('berat');
    const totalInput   = document.getElementById('total_harga');

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(angka);
    }

    function hitungTotal() {
        const harga = parseFloat(hargaInput.value) || 0;
        const berat = parseFloat(beratInput.value) || 0;
        totalInput.value = harga * berat;
    }

    selectService.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        const harga = selected.getAttribute('data-harga') || 0;

        hargaInput.value = harga;
        hargaText.value = formatRupiah(harga);

        hitungTotal();
    });

    beratInput.addEventListener('input', hitungTotal);

    // Init saat load
    document.addEventListener('DOMContentLoaded', function () {
        const selected = selectService.options[selectService.selectedIndex];
        const harga = selected.getAttribute('data-harga') || 0;
        hargaText.value = formatRupiah(harga);
        hitungTotal();
    });
</script>
@stop