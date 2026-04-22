@extends('adminlte::page')

@section('title', 'Poin & Membership Saya')

@section('content_header')
    <h1>Poin & Membership Saya</h1>
@stop

@section('content')
    @php
        $level     = $user->membershipLevel;
        $nextLevel = \App\Models\MembershipLevel::where('min_points', '>', $user->points)
                        ->orderBy('min_points')
                        ->first();
        $currentMin = $level?->min_points ?? 0;
        $progress   = 0;
        if ($nextLevel) {
            $range    = $nextLevel->min_points - $currentMin;
            $progress = $range > 0
                ? min(100, (($user->points - $currentMin) / $range) * 100)
                : 100;
        }
    @endphp

    {{-- Baris info kartu --}}
    <div class="row">

        {{-- Kartu poin --}}
        <div class="col-md-4">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-warning elevation-1">
                    <i class="fas fa-coins"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Poin Kamu</span>
                    <span class="info-box-number">{{ number_format($user->points) }} poin</span>
                    <span class="progress-description text-success">
                        = Rp {{ number_format($user->points * 1000) }} nilai diskon
                    </span>
                </div>
            </div>
        </div>

        {{-- Kartu level --}}
        <div class="col-md-4">
            <div class="info-box shadow-sm">
                <span class="info-box-icon elevation-1"
                      style="background: {{ $level?->badge_color ?? '#6c757d' }};">
                    <i class="fas fa-star"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Level Membership</span>
                    <span class="info-box-number">
                        {{ $level?->name ?? 'Belum ada' }}
                    </span>
                    @if($level)
                        <span class="progress-description text-success">
                            Diskon {{ $level->discount_percent }}% setiap transaksi
                        </span>
                    @else
                        <span class="progress-description text-muted">
                            Lakukan transaksi untuk mendapat level
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kartu progress --}}
        <div class="col-md-4">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-info elevation-1">
                    <i class="fas fa-level-up-alt"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">
                        Menuju
                        @if($nextLevel) {{ $nextLevel->name }} @else Level Tertinggi @endif
                    </span>
                    @if($nextLevel)
                        <span class="info-box-number">
                            {{ $user->points }} / {{ $nextLevel->min_points }} poin
                        </span>
                        <div class="progress mt-1" style="height:8px;">
                            <div class="progress-bar bg-info"
                                 style="width: {{ $progress }}%"
                                 title="{{ round($progress) }}%">
                            </div>
                        </div>
                        <span class="progress-description">
                            Butuh {{ $nextLevel->min_points - $user->points }} poin lagi
                        </span>
                    @else
                        <span class="info-box-number">Diamond 💎</span>
                        <span class="progress-description text-success">
                            Kamu sudah di level tertinggi!
                        </span>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- Semua level --}}
    <div class="card card-outline card-warning">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list-ol mr-1"></i> Semua Level Membership
            </h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-sm table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Level</th>
                        <th class="text-center">Min Poin</th>
                        <th class="text-center">Diskon</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(\App\Models\MembershipLevel::orderBy('min_points')->get() as $lvl)
                        <tr class="{{ $level?->id === $lvl->id ? 'table-warning font-weight-bold' : '' }}">
                            <td>
                                <span class="badge"
                                      style="background:{{ $lvl->badge_color }};color:#333;font-size:13px;">
                                    ★ {{ $lvl->name }}
                                </span>
                            </td>
                            <td class="text-center">{{ $lvl->min_points }} poin</td>
                            <td class="text-center text-success">{{ $lvl->discount_percent }}%</td>
                            <td class="text-center">
                                @if($level?->id === $lvl->id)
                                    <span class="badge badge-warning">Level Kamu</span>
                                @elseif($user->points >= $lvl->min_points)
                                    <span class="badge badge-success">Tercapai</span>
                                @else
                                    <span class="badge badge-secondary">Belum</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Riwayat poin --}}
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-history mr-1"></i> Riwayat Poin
            </h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th class="text-center">Tipe</th>
                        <th class="text-center">Poin</th>
                        <th class="text-right">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($histories as $h)
                        <tr>
                            <td>{{ $h->created_at->format('d M Y, H:i') }}</td>
                            <td>{{ $h->description }}</td>
                            <td class="text-center">
                                <span class="badge badge-{{ $h->type === 'earn' ? 'success' : 'warning' }}">
                                    {{ $h->type === 'earn' ? '+ Dapat Poin' : '- Redeem' }}
                                </span>
                            </td>
                            <td class="text-center {{ $h->type === 'earn' ? 'text-success' : 'text-warning' }} font-weight-bold">
                                {{ $h->type === 'earn' ? '+' : '' }}{{ $h->points }}
                            </td>
                            <td class="text-right">
                                Rp {{ number_format(abs($h->points) * 1000) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                Belum ada riwayat poin
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($histories->hasPages())
            <div class="card-footer">
                {{ $histories->links() }}
            </div>
        @endif
    </div>

@stop