@extends('layouts.app')

@section('title', 'Feedback Analytics')
@section('heading', 'Feedback Analytics')

@push('styles')
<style>
    /* ─── ULTRA-LUXURY STAT CARDS (SENADA DASHBOARD) ─── */
    .stat-card {
        border-radius: 20px !important;
        padding: 24px 22px;
        color: white;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.24) !important;
        box-shadow: 0 12px 28px -6px rgba(0, 0, 0, 0.15), inset 0 1.5px 0 rgba(255, 255, 255, 0.45) !important;
        transition: all 0.32s cubic-bezier(0.34, 1.56, 0.64, 1);
        cursor: default;
        user-select: none;
    }

    .stat-card .card-glass-sheen {
        position: absolute;
        top: 0;
        left: -120%;
        width: 65%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.24), transparent);
        transform: skewX(-25deg);
        transition: left 0.75s ease;
        pointer-events: none;
    }

    .stat-card:hover .card-glass-sheen {
        left: 150%;
    }

    .stat-card .stat-watermark {
        position: absolute;
        right: -10px;
        bottom: -16px;
        font-size: 5.4rem;
        opacity: 0.13;
        color: #ffffff;
        pointer-events: none;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .stat-card:hover .stat-watermark {
        transform: scale(1.18) rotate(-8deg);
        opacity: 0.22;
    }

    .stat-card:hover { 
        transform: translateY(-7px) scale(1.025); 
    }

    .stat-card .stat-icon-wrap {
        position: absolute;
        right: 16px;
        top: 16px;
        width: 46px;
        height: 46px;
        background: rgba(255, 255, 255, 0.22);
        border: 1.5px solid rgba(255, 255, 255, 0.35);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        transition: all 0.35s ease;
    }

    .stat-card:hover .stat-icon-wrap {
        transform: scale(1.14) rotate(8deg);
        background: rgba(255, 255, 255, 0.32);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
    }

    .stat-card .stat-value { 
        font-size: 2.6rem; 
        font-weight: 800; 
        line-height: 1.05; 
        letter-spacing: -0.03em;
        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }

    .stat-card .stat-label { 
        font-size: .83rem; 
        font-weight: 600; 
        letter-spacing: .02em; 
        opacity: .95; 
        margin-top: 8px; 
        padding-right: 48px;
    }

    .stat-card .stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 12px;
        padding: 3px 10px;
        border-radius: 20px;
        background: rgba(0, 0, 0, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.22);
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.95);
    }

    /* Gradients */
    .bg-grad-blue { 
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 50%, #4f46e5 100%); 
    }
    .bg-grad-green { 
        background: linear-gradient(135deg, #047857 0%, #059669 50%, #10b981 100%); 
    }
    .bg-grad-rose { 
        background: linear-gradient(135deg, #be123c 0%, #e11d48 50%, #f43f5e 100%); 
    }
    .bg-grad-amber { 
        background: linear-gradient(135deg, #b45309 0%, #d97706 50%, #f59e0b 100%); 
    }

    /* Light mode default container (putih bersih) */
    .cika-glass-card {
        border-radius: 20px !important;
        border: 1px solid rgba(226, 232, 240, 0.9) !important;
        background: #ffffff;
        box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.04), 0 12px 28px -4px rgba(15, 23, 42, 0.06);
    }

    .cika-section-title {
        color: #0f172a;
    }

    html.dark-mode .cika-glass-card {
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        background: #111827 !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35) !important;
    }

    html.dark-mode .cika-section-title {
        color: #f8fafc;
    }

    /* Progress bar styling */
    .progress-track {
        height: 7px;
        border-radius: 10px;
        background: #e2e8f0;
        overflow: hidden;
    }
    html.dark-mode .progress-track {
        background: rgba(255, 255, 255, 0.08);
    }

    .module-item-box {
        padding: 14px 16px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        transition: all 0.2s ease;
    }
    .module-item-box:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }
    .module-item-title {
        color: #1e293b;
    }
    .module-code-badge {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }
    .module-rate-pill {
        background: #ffffff;
        border: 1px solid #e2e8f0;
    }

    html.dark-mode .module-item-box {
        border-color: rgba(255, 255, 255, 0.07);
        background: rgba(255, 255, 255, 0.02);
    }
    html.dark-mode .module-item-box:hover {
        background: rgba(255, 255, 255, 0.04);
        border-color: rgba(255, 255, 255, 0.12);
    }
    html.dark-mode .module-item-title {
        color: #f1f5f9;
    }
    html.dark-mode .module-code-badge {
        background: rgba(15, 23, 42, 0.85);
        color: #38bdf8;
        border-color: rgba(56, 189, 248, 0.25);
    }
    html.dark-mode .module-rate-pill {
        background: rgba(255, 255, 255, 0.06);
        border-color: transparent;
    }

    /* Alert attention box */
    .attention-box {
        border-radius: 14px;
        padding: 14px 16px;
        border: 1px solid rgba(239, 68, 68, 0.25);
        background: #fef2f2;
    }
    .attention-title {
        color: #1e293b;
    }
    html.dark-mode .attention-box {
        border-color: rgba(239, 68, 68, 0.3);
        background: rgba(239, 68, 68, 0.08);
    }
    html.dark-mode .attention-title {
        color: #f8fafc;
    }

    /* Table styling */
    .table-feedback-custom th {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        font-weight: 700;
        color: #64748b;
        background: transparent;
        border-bottom: 1px solid #e2e8f0;
        padding: 14px 16px;
    }
    .table-feedback-custom td {
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
    }
    html.dark-mode .table-feedback-custom th {
        color: #94a3b8;
        border-bottom-color: rgba(255, 255, 255, 0.08);
    }
    html.dark-mode .table-feedback-custom td {
        border-bottom-color: rgba(255, 255, 255, 0.05);
        color: #e2e8f0;
    }

    .fb-question-text { color: #0f172a; }
    .fb-module-name { color: #334155; }
    html.dark-mode .fb-question-text { color: #f8fafc; }
    html.dark-mode .fb-module-name { color: #e2e8f0; }
</style>
@endpush

@section('content')
<div class="d-flex flex-column gap-4">

    {{-- ── 1. STAT CARDS GRADIENT ULTRA-LUXURY (PERSIS DASHBOARD) ── --}}
    <div class="row g-3">
        {{-- Card 1: Total Suara --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-grad-blue">
                <div class="card-glass-sheen"></div>
                <i class="bi bi-chat-square-text stat-watermark"></i>
                <div class="stat-icon-wrap">
                    <i class="bi bi-chat-dots-fill"></i>
                </div>
                <div class="stat-value">{{ number_format($total) }}</div>
                <div class="stat-label">Total Feedback</div>
                <div class="stat-pill">
                    <i class="bi bi-activity"></i>
                    <span>Respons Teknisi</span>
                </div>
            </div>
        </div>

        {{-- Card 2: Positif --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-grad-green">
                <div class="card-glass-sheen"></div>
                <i class="bi bi-hand-thumbs-up stat-watermark"></i>
                <div class="stat-icon-wrap">
                    <i class="bi bi-hand-thumbs-up-fill"></i>
                </div>
                <div class="stat-value">{{ number_format($positif) }}</div>
                <div class="stat-label">Puas / Terbantu</div>
                <div class="stat-pill">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Jawaban Akurat</span>
                </div>
            </div>
        </div>

        {{-- Card 3: Negatif --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-grad-rose">
                <div class="card-glass-sheen"></div>
                <i class="bi bi-hand-thumbs-down stat-watermark"></i>
                <div class="stat-icon-wrap">
                    <i class="bi bi-hand-thumbs-down-fill"></i>
                </div>
                <div class="stat-value">{{ number_format($negatif) }}</div>
                <div class="stat-label">Kurang Membantu</div>
                <div class="stat-pill">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>Perlu Evaluasi</span>
                </div>
            </div>
        </div>

        {{-- Card 4: Kepuasan AI --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-grad-amber">
                <div class="card-glass-sheen"></div>
                <i class="bi bi-stars stat-watermark"></i>
                <div class="stat-icon-wrap">
                    <i class="bi bi-lightning-charge-fill"></i>
                </div>
                <div class="stat-value">{{ $rate }}%</div>
                <div class="stat-label">Tingkat Kepuasan</div>
                <div class="stat-pill">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>{{ $positif }} Positif / {{ $negatif }} Negatif</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── 2. BREAKDOWN PER MODUL & EVALUASI SEGERA ── --}}
    <div class="row g-3">
        {{-- Kolom Kiri: Breakdown Kepuasan Per Modul --}}
        <div class="col-12 col-lg-8">
            <div class="card cika-glass-card h-100 p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                    <div>
                        <h6 class="fw-bold mb-1 d-flex align-items-center gap-2 cika-section-title">
                            <span class="p-2 rounded-3 bg-primary bg-opacity-15 text-primary">
                                <i class="bi bi-bar-chart-fill"></i>
                            </span>
                            Tingkat Kepuasan per Modul SOP
                        </h6>
                        <small class="text-muted">Akurasi jawaban CIKA berdasarkan respon teknisi di Telegram</small>
                    </div>
                    <span class="badge bg-secondary bg-opacity-15 text-secondary border border-secondary border-opacity-25 px-3 py-2 rounded-pill font-monospace" style="font-size: .75rem;">
                        {{ $moduleStats->count() }} Modul
                    </span>
                </div>

                @if($moduleStats->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                        Belum ada data feedback per modul.
                    </div>
                @else
                    <div class="d-flex flex-column gap-2 mt-2">
                        @foreach($moduleStats as $ms)
                            @php
                                $sat = (float) $ms->satisfaction_rate;
                                $barColor = $sat >= 75 ? '#10b981' : ($sat >= 50 ? '#f59e0b' : '#ef4444');
                            @endphp
                            <div class="module-item-box">
                                <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge module-code-badge font-monospace px-2 py-1">
                                            {{ $ms->module_code }}
                                        </span>
                                        <span class="fw-bold module-item-title small">{{ $ms->module_name }}</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="small font-monospace text-muted">
                                            <span class="text-success"><i class="bi bi-hand-thumbs-up-fill"></i> {{ $ms->total_positif }}</span>
                                            <span class="mx-1 text-secondary">|</span>
                                            <span class="text-danger"><i class="bi bi-hand-thumbs-down-fill"></i> {{ $ms->total_negatif }}</span>
                                        </span>
                                        <span class="fw-bold px-2 py-1 rounded small module-rate-pill" style="color: {{ $barColor }};">
                                            {{ $sat }}%
                                        </span>
                                    </div>
                                </div>
                                <div class="progress-track">
                                    <div style="height: 100%; width: {{ $sat }}%; background: {{ $barColor }}; border-radius: 10px; transition: width 0.6s ease;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Perlu Evaluasi Segera --}}
        <div class="col-12 col-lg-4">
            <div class="card cika-glass-card h-100 p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="p-2 rounded-3 bg-danger bg-opacity-15 text-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold mb-0 text-danger">Perlu Evaluasi Segera</h6>
                        <small class="text-muted">Modul dengan suara negatif (👎)</small>
                    </div>
                </div>

                @if($needAttention->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-shield-check text-success fs-1 d-block mb-2"></i>
                        <span class="cika-section-title fw-bold d-block">Semua Aman!</span>
                        <small class="text-muted">Tidak ada modul dengan akumulasi respon negatif.</small>
                    </div>
                @else
                    <div class="d-flex flex-column gap-2">
                        @foreach($needAttention as $na)
                            <div class="attention-box">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge bg-danger text-white font-monospace">{{ $na->module_code }}</span>
                                    <span class="badge bg-danger bg-opacity-15 text-danger border border-danger border-opacity-25 fw-bold">
                                        <i class="bi bi-hand-thumbs-down-fill"></i> {{ $na->total_negatif }} Negatif
                                    </span>
                                </div>
                                <div class="attention-title fw-bold small mb-2">{{ $na->module_name }}</div>
                                <div class="d-flex align-items-center justify-content-between small text-muted">
                                    <span>Tingkat Kepuasan:</span>
                                    <span class="text-warning fw-bold">{{ $na->satisfaction_rate }}%</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── 3. FILTER & DAFTAR LOG FEEDBACK ── --}}
    <div class="card cika-glass-card p-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-3">
            <div>
                <h6 class="fw-bold mb-1 cika-section-title d-flex align-items-center gap-2">
                    <i class="bi bi-list-stars text-primary"></i>
                    Daftar Suara Masuk (Feedback Log)
                </h6>
                <small class="text-muted">Riwayat klik respon teknisi dari bot Telegram</small>
            </div>

            {{-- Filter Form --}}
            <form method="GET" action="{{ route('feedback.index') }}" class="d-flex align-items-center gap-2 flex-wrap">
                <select name="rating" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                    <option value="">Semua Rating</option>
                    <option value="1" {{ $ratingFilter === '1' ? 'selected' : '' }}>👍 Positif Saja</option>
                    <option value="0" {{ $ratingFilter === '0' ? 'selected' : '' }}>👎 Negatif Saja</option>
                </select>

                <select name="module_id" class="form-select form-select-sm" style="width: auto; max-width: 220px;" onchange="this.form.submit()">
                    <option value="">Semua Modul</option>
                    @foreach($allModules as $mod)
                        <option value="{{ $mod->id }}" {{ $moduleIdFilter == $mod->id ? 'selected' : '' }}>
                            [{{ $mod->code }}] {{ Str::limit($mod->name, 22) }}
                        </option>
                    @endforeach
                </select>

                @if($ratingFilter !== null && $ratingFilter !== '' || $moduleIdFilter)
                    <a href="{{ route('feedback.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-feedback-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 140px;">WAKTU</th>
                        <th>PERTANYAAN TEKNISI</th>
                        <th style="width: 240px;">MODUL ACUAN</th>
                        <th style="width: 130px;">RATING</th>
                        <th style="width: 180px;">USER TELEGRAM</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($feedbacks as $fb)
                    <tr>
                        <td class="text-muted small">
                            <i class="bi bi-clock me-1"></i>
                            {{ $fb->created_at?->format('d M Y') }}
                            <div class="text-secondary small font-monospace">{{ $fb->created_at?->format('H:i:s') }}</div>
                        </td>
                        <td>
                            <div class="fw-bold fb-question-text mb-1" style="line-height: 1.4;">
                                {{ $fb->chatLog->question ?? '-' }}
                            </div>
                            @if(!empty($fb->chatLog->answer))
                                <div class="text-muted small text-truncate" style="max-width: 520px;">
                                    <i class="bi bi-arrow-return-right me-1 text-primary"></i>
                                    {{ Str::limit($fb->chatLog->answer, 110) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($fb->chatLog && $fb->chatLog->module)
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary bg-opacity-15 text-primary border border-primary border-opacity-25 font-monospace">
                                        {{ $fb->chatLog->module->code }}
                                    </span>
                                    <span class="small text-truncate fb-module-name" style="max-width: 150px;">
                                        {{ $fb->chatLog->module->name }}
                                    </span>
                                </div>
                            @else
                                <span class="badge bg-secondary bg-opacity-15 text-secondary border border-secondary border-opacity-25 font-monospace">
                                    NON-SOP / Umum
                                </span>
                            @endif
                        </td>
                        <td>
                            @if ($fb->rating === 1)
                                <span class="badge bg-success bg-opacity-15 text-success border border-success border-opacity-25 px-2 py-1 rounded-pill small fw-bold">
                                    <i class="bi bi-hand-thumbs-up-fill me-1"></i> Membantu
                                </span>
                            @else
                                <span class="badge bg-danger bg-opacity-15 text-danger border border-danger border-opacity-25 px-2 py-1 rounded-pill small fw-bold">
                                    <i class="bi bi-hand-thumbs-down-fill me-1"></i> Kurang
                                </span>
                            @endif
                        </td>
                        <td class="small">
                            @if($fb->chatLog && $fb->chatLog->username)
                                <div class="fw-bold text-primary">&#64;{{ $fb->chatLog->username }}</div>
                            @endif
                            <div class="font-monospace text-muted" style="font-size: .75rem;">
                                ID: {{ $fb->telegram_user_id ?: ($fb->chatLog->telegram_user_id ?? '-') }}
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-chat-heart fs-2 d-block mb-2 opacity-50"></i>
                            Tidak ada data feedback yang cocok dengan kriteria filter.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($feedbacks->hasPages())
            <div class="d-flex justify-content-end mt-4">
                {{ $feedbacks->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
