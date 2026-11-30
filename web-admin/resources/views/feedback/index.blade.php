@extends('layouts.app')

@section('title', 'Feedback Analytics')
@section('heading', 'Feedback Analytics')

@push('styles')
<style>
    .fb-stat-card {
        border-radius: 16px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        background: #ffffff;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
        padding: 20px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        position: relative;
        overflow: hidden;
    }
    .fb-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.07);
    }
    .fb-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }
    .satisfaction-bar {
        height: 8px;
        border-radius: 4px;
        background: #e2e8f0;
        overflow: hidden;
        display: flex;
    }
    .satisfaction-bar-fill {
        height: 100%;
        transition: width 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .table-feedback th {
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 700;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    [data-bs-theme="dark"] .fb-stat-card {
        background: #1e293b;
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
    }
    [data-bs-theme="dark"] .satisfaction-bar {
        background: #334155;
    }
    [data-bs-theme="dark"] .table-feedback th {
        background: #1e293b;
        color: #94a3b8;
        border-color: #334155;
    }
    .badge-rating-pos {
        background: rgba(34, 197, 94, 0.15);
        color: #16a34a;
        border: 1px solid rgba(34, 197, 94, 0.3);
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 8px;
    }
    .badge-rating-neg {
        background: rgba(239, 68, 68, 0.15);
        color: #dc2626;
        border: 1px solid rgba(239, 68, 68, 0.3);
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 8px;
    }
    [data-bs-theme="dark"] .badge-rating-pos {
        background: rgba(34, 197, 94, 0.2);
        color: #4ade80;
        border-color: rgba(34, 197, 94, 0.4);
    }
    [data-bs-theme="dark"] .badge-rating-neg {
        background: rgba(239, 68, 68, 0.2);
        color: #f87171;
        border-color: rgba(239, 68, 68, 0.4);
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column gap-4">

    {{-- ── 1. KPI SUMMARY CARDS ── --}}
    <div class="row g-3">
        {{-- Total Feedback --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="fb-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase tracking-wide mb-1">Total Suara</div>
                    <div class="fs-2 fw-bolder">{{ number_format($total) }}</div>
                    <div class="small text-muted mt-1"><i class="bi bi-chat-heart text-primary me-1"></i>Respons teknisi</div>
                </div>
                <div class="fb-stat-icon" style="background: rgba(59, 130, 246, 0.12); color: #3b82f6;">
                    <i class="bi bi-chat-square-text"></i>
                </div>
            </div>
        </div>

        {{-- Positif (Membantu) --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="fb-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase tracking-wide mb-1">Puas / Terbantu</div>
                    <div class="fs-2 fw-bolder text-success">{{ number_format($positif) }}</div>
                    <div class="small text-muted mt-1"><i class="bi bi-hand-thumbs-up-fill text-success me-1"></i>Jawaban akurat</div>
                </div>
                <div class="fb-stat-icon" style="background: rgba(34, 197, 94, 0.12); color: #22c55e;">
                    <i class="bi bi-hand-thumbs-up"></i>
                </div>
            </div>
        </div>

        {{-- Negatif (Kurang) --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="fb-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase tracking-wide mb-1">Kurang Membantu</div>
                    <div class="fs-2 fw-bolder text-danger">{{ number_format($negatif) }}</div>
                    <div class="small text-muted mt-1"><i class="bi bi-hand-thumbs-down-fill text-danger me-1"></i>Perlu evaluasi</div>
                </div>
                <div class="fb-stat-icon" style="background: rgba(239, 68, 68, 0.12); color: #ef4444;">
                    <i class="bi bi-hand-thumbs-down"></i>
                </div>
            </div>
        </div>

        {{-- Tingkat Kepuasan --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="fb-stat-card">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase tracking-wide mb-1">Kepuasan AI</div>
                        <div class="fs-2 fw-bolder {{ $rate >= 75 ? 'text-success' : ($rate >= 50 ? 'text-warning' : 'text-danger') }}">
                            {{ $rate }}%
                        </div>
                    </div>
                    <div class="fb-stat-icon" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                        <i class="bi bi-stars"></i>
                    </div>
                </div>
                <div class="satisfaction-bar">
                    <div class="satisfaction-bar-fill bg-success" style="width: {{ $rate }}%;"></div>
                    <div class="satisfaction-bar-fill bg-danger" style="width: {{ 100 - $rate }}%;"></div>
                </div>
                <div class="d-flex justify-content-between text-muted" style="font-size: 0.72rem; margin-top: 4px;">
                    <span>👍 {{ $positif }}</span>
                    <span>👎 {{ $negatif }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── 2. BREAKDOWN PER MODUL & PERINGATAN MODUL BUTUH EVALUASI ── --}}
    <div class="row g-3">
        {{-- Kolom Kiri: Breakdown Kepuasan Per Modul SOP --}}
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-1 d-flex align-items-center gap-2">
                            <i class="bi bi-bar-chart-steps text-primary"></i>
                            Tingkat Kepuasan per Modul SOP
                        </h6>
                        <p class="text-muted small mb-0">Performa akurasi jawaban CIKA berdasarkan feedback teknisi per modul</p>
                    </div>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill small">
                        {{ $moduleStats->count() }} Modul Terdampak
                    </span>
                </div>
                <div class="card-body px-4 pb-4">
                    @if($moduleStats->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                            Belum ada feedback yang masuk dari teknisi Telegram.
                        </div>
                    @else
                        <div class="d-flex flex-column gap-3 mt-2">
                            @foreach($moduleStats as $ms)
                                @php
                                    $satRate = $ms->satisfaction_rate;
                                    $colorClass = $satRate >= 75 ? 'bg-success' : ($satRate >= 50 ? 'bg-warning' : 'bg-danger');
                                    $textColor = $satRate >= 75 ? 'text-success' : ($satRate >= 50 ? 'text-warning' : 'text-danger');
                                @endphp
                                <div class="p-3 rounded-3 border" style="background: rgba(248, 250, 252, 0.6);">
                                    <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-secondary-subtle text-secondary border font-monospace">{{ $ms->module_code }}</span>
                                            <span class="fw-semibold">{{ $ms->module_name }}</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="small text-muted">
                                                <i class="bi bi-hand-thumbs-up text-success"></i> {{ $ms->total_positif }}
                                                &nbsp;|&nbsp;
                                                <i class="bi bi-hand-thumbs-down text-danger"></i> {{ $ms->total_negatif }}
                                            </span>
                                            <span class="fw-bold {{ $textColor }}">{{ $satRate }}%</span>
                                        </div>
                                    </div>
                                    <div class="satisfaction-bar" style="height: 6px;">
                                        <div class="satisfaction-bar-fill {{ $colorClass }}" style="width: {{ $satRate }}%;"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Sinyal Modul Butuh Evaluasi (Negatif Terbanyak) --}}
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-2">
                    <h6 class="fw-bold mb-1 d-flex align-items-center gap-2 text-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        Perlu Evaluasi Segera
                    </h6>
                    <p class="text-muted small mb-0">Modul yang sering dinilai "Kurang Membantu" (👎)</p>
                </div>
                <div class="card-body px-4 pb-4">
                    @if($needAttention->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <div class="rounded-circle bg-success-subtle text-success d-inline-flex p-3 mb-3">
                                <i class="bi bi-shield-check fs-2"></i>
                            </div>
                            <div class="fw-semibold text-body">Semua Modul Berjalan Baik!</div>
                            <small class="text-muted">Tidak ada modul dengan laporan komplain negatif yang menumpuk.</small>
                        </div>
                    @else
                        <div class="d-flex flex-column gap-3">
                            @foreach($needAttention as $na)
                                <div class="border border-danger-subtle bg-danger-subtle bg-opacity-10 rounded-3 p-3">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="badge bg-danger text-white font-monospace">{{ $na->module_code }}</span>
                                        <span class="badge bg-danger-subtle text-danger fw-bold">
                                            <i class="bi bi-hand-thumbs-down-fill"></i> {{ $na->total_negatif }} Suara Negatif
                                        </span>
                                    </div>
                                    <div class="fw-semibold small text-body mb-2">{{ $na->module_name }}</div>
                                    <div class="small text-muted d-flex align-items-center gap-1">
                                        <i class="bi bi-info-circle"></i> Kepuasan hanya <strong>{{ $na->satisfaction_rate }}%</strong>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── 3. FILTER & TABEL DAFTAR FEEDBACK DETAIL ── --}}
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-3">
            <div class="d-flex flex-column flex-md-row md-align-items-center justify-content-between gap-3">
                <div>
                    <h6 class="fw-bold mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-list-check text-primary"></i>
                        Daftar Suara Masuk (Feedback Log)
                    </h6>
                    <p class="text-muted small mb-0">Riwayat klik tombol Membantu / Kurang dari bot Telegram</p>
                </div>

                {{-- Filter controls --}}
                <form method="GET" action="{{ route('feedback.index') }}" class="d-flex align-items-center gap-2 flex-wrap">
                    {{-- Filter Rating --}}
                    <select name="rating" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                        <option value="">Semua Rating</option>
                        <option value="1" {{ $ratingFilter === '1' ? 'selected' : '' }}>👍 Positif Saja</option>
                        <option value="0" {{ $ratingFilter === '0' ? 'selected' : '' }}>👎 Negatif Saja</option>
                    </select>

                    {{-- Filter Modul --}}
                    <select name="module_id" class="form-select form-select-sm" style="width: auto; max-width: 200px;" onchange="this.form.submit()">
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
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-feedback">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 160px;">Waktu</th>
                        <th style="min-width: 250px;">Pertanyaan Teknisi</th>
                        <th style="min-width: 200px;">Modul Acuan</th>
                        <th style="width: 140px;">Rating</th>
                        <th style="width: 180px;">User Telegram</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($feedbacks as $fb)
                    <tr>
                        <td class="ps-4 text-muted small">
                            <i class="bi bi-clock me-1 opacity-75"></i>
                            {{ $fb->created_at?->format('d M Y') }}
                            <div class="text-secondary small">{{ $fb->created_at?->format('H:i:s') }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-body" style="line-height: 1.4;">
                                {{ $fb->chatLog->question ?? '-' }}
                            </div>
                            @if(!empty($fb->chatLog->answer))
                                <div class="text-muted small text-truncate mt-1" style="max-width: 480px;">
                                    <i class="bi bi-reply-fill rotate-180 text-secondary me-1"></i>
                                    {{ Str::limit($fb->chatLog->answer, 100) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($fb->chatLog && $fb->chatLog->module)
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace">
                                        {{ $fb->chatLog->module->code }}
                                    </span>
                                    <span class="small text-truncate" style="max-width: 160px;">
                                        {{ $fb->chatLog->module->name }}
                                    </span>
                                </div>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border font-monospace">NON-SOP / Umum</span>
                            @endif
                        </td>
                        <td>
                            @if ($fb->rating === 1)
                                <span class="badge-rating-pos d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-hand-thumbs-up-fill"></i> Membantu
                                </span>
                            @else
                                <span class="badge-rating-neg d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-hand-thumbs-down-fill"></i> Kurang
                                </span>
                            @endif
                        </td>
                        <td class="text-muted small">
                            @if($fb->chatLog && $fb->chatLog->username)
                                <div class="fw-semibold text-primary">&#64;{{ $fb->chatLog->username }}</div>
                            @endif
                            <div class="font-monospace small text-secondary">
                                ID: {{ $fb->telegram_user_id ?: ($fb->chatLog->telegram_user_id ?? '-') }}
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-emoji-smile fs-2 d-block mb-2 text-secondary opacity-50"></i>
                            Tidak ada data feedback yang cocok dengan kriteria filter.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($feedbacks->hasPages())
            <div class="card-footer bg-transparent border-0 py-3 px-4 d-flex justify-content-end">
                {{ $feedbacks->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
