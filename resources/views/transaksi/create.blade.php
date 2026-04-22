@extends('adminlte::page')

@section('title', 'Tambah Transaksi Laundry')

@section('content_header')
    <h1>Tambah Transaksi Laundry</h1>
@stop

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Transaksi Laundry</h3>
            </div>

            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf
                <div class="card-body">

                    {{-- Data Customer --}}
                    <h5 class="text-bold mb-3">
                        <i class="fas fa-user mr-2"></i>Data Customer
                    </h5>

                    {{-- Baris 1: Nama & No HP --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Customer <span class="text-danger">*</span></label>
                                <input type="text" name="nama_customer"
                                       class="form-control @error('nama_customer') is-invalid @enderror"
                                       value="{{ old('nama_customer') }}"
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
                                       value="{{ old('no_hp') }}"
                                       placeholder="Contoh: 081234567890" required>
                                @error('no_hp')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Baris 2: Akun Customer & Alamat --}}
                    <div class="row">
                        <div class="col-md-6">
                            {{-- ✅ Dropdown customer diperbaiki di sini --}}
                            <div class="form-group">
                                <label for="user_id">
                                    <i class="fas fa-user-tag mr-1"></i>
                                    Akun Customer (Opsional)
                                </label>
                                <select name="user_id" id="user_id" class="form-control">
                                    <option value="">-- Tanpa akun --</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}"
                                            {{ old('user_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }} — {{ $customer->email }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i>
                                    Pilih akun agar poin masuk ke customer terdaftar
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Alamat (Opsional)</label>
                                <textarea name="alamat"
                                          class="form-control @error('alamat') is-invalid @enderror"
                                          rows="3"
                                          placeholder="Masukkan alamat customer">{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr>

                    {{-- Detail Laundry --}}
                    <h5 class="text-bold mb-3">
                        <i class="fas fa-tshirt mr-2"></i>Detail Laundry
                    </h5>

                    <div class="form-group">
                        <label>Pilih Service Laundry <span class="text-danger">*</span></label>
                        <select name="service_id" id="select_service" class="form-control select2" required>
                            <option value="">-- Pilih Service --</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}"
                                    data-harga="{{ $service->harga_per_kilo }}"
                                    {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                    {{ $service->nama_service }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Harga per Kg</label>
                                <input type="text" id="info_harga_text" class="form-control text-primary text-bold"
                                       readonly placeholder="Rp 0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Harga per Kg (Input)</label>
                                <input type="number" name="harga_per_kilo" id="harga_per_kilo"
                                       class="form-control" readonly>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Berat Cucian (Kg) <span class="text-danger">*</span></label>
                                <input type="number" step="0.1" name="berat" id="berat"
                                       class="form-control @error('berat') is-invalid @enderror"
                                       value="{{ old('berat') }}" required>
                                <small class="text-muted">Contoh: 2.5 Kg</small>
                                @error('berat')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Harga (Rp)</label>
                                <input type="number" name="total_harga" id="total_harga"
                                       class="form-control text-bold text-primary" readonly>
                            </div>
                        </div>
                    </div>

                    {{-- ✅ Preview poin yang akan didapat --}}
                    <div id="preview_poin" class="callout callout-warning" style="display:none;">
                        <h6><i class="fas fa-coins mr-1"></i> Estimasi Poin</h6>
                        <p class="mb-0">
                            Customer akan mendapat
                            <strong id="jumlah_poin" class="text-warning">0</strong> poin
                            dari transaksi ini
                            <small class="text-muted">(setiap Rp 50.000 = 1 poin)</small>
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Status Laundry <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="proses"   {{ old('status') == 'proses'   ? 'selected' : '' }}>Proses</option>
                            <option value="selesai"  {{ old('status') == 'selesai'  ? 'selected' : '' }}>Selesai</option>
                            <option value="diambil"  {{ old('status') == 'diambil'  ? 'selected' : '' }}>Diambil</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="2"
                                  placeholder="Tambahkan catatan khusus jika ada">{{ old('keterangan') }}</textarea>
                    </div>

                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Simpan Transaksi
                    </button>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

@stop

@section('js')
<script>
    const selectService = document.getElementById('select_service');
    const hargaInput    = document.getElementById('harga_per_kilo');
    const hargaText     = document.getElementById('info_harga_text');
    const beratInput    = document.getElementById('berat');
    const totalInput    = document.getElementById('total_harga');
    const userSelect    = document.getElementById('user_id');
    const previewPoin   = document.getElementById('preview_poin');
    const jumlahPoin    = document.getElementById('jumlah_poin');

    selectService.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        const harga    = selected.getAttribute('data-harga') || 0;

        hargaInput.value = harga;
        hargaText.value  = new Intl.NumberFormat('id-ID', {
            style: 'currency', currency: 'IDR'
        }).format(harga);

        hitungTotal();
    });

    beratInput.addEventListener('input', hitungTotal);
    userSelect.addEventListener('change', updatePreviewPoin);

    function hitungTotal() {
        const harga = parseFloat(hargaInput.value) || 0;
        const berat = parseFloat(beratInput.value) || 0;
        totalInput.value = harga * berat;
        updatePreviewPoin();
    }

    function updatePreviewPoin() {
        const total    = parseFloat(totalInput.value) || 0;
        const hasUser  = userSelect.value !== '';
        const poin     = Math.floor(total / 50000);

        if (hasUser && poin > 0) {
            jumlahPoin.textContent = poin;
            previewPoin.style.display = 'block';
        } else {
            previewPoin.style.display = 'none';
        }
    }

    window.addEventListener('DOMContentLoaded', function () {
        if (selectService.value) {
            selectService.dispatchEvent(new Event('change'));
        }
    });
</script>
@stop