@extends('layouts.admission')
@section('page-title', 'Admin Dashboard')

@section('extra-styles')
<style>
    .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 32px; }
    .chart-card { background:white; border-radius:18px; padding:28px; border:1px solid #e2e8f0; box-shadow:0 4px 16px rgba(0,0,0,0.05); }

    .quick-action {
        background: white; border: 1.5px solid #e2e8f0;
        border-radius: 18px; padding: 28px;
        display: flex; align-items: center; gap: 20px;
        text-decoration: none; color: inherit;
        transition: all 0.25s;
    }
    .quick-action:hover {
        border-color: #4f46e5; transform: translateY(-3px);
        box-shadow: 0 10px 28px rgba(79,70,229,0.12);
    }
    .qa-icon {
        width: 56px; height: 56px; border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .qa-icon svg { width: 28px; height: 28px; }
    .qa-title { font-size: 1rem; font-weight: 800; color: #0f172a; margin-bottom: 4px; }
    .qa-desc  { font-size: 0.83rem; color: #64748b; line-height: 1.45; }
    @media (max-width: 1100px) { .stat-grid { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 600px)  { .stat-grid { grid-template-columns: 1fr; } }
</style>
@endsection

@section('content')

    {{-- Welcome --}}
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:28px; flex-wrap:wrap; gap:12px;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:#0f172a; margin-bottom:4px;">Selamat Datang, Admin 👋</h1>
            <p style="font-size:0.875rem; color:#64748b;">Ringkasan data sistem pendaftaran BEC per hari ini.</p>
        </div>
        <a href="{{ route('admin.pendaftar') }}" class="btn btn-primary">
            <svg style="width:16px;height:16px" viewBox="0 0 24 24"><path fill="currentColor" d="M16,11C17.66,11 18.99,9.66 18.99,8C18.99,6.34 17.66,5 16,5C14.34,5 13,6.34 13,8C13,9.66 14.34,11 16,11M8,11C9.66,11 10.99,9.66 10.99,8C10.99,6.34 9.66,5 8,5C6.34,5 5,6.34 5,8C5,9.66 6.34,11 8,11M8,13C5.67,13 1,14.17 1,16.5V18H15V16.5C15,14.17 10.33,13 8,13M16,13C15.71,13 15.38,13.02 15.03,13.05C16.19,13.89 17,15.02 17,16.5V18H23V16.5C23,14.17 18.33,13 16,13Z"/></svg>
            Lihat Semua Pendaftar
        </a>
    </div>

    {{-- Stat Cards --}}
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(79,70,229,0.1);">
                <svg style="width:26px;height:26px;color:#4f46e5" viewBox="0 0 24 24"><path fill="currentColor" d="M16,11C17.66,11 18.99,9.66 18.99,8C18.99,6.34 17.66,5 16,5C14.34,5 13,6.34 13,8C13,9.66 14.34,11 16,11M8,11C9.66,11 10.99,9.66 10.99,8C10.99,6.34 9.66,5 8,5C6.34,5 5,6.34 5,8C5,9.66 6.34,11 8,11M8,13C5.67,13 1,14.17 1,16.5V18H15V16.5C15,14.17 10.33,13 8,13M16,13C15.71,13 15.38,13.02 15.03,13.05C16.19,13.89 17,15.02 17,16.5V18H23V16.5C23,14.17 18.33,13 16,13Z"/></svg>
            </div>
            <div>
                <div class="stat-value" style="color:#4f46e5;">{{ $stats['total_applicants'] }}</div>
                <div class="stat-label">Total Pendaftar</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(245,158,11,0.1);">
                <svg style="width:26px;height:26px;color:#f59e0b" viewBox="0 0 24 24"><path fill="currentColor" d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M11,17H13V11H11V17M11,9H13V7H11V9Z"/></svg>
            </div>
            <div>
                <div class="stat-value" style="color:#f59e0b;">{{ $stats['pending_verifications'] }}</div>
                <div class="stat-label">Menunggu Verifikasi</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(239,68,68,0.1);">
                <svg style="width:26px;height:26px;color:#ef4444" viewBox="0 0 24 24"><path fill="currentColor" d="M20,8H4V6H20M20,18H4V12H20M20,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V6C22,4.89 21.1,4 20,4Z"/></svg>
            </div>
            <div>
                <div class="stat-value" style="color:#ef4444;">{{ $stats['pending_payments'] }}</div>
                <div class="stat-label">Menunggu Validasi Bayar</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(16,185,129,0.1);">
                <svg style="width:26px;height:26px;color:#10b981" viewBox="0 0 24 24"><path fill="currentColor" d="M19,2L14,6.5V17.5L19,13V2M6.5,5C4.55,5 2.45,5.4 1,6.5V21.16C1,21.41 1.25,21.66 1.5,21.66C1.6,21.66 1.65,21.59 1.75,21.59C3.1,20.94 5.05,20.5 6.5,20.5C8.45,20.5 10.55,20.9 12,22C13.35,21.15 15.8,20.5 17.5,20.5C19.15,20.5 20.85,20.81 22.25,21.56C22.35,21.61 22.4,21.59 22.5,21.59C22.75,21.59 23,21.34 23,21.09V6.5C22.4,6.05 21.75,5.75 21,5.5V19C19.9,18.65 18.7,18.5 17.5,18.5C15.8,18.5 13.35,19.15 12,20V6.5C10.55,5.4 8.45,5 6.5,5Z"/></svg>
            </div>
            <div>
                <div class="stat-value" style="color:#10b981;">{{ $stats['total_courses'] }}</div>
                <div class="stat-label">Total Program Kursus</div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="card">
        <div style="font-size:0.875rem; font-weight:800; text-transform:uppercase; letter-spacing:0.07em; color:#64748b; margin-bottom:20px;">Aksi Cepat</div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit,minmax(280px,1fr)); gap: 20px;">
            <a href="{{ route('admin.pendaftar') }}" class="quick-action">
                <div class="qa-icon" style="background:rgba(79,70,229,0.1);">
                    <svg style="color:#4f46e5" viewBox="0 0 24 24"><path fill="currentColor" d="M16,11C17.66,11 18.99,9.66 18.99,8C18.99,6.34 17.66,5 16,5C14.34,5 13,6.34 13,8C13,9.66 14.34,11 16,11M8,11C9.66,11 10.99,9.66 10.99,8C10.99,6.34 9.66,5 8,5C6.34,5 5,6.34 5,8C5,9.66 6.34,11 8,11M8,13C5.67,13 1,14.17 1,16.5V18H15V16.5C15,14.17 10.33,13 8,13M16,13C15.71,13 15.38,13.02 15.03,13.05C16.19,13.89 17,15.02 17,16.5V18H23V16.5C23,14.17 18.33,13 16,13Z"/></svg>
                </div>
                <div>
                    <div class="qa-title">Kelola Data Pendaftar</div>
                    <div class="qa-desc">Verifikasi data siswa dan validasi bukti pembayaran masuk.</div>
                </div>
            </a>
            <a href="{{ route('admin.kelola_data') }}" class="quick-action">
                <div class="qa-icon" style="background:rgba(16,185,129,0.1);">
                    <svg style="color:#10b981" viewBox="0 0 24 24"><path fill="currentColor" d="M12,15.5A3.5,3.5 0 0,1 8.5,12A3.5,3.5 0 0,1 12,8.5A3.5,3.5 0 0,1 15.5,12A3.5,3.5 0 0,1 12,15.5M19.43,12.97C19.47,12.65 19.5,12.33 19.5,12C19.5,11.67 19.47,11.34 19.43,11L21.54,9.37C21.73,9.22 21.78,8.95 21.66,8.73L19.66,5.27C19.54,5.05 19.27,4.97 19.05,5.05L16.56,6.05C16.04,5.66 15.5,5.32 14.87,5.07L14.5,2.42C14.46,2.18 14.25,2 14,2H10C9.75,2 9.54,2.18 9.5,2.42L9.13,5.07C8.5,5.32 7.96,5.66 7.44,6.05L4.95,5.05C4.73,4.97 4.46,5.05 4.34,5.27L2.34,8.73C2.22,8.95 2.27,9.22 2.46,9.37L4.57,11C4.53,11.34 4.5,11.67 4.5,12C4.5,12.33 4.53,12.65 4.57,12.97L2.46,14.63C2.27,14.78 2.22,15.05 2.34,15.27L4.34,18.73C4.46,18.95 4.73,19.03 4.95,18.95L7.44,17.94C7.96,18.34 8.5,18.68 9.13,18.93L9.5,21.58C9.54,21.82 9.75,22 10,22H14C14.25,22 14.46,21.82 14.5,21.58L14.87,18.93C15.5,18.68 16.04,18.34 16.56,17.94L19.05,18.95C19.27,19.03 19.54,18.95 19.66,18.73L21.66,15.27C21.78,15.05 21.73,14.78 21.54,14.63L19.43,12.97Z"/></svg>
                </div>
                <div>
                    <div class="qa-title">Kelola Kursus &amp; Periode</div>
                    <div class="qa-desc">Tambah, edit program kursus dan jadwal periode belajar.</div>
                </div>
            </a>
        </div>
    </div>

@endsection
