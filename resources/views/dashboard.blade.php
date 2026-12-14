@extends('layouts.app')


@section('title', 'Dashboard')


@push('styles')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }


    .page-header h1 {
        font-size: 24px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 4px;
    }


    .page-header p {
        font-size: 13.5px;
        color: #64748b;
    }


    .date-badge {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
    }


    /* 4 Kartu Statistik */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 28px;
    }


    .stat-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }


    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }


    .stat-icon.blue { background-color: #eff6ff; color: #2563eb; }
    .stat-icon.green { background-color: #ecfdf5; color: #10b981; }
    .stat-icon.amber { background-color: #fffbeb; color: #f59e0b; }
    .stat-icon.purple { background-color: #f3e8ff; color: #8b5cf6; }


    .stat-info .label {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 2px;
    }


    .stat-info .value {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.2;
    }


    .stat-info .sub {
        font-size: 11.5px;
        color: #94a3b8;
        margin-top: 2px;
    }


    /* Section Laboratorium */
    .section-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
    }


    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }


    .section-header h2 {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
    }


    .view-all-link {
        font-size: 13px;
        font-weight: 600;
        color: #2563eb;
        text-decoration: none;
    }


    .view-all-link:hover {
        text-decoration: underline;
    }


    .labs-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }


    .lab-card {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        background-color: #ffffff;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s, box-shadow 0.2s;
    }


    .lab-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    }


    .lab-banner {
        height: 135px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 46px;
    }


    .lab-body {
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }


    .lab-title {
        font-size: 15.5px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
    }


    .prodi-badge {
        display: inline-block;
        width: fit-content;
        background-color: #eff6ff;
        color: #2563eb;
        font-size: 11.5px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
        margin-bottom: 12px;
    }


    .lab-desc {
        font-size: 13px;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 16px;
        flex: 1;
    }


    .lab-meta {
        display: flex;
        align-items: center;
        gap: 18px;
        font-size: 12px;
        color: #64748b;
        margin-bottom: 14px;
    }


    .lab-meta span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }


    .btn-detail {
        display: block;
        width: 100%;
        text-align: center;
        padding: 9px 14px;
        background-color: #eff6ff;
        color: #2563eb;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        border-radius: 6px;
        transition: background-color 0.2s, color 0.2s;
    }


    .btn-detail:hover {
        background-color: #2563eb;
        color: #ffffff;
    }


    @media (max-width: 1024px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }


    @media (max-width: 640px) {
        .stats-grid { grid-template-columns: 1fr; }
        .labs-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush


@section('content')
    <!-- Header Dashboard -->
    <div class="page-header">
        <div>
            <h1>Selamat Datang!</h1>
            <p>Berikut adalah informasi dan ringkasan reservasi laboratorium Anda.</p>
        </div>


        <div class="date-badge">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
            <span>Senin, 23 November 2026</span>
        </div>
    </div>


    <!-- 4 Kartu Statistik -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                </svg>
            </div>
            <div class="stat-info">
                <div class="label">Total Laboratorium</div>
                <div class="value">4</div>
                <div class="sub">Laboratorium tersedia</div>
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-icon green">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <rect x="9" y="9" width="6" height="6"></rect>
                </svg>
            </div>
            <div class="stat-info">
                <div class="label">Reservasi Saya</div>
                <div class="value">2</div>
                <div class="sub">Reservasi aktif</div>
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-icon amber">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </div>
            <div class="stat-info">
                <div class="label">Menunggu Konfirmasi</div>
                <div class="value">1</div>
                <div class="sub">Perlu persetujuan</div>
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-icon purple">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <div class="stat-info">
                <div class="label">Reservasi Selesai</div>
                <div class="value">3</div>
                <div class="sub">Reservasi selesai</div>
            </div>
        </div>
    </div>


    <!-- Daftar Laboratorium Berdasarkan Program Studi -->
    <div class="section-card">
        <div class="section-header">
            <h2>Laboratorium Berdasarkan Program Studi</h2>
            <a href="{{ route('laboratorium') }}" class="view-all-link">Lihat Semua &rarr;</a>
        </div>


        <div class="labs-grid">
            @foreach ($labs as $lab)
                <div class="lab-card">
                    <div class="lab-banner" style="background-color: {{ $lab['banner'] }};">
                        <span>{{ $lab['ikon'] }}</span>
                    </div>
                    <div class="lab-body">
                        <div class="lab-title">{{ $lab['nama'] }}</div>
                        <span class="prodi-badge">{{ $lab['prodi'] }}</span>
                        <p class="lab-desc">{{ $lab['deskripsi'] }}</p>


                        <div class="lab-meta">
                            <span>👥 Kapasitas {{ $lab['kapasitas'] }}</span>
                            <span>📍 {{ $lab['lokasi'] }}</span>
                        </div>


                        <a href="{{ route('laboratorium.detail', $lab['id']) }}" class="btn-detail">
                            Lihat Detail &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection