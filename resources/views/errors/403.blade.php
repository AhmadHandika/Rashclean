@extends('adminlte::page')

@section('title', 'Terima Kasih!')

@section('content_header')
@stop

@section('css')
<style>
.thankyou-page {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 70vh;
    text-align: center;
}

.thankyou-icon-wrap {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg, #11998e, #38ef7d);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    font-size: 55px;
    color: white;
    box-shadow: 0 10px 30px rgba(17, 153, 142, 0.4);
    animation: popIn 0.6s ease;
}

@keyframes popIn {
    0%   { transform: scale(0); opacity: 0; }
    70%  { transform: scale(1.1); }
    100% { transform: scale(1); opacity: 1; }
}

.thankyou-title {
    font-size: 32px;
    font-weight: 800;
    color: #2d3748;
    margin-bottom: 10px;
}

.thankyou-subtitle {
    font-size: 16px;
    color: #718096;
    margin-bottom: 30px;
    line-height: 1.8;
}

.thankyou-badge {
    display: inline-block;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 8px 20px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 30px;
    letter-spacing: 1px;
}

.btn-back {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 12px 35px;
    border-radius: 25px;
    font-weight: bold;
    font-size: 15px;
    border: none;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    display: inline-block;
}

.btn-back:hover {
    color: white;
    text-decoration: none;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
}

.stars {
    color: #ffc107;
    font-size: 28px;
    margin-bottom: 15px;
    animation: fadeIn 1s ease 0.4s both;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>
@stop

@section('content')
<div class="thankyou-page">

    {{-- ICON --}}
    <div class="thankyou-icon-wrap">
        <i class="fas fa-heart"></i>
    </div>

    {{-- BINTANG --}}
    <div class="stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
    </div>

    {{-- BADGE --}}
    <div class="thankyou-badge">
        <i class="fas fa-soap mr-1"></i> RashClean Laundry
    </div>

    {{-- JUDUL --}}
    <h1 class="thankyou-title">Terima Kasih! 🎉</h1>

    {{-- SUBJUDUL --}}
    <p class="thankyou-subtitle">
        Pakaian Anda sudah kami terima dengan baik. <br>
        Kami akan memproses laundry Anda dengan <strong>penuh perhatian</strong> <br>
        agar hasilnya <strong>bersih, wangi, dan rapi</strong>. 🧺
    </p>

    {{-- TOMBOL KEMBALI --}}
    <a href="{{ url('/dashboard') }}" class="btn-back">
        <i class="fas fa-home mr-2"></i> Kembali ke Dashboard
    </a>

</div>
@stop