@extends('adminlte::page')

@section('title', 'Guest Dashboard')

@section('css')
<style>
.hero-bg {
    height: 420px;
    background-image: url('vendor/adminlte/dist/img/dashboard-laundry.png');
    background-size: cover;
    background-position: center;
    position: relative;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.6);
}

.hero-card {
    margin-top: -90px;
}

.icon-circle {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: auto;
    font-size: 22px;
}

.laundry-now-section {
    margin-top: 60px;
    margin-bottom: 40px;
}

.laundry-now-card {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 15px;
    padding: 40px;
    color: white;
}

.btn-order-now {
    background: white;
    color: #667eea;
    font-weight: bold;
    padding: 12px 35px;
    border-radius: 25px;
}
</style>
@stop

@section('content')

{{-- ALERT UNTUK GUEST --}}
@guest
<div class="container mt-3">
    <div class="alert alert-warning text-center shadow-sm">
        <i class="fas fa-info-circle"></i>
        Silakan login atau register terlebih dahulu untuk menggunakan layanan laundry.
    </div>
</div>
@endguest

{{-- HERO --}}
<div class="position-relative mb-5">
    <div class="hero-bg d-flex align-items-center">
        <div class="hero-overlay"></div>

        <div class="container text-center text-white position-relative">
            <h1 class="font-weight-bold">Cuci Bersih, Hidup Lebih Rapi</h1>
            <p>Pakaian bersih bikin hidup lebih nyaman</p>

            {{-- CTA LOGIN --}}
            @guest
            <div class="mt-4">
                <a href="{{ route('login') }}" class="btn btn-primary mr-2" style="border-radius:25px;">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-light" style="border-radius:25px;">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            </div>
            @endguest
        </div>
    </div>

    {{-- CARD INFO --}}
    <div class="container hero-card">
        <div class="row">
            <div class="col-md-4">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <div class="icon-circle bg-danger mb-3"><i class="fas fa-award"></i></div>
                        <h5>Kualitas Terjamin</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <div class="icon-circle bg-primary mb-3"><i class="fas fa-clock"></i></div>
                        <h5>Layanan Cepat</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <div class="icon-circle bg-success mb-3"><i class="fas fa-hands-helping"></i></div>
                        <h5>Pelayanan Ramah</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- LAUNDRY NOW --}}
<div class="container laundry-now-section">
    <div class="laundry-now-card">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2>Laundry Sekarang!</h2>
                <p>Pakaian kotor? Serahkan pada kami.</p>

                {{-- BUTTON DINAMIS --}}
                @guest
                <a href="{{ route('login') }}" class="btn btn-order-now">
                    <i class="fas fa-lock"></i> Login untuk Pesan
                </a>
                <p class="mt-2" style="font-size:13px;">
                    Harus login dulu ya 🙂
                </p>
                @else
                <a href="{{ route('transaksi.create') }}" class="btn btn-order-now">
                    <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                </a>
                @endguest

            </div>

            <div class="col-md-4 text-center">
                <i class="fas fa-soap" style="font-size:70px;"></i>
            </div>
        </div>
    </div>
</div>

@stop