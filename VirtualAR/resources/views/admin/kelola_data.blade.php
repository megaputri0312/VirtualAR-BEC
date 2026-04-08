@extends('layouts.admission')
@section('page-title', 'Kelola Data Master')

@section('extra-styles')
<style>
    .data-master-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; }
    .section-header { font-size:0.78rem; font-weight:800; text-transform:uppercase; letter-spacing:0.07em; color:#64748b; margin-bottom:20px; }

    .item-row {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 18px; background: #f8fafc; border-radius: 12px;
        margin-bottom: 10px; border: 1px solid #f1f5f9;
        transition: all 0.2s;
    }
    .item-row:hover { border-color: #e2e8f0; background: white; }
    .item-name { font-weight: 800; font-size: 0.9rem; color: #0f172a; }
    .item-sub  { font-size: 0.78rem; color: #64748b; margin-top: 2px; }
    .item-price { font-size: 0.95rem; font-weight: 900; color: #4f46e5; }

    .add-form-collapsible { margin-bottom: 24px; }
    .add-form-toggle {
        width: 100%; padding: 13px 18px;
        background: rgba(79,70,229,0.06); border: 1.5px dashed rgba(79,70,229,0.3);
        border-radius: 12px; cursor: pointer;
        font-size: 0.875rem; font-weight: 700; color: #4f46e5;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: all 0.2s;
    }
    .add-form-toggle:hover { background: rgba(79,70,229,0.1); }

    .add-form-body {
        background: #f8fafc; border-radius: 14px; padding: 24px;
        border: 1.5px solid #e2e8f0; margin-top: 12px;
        display: none;
    }
    .add-form-body.open { display: block; }

    @media(max-width:768px) { .data-master-grid { grid-template-columns:1fr; } }
</style>
@endsection

@section('content')
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
        <h1 style="font-size:1.5rem; font-weight:900; color:#0f172a;">⚙️ Kelola Data Master</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">← Dashboard</a>
    </div>

    <div class="data-master-grid">

        {{-- COURSES --}}
        <div class="card">
            <div class="section-header">📚 Program Kursus</div>

            {{-- Add Course Form --}}
            <div class="add-form-collapsible">
                <button class="add-form-toggle" onclick="toggleForm('course-form')">
                    <svg style="width:16px;height:16px" viewBox="0 0 24 24"><path fill="currentColor" d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/></svg>
                    Tambah Kursus Baru
                </button>
                <div class="add-form-body" id="course-form">
                    <form action="{{ route('admin.course.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Nama Kursus</label>
                            <input type="text" name="name" class="form-control" required
                                   placeholder="Contoh: Basic 1, Intermediate 2...">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Harga (Rupiah)</label>
                            <input type="number" name="price" class="form-control" required
                                   placeholder="Contoh: 500000">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="2"
                                      placeholder="Deskripsi singkat program kursus..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">
                            <svg style="width:16px;height:16px" viewBox="0 0 24 24"><path fill="currentColor" d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/></svg>
                            Simpan Kursus
                        </button>
                    </form>
                </div>
            </div>

            {{-- Course List --}}
            <div style="font-size:0.78rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.06em; margin-bottom:12px;">
                {{ $courses->count() }} Kursus Terdaftar
            </div>
            <div style="max-height:350px; overflow-y:auto;">
                @forelse($courses as $c)
                <div class="item-row">
                    <div>
                        <div class="item-name">{{ $c->name }}</div>
                        @if($c->description)
                        <div class="item-sub">{{ Str::limit($c->description, 50) }}</div>
                        @endif
                    </div>
                    <div class="item-price">Rp {{ number_format($c->price, 0, ',', '.') }}</div>
                </div>
                @empty
                <div style="text-align:center; color:#94a3b8; padding:24px; font-size:0.875rem; font-weight:600;">
                    Belum ada kursus. Tambah yang pertama!
                </div>
                @endforelse
            </div>
        </div>

        {{-- PERIODS --}}
        <div class="card">
            <div class="section-header">📅 Periode Belajar</div>

            {{-- Add Period Form --}}
            <div class="add-form-collapsible">
                <button class="add-form-toggle" onclick="toggleForm('period-form')">
                    <svg style="width:16px;height:16px" viewBox="0 0 24 24"><path fill="currentColor" d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/></svg>
                    Tambah Periode Baru
                </button>
                <div class="add-form-body" id="period-form">
                    <form action="{{ route('admin.period.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Nama Periode</label>
                            <input type="text" name="name" class="form-control" required
                                   placeholder="Contoh: April 2026, Semester Ganjil 2026...">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">
                            <svg style="width:16px;height:16px" viewBox="0 0 24 24"><path fill="currentColor" d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/></svg>
                            Simpan Periode
                        </button>
                    </form>
                </div>
            </div>

            {{-- Period List --}}
            <div style="font-size:0.78rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:0.06em; margin-bottom:12px;">
                {{ $periods->count() }} Periode Terdaftar
            </div>
            <div style="max-height:350px; overflow-y:auto;">
                @forelse($periods as $p)
                <div class="item-row">
                    <div>
                        <div class="item-name">{{ $p->name }}</div>
                        <div class="item-sub">Mulai: {{ \Carbon\Carbon::parse($p->start_date)->format('d M Y') }}</div>
                    </div>
                    <span class="badge badge-primary" style="font-size:0.7rem;">Aktif</span>
                </div>
                @empty
                <div style="text-align:center; color:#94a3b8; padding:24px; font-size:0.875rem; font-weight:600;">
                    Belum ada periode. Tambah yang pertama!
                </div>
                @endforelse
            </div>
        </div>
    </div>

<script>
function toggleForm(id) {
    const el = document.getElementById(id);
    el.classList.toggle('open');
}
</script>
@endsection
