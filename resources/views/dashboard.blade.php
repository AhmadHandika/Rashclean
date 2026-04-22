@extends('adminlte::page')

@section('title', 'Dashboard')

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
    transition: all 0.3s ease;
}

.card {
    transition: all 0.3s ease;
    cursor: pointer;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.25);
}

.card:hover .icon-circle {
    transform: scale(1.1);
}

.laundry-now-section {
    margin-top: 60px;
    margin-bottom: 40px;
}

.laundry-now-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 40px;
    color: white;
    position: relative;
    overflow: hidden;
}

.laundry-now-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
}

.laundry-now-card::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -5%;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
}

.laundry-now-content {
    position: relative;
    z-index: 1;
}

.btn-order-now {
    background: white;
    color: #667eea;
    font-weight: bold;
    padding: 12px 35px;
    border-radius: 25px;
    border: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.btn-order-now:hover {
    background: #f8f9fa;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
}

.washing-icon {
    font-size: 80px;
    opacity: 0.9;
}

.sidebar-light-primary .nav-sidebar .nav-link.active {
    background-color: rgba(0, 123, 255, 0.12) !important;
    color: #007bff !important;
    box-shadow: none !important;
}

.sidebar-light-primary .nav-sidebar .nav-item.menu-open > .nav-link {
    background-color: rgba(0, 123, 255, 0.12) !important;
    color: #007bff !important;
    box-shadow: none !important;
}

.sidebar-light-primary .nav-treeview .nav-link.active {
    background-color: rgba(0, 123, 255, 0.08) !important;
    color: #007bff !important;
}

.sidebar-light-primary .nav-sidebar .nav-link:hover,
.sidebar-light-primary .nav-treeview .nav-link:hover {
    background-color: rgba(0, 123, 255, 0.08) !important;
    color: #007bff !important;
}

/* LAYANAN */
.layanan-section {
    padding: 60px 0;
    background: #f8f9fa;
}

.layanan-card {
    border-radius: 15px;
    border: none;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.layanan-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.15);
}

.layanan-icon-bg {
    padding: 50px 30px;  /* tambah padding atas bawah */
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 45px;
    color: white;
    height: 140px; /* fixed height */
}

.layanan-card-body {
    padding: 20px;
    text-align: center;
}

/* STATS */
.stats-section {
    background: linear-gradient(135deg, #2d3748 0%, #1a202c 100%);
    padding: 60px 0;
    color: white;
}

.stat-item {
    text-align: center;
    padding: 20px;
}

.stat-number {
    font-size: 48px;
    font-weight: 800;
    color: #667eea;
    line-height: 1;
}

.stat-label {
    font-size: 15px;
    color: rgba(255,255,255,0.7);
    margin-top: 8px;
}

.stat-icon {
    font-size: 30px;
    margin-bottom: 10px;
    opacity: 0.8;
}

/* LOKASI */
.lokasi-section {
    padding: 60px 0;
    background: white;
}

.lokasi-card {
    border-radius: 15px;
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
}

.lokasi-info-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 20px;
}

.lokasi-info-icon {
    width: 45px;
    height: 45px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    flex-shrink: 0;
    margin-right: 15px;
}

/* TESTIMONI */
.testimoni-section {
    padding: 60px 0;
    background: #f8f9fa;
}

.testimoni-card {
    border-radius: 15px;
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    padding: 25px;
    transition: all 0.3s ease;
}

.testimoni-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.testimoni-avatar {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: white;
    font-weight: bold;
    flex-shrink: 0;
}

.star-rating {
    color: #ffc107;
    font-size: 14px;
}

/* KONTAK */
.kontak-section {
    padding: 60px 0;
    background: white;
}

.kontak-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 50px 40px;
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.kontak-card::before {
    content: '';
    position: absolute;
    top: -60%;
    right: -10%;
    width: 350px;
    height: 350px;
    background: rgba(255,255,255,0.07);
    border-radius: 50%;
}

.kontak-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.15);
    color: white;
    padding: 12px 25px;
    border-radius: 25px;
    text-decoration: none;
    margin: 5px;
    transition: all 0.3s ease;
    font-size: 15px;
}

.kontak-link:hover {
    background: rgba(255,255,255,0.28);
    color: white;
    text-decoration: none;
    transform: translateY(-3px);
}

/*SIDE BAR*/
.main-sidebar {
    position: fixed !important;
    top: 0;
    left: 0;
    height: 100vh;
    overflow-y: auto;
}
</style>
@stop


@section('content')

{{-- HERO SECTION --}}
<div class="position-relative mb-5">
    <div class="hero-bg d-flex align-items-center">
        <div class="hero-overlay"></div>
        <div class="container position-relative text-center text-white">
            <h1 class="font-weight-bold">Cuci Bersih, Hidup Lebih Rapi</h1>
            <p class="mt-2">Pakaian yang bersih mencerminkan semangat yang positif.</p>
        </div>
    </div>

    <div class="container hero-card">
        <div class="row">
            <div class="col-md-4">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <div class="icon-circle bg-danger mb-3"><i class="fas fa-award"></i></div>
                        <h5 class="font-weight-bold">Kualitas Terjamin</h5>
                        <p class="text-muted text-sm">Peralatan modern & ramah lingkungan.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <div class="icon-circle bg-primary mb-3"><i class="fas fa-clock"></i></div>
                        <h5 class="font-weight-bold">Layanan Cepat</h5>
                        <p class="text-muted text-sm">Proses cepat & tepat waktu.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center shadow">
                    <div class="card-body">
                        <div class="icon-circle bg-success mb-3"><i class="fas fa-hands-helping"></i></div>
                        <h5 class="font-weight-bold">Kontribusi Nyata</h5>
                        <p class="text-muted text-sm">Membantu ekonomi sekitar.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- LAUNDRY SEKARANG --}}
<div class="container laundry-now-section">
    <div class="laundry-now-card">
        <div class="row align-items-center laundry-now-content">
            <div class="col-md-8">
                <h2 class="font-weight-bold mb-3">
                    <i class="fas fa-tint mr-2"></i> Laundry Sekarang!
                </h2>
                <p class="mb-4" style="font-size: 16px;">
                    Pakaian kotor menumpuk? Jangan tunggu lagi! Pesan layanan laundry sekarang dan nikmati pakaian bersih tanpa repot.
                </p>
                <a href="{{ route('transaksi.create') }}" class="btn btn-order-now">
                    <i class="fas fa-shopping-cart mr-2"></i> Pesan Sekarang
                </a>
            </div>
            <div class="col-md-4 text-center">
                <i class="fas fa-soap washing-icon"></i>
            </div>
        </div>
    </div>
</div>

{{-- LAYANAN KAMI --}}
<div class="layanan-section">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-uppercase text-muted font-weight-bold" style="letter-spacing:2px; font-size:13px;">Yang Kami Tawarkan</p>
            <h2 class="section-title">Layanan Kami</h2>
            <div class="section-divider mx-auto"></div>
        </div>
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="layanan-card card h-100 d-flex flex-column">
                    <div class="layanan-icon-bg" style="background: linear-gradient(135deg, #667eea, #764ba2);"><i class="fas fa-tshirt"></i></div>
                    <div class="layanan-card-body flex-fill">
                        <h6 class="font-weight-bold">Cuci Reguler</h6>
                        <p class="text-muted text-sm mb-0">Cuci + keringkan pakaian harian dengan cepat dan bersih.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="layanan-card card h-100 d-flex flex-column">
                    <div class="layanan-icon-bg" style="background: linear-gradient(135deg, #11998e, #38ef7d);"><i class="fas fa-wind"></i></div>
                    <div class="layanan-card-body flex-fill">
                        <h6 class="font-weight-bold">Cuci + Setrika</h6>
                        <p class="text-muted text-sm mb-0">Pakaian bersih, rapi, dan wangi siap pakai.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="layanan-card card h-100 d-flex flex-column">
                    <div class="layanan-icon-bg" style="background: linear-gradient(135deg, #f093fb, #f5576c);"><i class="fas fa-star"></i></div>
                    <div class="layanan-card-body flex-fill">
                        <h6 class="font-weight-bold">Laundry Express</h6>
                        <p class="text-muted text-sm mb-0">Selesai dalam 3–5 jam untuk kebutuhan mendesak.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="layanan-card card h-100 d-flex flex-column">
                    <div class="layanan-icon-bg" style="background: linear-gradient(135deg, #4facfe, #00f2fe);"><i class="fas fa-motorcycle"></i></div>
                    <div class="layanan-card-body flex-fill">
                        <h6 class="font-weight-bold">Antar Jemput</h6>
                        <p class="text-muted text-sm mb-0">Kami jemput & antar pakaian Anda tanpa biaya tambahan.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="layanan-card card h-100 d-flex flex-column">
                    <div class="layanan-icon-bg" style="background: linear-gradient(135deg, #fa709a, #fee140);"><i class="fas fa-bed"></i></div>
                    <div class="layanan-card-body flex-fill">
                        <h6 class="font-weight-bold">Cuci Selimut & Bed Cover</h6>
                        <p class="text-muted text-sm mb-0">Penanganan khusus untuk item besar dan tebal.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="layanan-card card h-100 d-flex flex-column">
                    <div class="layanan-icon-bg" style="background: linear-gradient(135deg, #a18cd1, #fbc2eb);"><i class="fas fa-shoe-prints"></i></div>
                    <div class="layanan-card-body flex-fill">
                        <h6 class="font-weight-bold">Cuci Sepatu</h6>
                        <p class="text-muted text-sm mb-0">Cuci sepatu dengan teknik khusus agar tetap awet.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="layanan-card card h-100 d-flex flex-column">
                    <div class="layanan-icon-bg" style="background: linear-gradient(135deg, #0ba360, #3cba92);"><i class="fas fa-leaf"></i></div>
                    <div class="layanan-card-body flex-fill">
                        <h6 class="font-weight-bold">Dry Cleaning</h6>
                        <p class="text-muted text-sm mb-0">Untuk pakaian berbahan halus dan sensitif.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="layanan-card card h-100 d-flex flex-column">
                    <div class="layanan-icon-bg" style="background: linear-gradient(135deg, #30cfd0, #330867);"><i class="fas fa-spray-can"></i></div>
                    <div class="layanan-card-body flex-fill">
                        <h6 class="font-weight-bold">Pewangi Premium</h6>
                        <p class="text-muted text-sm mb-0">Tambahan pewangi pilihan agar pakaian harum tahan lama.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- STATISTIK --}}
<div class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Pelanggan Setia</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-tshirt"></i></div>
                    <div class="stat-number">10K+</div>
                    <div class="stat-label">Pakaian Dicuci</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-star"></i></div>
                    <div class="stat-number">4.9</div>
                    <div class="stat-label">Rating Pelanggan</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                    <div class="stat-number">4+</div>
                    <div class="stat-label">Tahun Berpengalaman</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- TESTIMONI --}}
<div class="testimoni-section">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-uppercase text-muted font-weight-bold" style="letter-spacing:2px; font-size:13px;">Kata Mereka</p>
            <h2 class="section-title">Testimoni Pelanggan</h2>
            <div class="section-divider mx-auto"></div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="testimoni-card card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="testimoni-avatar mr-3" style="background: linear-gradient(135deg, #667eea, #764ba2);">A</div>
                        <div>
                            <h6 class="mb-0 font-weight-bold">Andi Saputra</h6>
                            <small class="text-muted">Pelanggan Tetap</small>
                        </div>
                    </div>
                    <div class="star-rating mb-2">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-muted text-sm mb-0">"Sudah 2 tahun langganan di RashClean. Pakaian selalu bersih, wangi, dan diantar tepat waktu. Pelayanannya ramah banget!"</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="testimoni-card card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="testimoni-avatar mr-3" style="background: linear-gradient(135deg, #11998e, #38ef7d);">S</div>
                        <div>
                            <h6 class="mb-0 font-weight-bold">Siti Rahayu</h6>
                            <small class="text-muted">Ibu Rumah Tangga</small>
                        </div>
                    </div>
                    <div class="star-rating mb-2">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-muted text-sm mb-0">"Layanan antar jemput-nya sangat membantu saya. Tidak perlu repot keluar rumah, pakaian langsung bersih dan rapi."</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="testimoni-card card">
                    <div class="d-flex align-items-center mb-3">
                        <div class="testimoni-avatar mr-3" style="background: linear-gradient(135deg, #f5576c, #f093fb);">R</div>
                        <div>
                            <h6 class="mb-0 font-weight-bold">Rudi Hartono</h6>
                            <small class="text-muted">Karyawan Swasta</small>
                        </div>
                    </div>
                    <div class="star-rating mb-2">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                    </div>
                    <p class="text-muted text-sm mb-0">"Laundry express-nya keren! Baju kerja saya selesai dalam 4 jam dan hasilnya sangat memuaskan. Harga juga sangat terjangkau."</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- LOKASI --}}
<div class="lokasi-section">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-uppercase text-muted font-weight-bold" style="letter-spacing:2px; font-size:13px;">Temukan Kami</p>
            <h2 class="section-title">Lokasi Kami</h2>
            <div class="section-divider mx-auto"></div>
        </div>
        <div class="row">
            <div class="col-md-5 mb-4 mb-md-0">
                <div class="lokasi-card card p-4 h-100">
                    <h5 class="font-weight-bold mb-4">Informasi Lokasi</h5>
                    <div class="lokasi-info-item">
                        <div class="lokasi-info-icon bg-danger"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <h6 class="font-weight-bold mb-1">Alamat</h6>
                            {{-- ✏️ Ganti dengan alamat laundry Anda --}}
                            <p class="text-muted text-sm mb-0">Jl. Stadion<br>Kecamatan Bandar, Kota Perdagangan</p>
                        </div>
                    </div>
                    <div class="lokasi-info-item">
                        <div class="lokasi-info-icon bg-success"><i class="fas fa-clock"></i></div>
                        <div>
                            <h6 class="font-weight-bold mb-1">Jam Operasional</h6>
                            <p class="text-muted text-sm mb-0">
                                Senin – Sabtu: 07.00 – 20.00 WIB<br>
                                Minggu: 08.00 – 17.00 WIB
                            </p>
                        </div>
                    </div>
                    <div class="lokasi-info-item">
                        <div class="lokasi-info-icon bg-primary"><i class="fas fa-phone-alt"></i></div>
                        <div>
                            <h6 class="font-weight-bold mb-1">Telepon / WhatsApp</h6>
                            {{-- ✏️ Ganti dengan nomor Anda --}}
                            <p class="text-muted text-sm mb-0">+62 838-8888-8888</p>
                        </div>
                    </div>
                    <div class="lokasi-info-item mb-0">
                        <div class="lokasi-info-icon" style="background: #25d366;"><i class="fab fa-whatsapp"></i></div>
                        <div>
                            <h6 class="font-weight-bold mb-1">Chat via WhatsApp</h6>
                            {{-- ✏️ Ganti nomor di link href --}}
                            <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-sm btn-success mt-1">
                                <i class="fab fa-whatsapp mr-1"></i> Hubungi Kami
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                {{-- ✏️ Ganti src iframe dengan embed Google Maps lokasi Anda --}}
                <div style="border-radius: 15px; overflow: hidden; height: 380px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d15934.315319671063!2d99.3783318!3d3.2047358999999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1772503344229!5m2!1sid!2sid"
                        width="100%"
                        height="380"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <p class="text-muted text-sm mt-2 text-center">
                    <i class="fas fa-info-circle mr-1"></i>
                    Ganti src iframe di atas dengan embed Google Maps lokasi laundry Anda.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- KONTAK & CTA --}}
<div class="kontak-section">
    <div class="container">
        <div class="kontak-card">
            <div style="position: relative; z-index: 1;">
                <i class="fas fa-headset" style="font-size: 50px; opacity: 0.85; margin-bottom: 15px;"></i>
                <h3 class="font-weight-bold mb-2">Ada Pertanyaan? Hubungi Kami!</h3>
                <p class="mb-4" style="opacity: 0.9; font-size: 16px;">
                    Tim kami siap membantu Anda setiap hari. Jangan ragu untuk menghubungi kami melalui:
                </p>
                <div>
                    {{-- ✏️ Ganti nomor & akun sesuai milik Anda --}}
                    <a href="#" target="_blank" class="kontak-link"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                    <a href="#" class="kontak-link"><i class="fas fa-phone-alt"></i> Telepon</a>
                    <a href="#" target="_blank" class="kontak-link"><i class="fab fa-instagram"></i> Instagram</a>
                    <a href="#" class="kontak-link"><i class="fas fa-envelope"></i> Email</a>
                </div>
            </div>
        </div>
    </div>
</div>

@stop