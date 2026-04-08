@extends('layouts.admission')
@section('page-title', 'Pilih Kursus — Langkah 2 dari 4')

@section('extra-styles')
<style>
    .course-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; margin-top: 12px; }
    .course-card {
        border: 2px solid #e2e8f0; border-radius: 16px; padding: 24px;
        cursor: pointer; transition: all 0.25s; position: relative;
        background: #fffdf5; /* Very light yellow tint */
    }
    .course-card:hover { border-color: var(--accent); transform: translateY(-3px); box-shadow: 0 10px 28px rgba(245,158,11,0.15); }
    .course-card.selected {
        border-color: var(--accent); background: #fffbeb;
        box-shadow: 0 0 0 4px rgba(245,158,11,0.2);
    }
    .course-card input[type=radio] { position: absolute; top: 18px; right: 18px; accent-color: var(--accent); width:18px; height:18px; }
    .course-name { font-size: 1rem; font-weight: 800; color: #0f172a; margin-bottom: 6px; }
    .course-price { font-size: 1.3rem; font-weight: 900; color: var(--accent); margin-bottom: 10px; }
    .course-desc { font-size: 0.83rem; color: #64748b; line-height: 1.55; }

    .period-select-wrap {
        background: #f8fafc; border-radius: 14px; padding: 24px; margin-top: 28px;
        border: 1.5px solid #e2e8f0;
    }
</style>
@endsection

@section('content')
<div style="max-width: 860px; margin: 0 auto;">

    {{-- Step indicator --}}
    <div class="card" style="margin-bottom: 24px; padding: 24px 32px;">
        <div style="display:flex; align-items:center; justify-content:space-between; gap: 8px;">
            @foreach([
                ['n'=>1,'l'=>'Data Diri','active'=>false,'done'=>true],
                ['n'=>2,'l'=>'Pilih Kursus','active'=>true,'done'=>false],
                ['n'=>3,'l'=>'Pembayaran','active'=>false,'done'=>false],
                ['n'=>4,'l'=>'Status','active'=>false,'done'=>false],
            ] as $s)
            <div style="flex:1; text-align:center;">
                <div style="width:36px;height:36px;border-radius:50%;margin:0 auto 6px;display:flex;align-items:center;justify-content:center;font-size:0.8rem;font-weight:800;
                    background:{{ $s['done'] ? '#10b981' : ($s['active'] ? '#4f46e5' : '#f1f5f9') }};
                    color:{{ $s['done'] || $s['active'] ? 'white' : '#94a3b8' }};
                    box-shadow:{{ $s['active'] ? '0 0 0 4px rgba(79,70,229,0.15)' : 'none' }};">
                    @if($s['done'])✓@else{{ $s['n'] }}@endif
                </div>
                <div style="font-size:0.65rem;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;color:{{ $s['done'] ? '#10b981' : ($s['active'] ? '#4f46e5' : '#94a3b8') }};">{{ $s['l'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div style="margin-bottom: 28px;">
            <h1 style="font-size:1.4rem; font-weight:900; color:#0f172a; margin-bottom:6px;">📚 Pilih Program Kursus &amp; Periode</h1>
            <p style="font-size:0.875rem; color:#64748b; line-height:1.6;">Pilih program kursus yang sesuai dengan kebutuhan belajar Anda. Perhatikan harga dan deskripsi masing-masing program.</p>
        </div>

        <form action="{{ route('pilih_course.store') }}" method="POST" id="course-form">
            @csrf

            {{-- Courses --}}
            <div style="font-size:0.78rem; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:0.07em; margin-bottom:12px;">Program Kursus Tersedia</div>

            @if($courses->isEmpty())
                <div style="padding:40px; text-align:center; background:#f8fafc; border-radius:14px; color:#94a3b8;">
                    <svg style="width:40px;height:40px;margin-bottom:12px;opacity:0.4" viewBox="0 0 24 24"><path fill="currentColor" d="M19,2L14,6.5V17.5L19,13V2M6.5,5C4.55,5 2.45,5.4 1,6.5V21.16C1,21.41 1.25,21.66 1.5,21.66C1.6,21.66 1.65,21.59 1.75,21.59C3.1,20.94 5.05,20.5 6.5,20.5C8.45,20.5 10.55,20.9 12,22C13.35,21.15 15.8,20.5 17.5,20.5C19.15,20.5 20.85,20.81 22.25,21.56C22.35,21.61 22.4,21.59 22.5,21.59C22.75,21.59 23,21.34 23,21.09V6.5C22.4,6.05 21.75,5.75 21,5.5V19C19.9,18.65 18.7,18.5 17.5,18.5C15.8,18.5 13.35,19.15 12,20V6.5C10.55,5.4 8.45,5 6.5,5Z"/></svg>
                    <div style="font-weight:700; font-size:0.9rem;">Belum ada kursus tersedia</div>
                </div>
            @else
                <div class="course-grid">
                    @foreach($courses as $course)
                    <div class="course-card" id="card-{{ $course->id }}"
                         onclick="selectCourse({{ $course->id }})">
                        <input type="radio" name="course_id" value="{{ $course->id }}" id="course-{{ $course->id }}" required>
                        <div class="course-name">{{ $course->name }}</div>
                        <div class="course-price">Rp {{ number_format($course->price, 0, ',', '.') }}</div>
                        <div class="course-desc" style="margin-bottom: 12px;">{{ $course->description ?? 'Program kursus bahasa Inggris intensif Brilliant English Course.' }}</div>
                        
                        @if(isset($features[$course->id]))
                            <div class="course-features" style="margin-top: 15px; border-top: 1px dashed #e2e8f0; padding-top: 12px;">
                                @foreach($features[$course->id] as $f)
                                    <div style="display: flex; align-items: flex-start; gap: 8px; font-size: 0.775rem; color: #475569; margin-bottom: 5px;">
                                        <svg style="width:14px;height:14px;color:#10b981;flex-shrink:0;margin-top:2px" viewBox="0 0 24 24"><path fill="currentColor" d="M21,7L9,19L3.5,13.5L4.91,12.09L9,16.17L19.59,5.59L21,7Z"/></svg>
                                        <span>{{ $f->feature }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            @endif

            {{-- Period --}}
            <div class="period-select-wrap">
                <div style="font-size:0.78rem; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:0.07em; margin-bottom:14px;">Periode Belajar</div>

                @if($periods->isEmpty())
                    <div style="color:#94a3b8; font-size:0.875rem;">Belum ada periode tersedia.</div>
                @else
                    <select name="period_id" class="form-control" required style="max-width:400px;">
                        <option value="">— Pilih Periode —</option>
                        @foreach($periods as $period)
                        <option value="{{ $period->id }}">
                            {{ $period->name }} · Mulai {{ \Carbon\Carbon::parse($period->start_date)->format('d M Y') }}
                        </option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:32px; padding-top:24px; border-top:1px solid #f1f5f9;">
                <a href="{{ route('dashboard') }}" class="btn btn-outline">
                    <svg style="width:16px;height:16px" viewBox="0 0 24 24"><path fill="currentColor" d="M20,11V13H8L13.5,18.5L12.08,19.92L4.16,12L12.08,4.08L13.5,5.5L8,11H20Z"/></svg>
                    Kembali
                </a>
                <button type="submit" class="btn btn-primary btn-lg"
                        {{ ($courses->isEmpty() || $periods->isEmpty()) ? 'disabled' : '' }}>
                    Simpan &amp; Lanjutkan
                    <svg style="width:18px;height:18px" viewBox="0 0 24 24"><path fill="currentColor" d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z"/></svg>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function selectCourse(id) {
    document.querySelectorAll('.course-card').forEach(c => c.classList.remove('selected'));
    document.getElementById('card-' + id).classList.add('selected');
    document.getElementById('course-' + id).checked = true;
}
</script>
@endsection
