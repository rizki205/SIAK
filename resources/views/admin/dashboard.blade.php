@extends('layouts.app')

@section('content')
@php
    // Untuk admin, hanya hitung log aktivitas
    if(auth()->user()->role === 'admin') {
        $totalLogs = App\Models\LogActivity::count();
    } 
    // Untuk user biasa (perangkat BUMDes), hitung statistik jurnal
    else {
        // Hitung total transaksi bulan ini
        $totalTransaksi = App\Models\Jurnal::where('user_id', auth()->id())
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->count();

        // Hitung total pemasukan (arus kas masuk)
        $totalPemasukan = App\Models\Jurnal::where('user_id', auth()->id())
            ->where(function($query) {
                $query->where('arus_kas', 'Arus Kas Masuk dari Aktivitas Operasi')
                    ->orWhere('arus_kas', 'Arus Kas Masuk dari Aktivitas Investasi')
                    ->orWhere('arus_kas', 'Arus Kas Masuk dari Aktivitas Pembiayaan');
            })
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->withSum('details', 'jumlah')
            ->get()
            ->sum('details_sum_jumlah');

        // Hitung total pengeluaran (arus kas keluar)
        $totalPengeluaran = App\Models\Jurnal::where('user_id', auth()->id())
            ->where(function($query) {
                $query->where('arus_kas', 'Arus Kas Keluar dari Aktivitas Operasi')
                    ->orWhere('arus_kas', 'Arus Kas Keluar dari Aktivitas Investasi')
                    ->orWhere('arus_kas', 'Arus Kas Keluar dari Aktivitas Pembiayaan');
            })
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->withSum('details', 'jumlah')
            ->get()
            ->sum('details_sum_jumlah');
    }
@endphp

<div class="container">
    <div class="welcome-container">
        <!-- Welcome Header with Animation -->
        <div class="welcome-header animate__animated animate__fadeIn">
            <h1 class="welcome-title">Selamat Datang di Sistem BUMDes</h1>
            <div class="welcome-divider"></div>
            <p class="welcome-subtitle">Halo, <span class="user-name">{{ auth()->user()->name }}</span>!</p>
        </div>

        <!-- User Role Card -->
        <div class="card role-card animate__animated animate__fadeInUp animate__delay-1s">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="role-icon">
                        <i class="fas {{ auth()->user()->role === 'admin' ? 'fa-user-cog' : 'fa-user-shield' }}"></i>
                    </div>
                    <div class="role-info">
                        <h5 class="card-title">{{ auth()->user()->role === 'admin' ? 'Kepala BUMDes' : 'Perangkat BUMDes' }}</h5>
                        <p class="card-text">
                            @if(auth()->user()->role === 'admin')
                                Anda memiliki akses untuk melihat log aktivitas sistem.
                            @else
                                Anda memiliki akses untuk menginput jurnal dan melihat laporan keuangan.
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions animate__animated animate__fadeInUp animate__delay-2s">
            <h4 class="section-title">Akses Cepat</h4>
            <div class="row">
                @if(auth()->user()->role === 'admin')
                    <div class="col-md-6">
                        <a href="{{ route('log.index') }}" class="action-card">
                            <div class="card h-100">
                                <div class="card-body">
                                    <i class="fas fa-clipboard-list action-icon"></i>
                                    <h5>Log Aktivitas</h5>
                                    <p>Lihat riwayat aktivitas sistem</p>
                                </div>
                            </div>
                        </a>
                    </div>
               
                    <div class="col-md-6">
                        <a href="{{ route('buku_besar.index') }}" class="action-card">
                            <div class="card h-100">
                                <div class="card-body">
                                    <i class="fas fa-book action-icon"></i>
                                    <h5>Buku Besar</h5>
                                    <p>Lihat ringkasan transaksi per akun</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="stats-container animate__animated animate__fadeInUp animate__delay-3s">
            <h4 class="section-title">Statistik</h4>
            <div class="row">
                @if(auth()->user()->role === 'admin')
                    <div class="col-md-12">
                        <div class="stat-card">
                            <i class="fas fa-clipboard-list stat-icon"></i>
                            <div class="stat-info">
                                <h3>{{ $totalLogs }}</h3>
                                <p>Total Aktivitas</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="col-md-4">
                        <div class="stat-card">
                            <i class="fas fa-exchange-alt stat-icon"></i>
                            <div class="stat-info">
                                <h3>{{ $totalTransaksi }}</h3>
                                <p>Transaksi</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <i class="fas fa-arrow-up stat-icon text-success"></i>
                            <div class="stat-info">
                                <h3>Rp{{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
                                <p>Pendapatan</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <i class="fas fa-arrow-down stat-icon text-danger"></i>
                            <div class="stat-info">
                                <h3>Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
                                <p>Pengeluaran</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    /* Base Styles */
    .welcome-container {
        padding: 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Welcome Header */
    .welcome-header {
        text-align: center;
        margin-bottom: 3rem;
    }
    .welcome-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1a73e8;
        margin-bottom: 1rem;
    }
    .welcome-divider {
        width: 100px;
        height: 4px;
        background: linear-gradient(to right, #1a73e8, #34a853);
        margin: 0 auto 1.5rem;
        border-radius: 2px;
    }
    .welcome-subtitle {
        font-size: 1.5rem;
        color: #555;
    }
    .user-name {
        color: #1a73e8;
        font-weight: 600;
    }

    /* Role Card */
    .role-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-bottom: 3rem;
        background: linear-gradient(135deg, #f6f9fc 0%, #ffffff 100%);
    }
    .role-icon {
        background-color: #1a73e8;
        color: white;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-right: 1.5rem;
    }
    .role-info h5 {
        color: #1a73e8;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .role-info p {
        color: #666;
        margin-bottom: 0;
    }

    /* Quick Actions */
    .section-title {
        color: #444;
        font-weight: 600;
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 0.5rem;
    }
    .section-title:after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 50px;
        height: 3px;
        background-color: #1a73e8;
    }
    .action-card {
        text-decoration: none;
    }
    .action-card .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        background: white;
    }
    .action-card .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .action-card .card-body {
        text-align: center;
        padding: 2rem 1rem;
    }
    .action-icon {
        font-size: 2.5rem;
        color: #1a73e8;
        margin-bottom: 1rem;
    }
    .action-card h5 {
        color: #333;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .action-card p {
        color: #777;
        font-size: 0.9rem;
    }

    /* Stats */
    .stats-container {
        margin-top: 3rem;
    }
    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
    }
    .stat-icon {
        font-size: 2rem;
        margin-right: 1.5rem;
        color: #1a73e8;
    }
    .stat-info h3 {
        font-weight: 700;
        color: #333;
        margin-bottom: 0.2rem;
    }
    .stat-info p {
        color: #777;
        margin-bottom: 0;
        font-size: 0.9rem;
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .animate__animated {
        animation-duration: 1s;
    }
</style>

<!-- Animate.css for animations -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection