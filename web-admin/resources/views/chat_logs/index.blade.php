@extends('layouts.app')

@section('title', $unansweredOnly ? 'Unanswered Questions' : 'Chat Logs')
@section('heading', $unansweredOnly ? 'Unanswered Questions' : 'Chat Logs')

@push('styles')
<style>
    .log-answer-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }
    html.dark-mode .log-answer-box {
        background: #0d1527 !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #f8fafc !important;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
    <div>
        <h5 class="fw-bold mb-1">{{ $unansweredOnly ? 'Unanswered Questions (Pertanyaan Belum Terjawab)' : 'Riwayat Percakapan (Chat Logs)' }}</h5>
        <p class="text-muted small mb-0">Total: <strong>{{ $logs->total() }}</strong> percakapan tercatat dari bot Telegram CIKA</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        @if ($unansweredOnly)
            <a href="{{ route('chat-logs.unanswered.export') }}" class="btn btn-sm btn-success d-flex align-items-center gap-2" title="Unduh daftar pertanyaan belum terjawab ke file Excel (.xlsx) berformat tabel rapi">
                <i class="bi bi-file-earmark-excel-fill"></i>
                <span>Export Excel (.xlsx)</span>
            </a>
            <a href="{{ route('chat-logs.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-chat-left-text me-1"></i> Semua Chat
            </a>
        @else
            <a href="{{ route('chat-logs.export') }}" class="btn btn-sm btn-success d-flex align-items-center gap-2" title="Unduh seluruh riwayat chat ke file Excel (.xlsx) berformat tabel rapi">
                <i class="bi bi-file-earmark-excel-fill"></i>
                <span>Export Excel (.xlsx)</span>
            </a>
            <a href="{{ route('chat-logs.unanswered') }}" class="btn btn-sm btn-outline-warning">
                <i class="bi bi-exclamation-circle me-1"></i> Filter Unanswered
            </a>
        @endif
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="table-responsive">
        <table class="table table-hover align-top mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 130px;">Waktu</th>
                    <th style="width: 140px;">User</th>
                    <th>Pertanyaan</th>
                    <th>Jawaban</th>
                    <th style="width: 100px;">Modul</th>
                    <th style="width: 130px;">Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($logs as $log)
                <tr>
                    <td class="text-muted small">{{ $log->created_at?->format('d M Y H:i') }}</td>
                    <td>
                        <strong style="font-size:0.86rem;">{{ $log->username ? '@' . $log->username : '-' }}</strong><br>
                        <span class="text-muted small">{{ $log->telegram_user_id }}</span>
                    </td>
                    <td style="max-width: 260px;">{{ $log->question }}</td>
                    <td style="max-width: 320px;">
                        @if ($log->answer)
                            <details>
                                <summary class="text-muted">{{ \Illuminate\Support\Str::limit($log->answer, 75) }}</summary>
                                <div class="mt-2 p-2 rounded-2 log-answer-box">
                                    <div class="d-flex justify-content-end mb-1">
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size:0.72rem;" onclick="copyAnswer(this)">
                                            <i class="bi bi-clipboard me-1"></i> Salin
                                        </button>
                                    </div>
                                    <pre class="mb-0 small text-content" style="white-space: pre-wrap;font-family:inherit;">{{ $log->answer }}</pre>
                                </div>
                            </details>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td>
                        @if ($log->module)
                            <span class="badge" style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;font-weight:700;">{{ $log->module->code }}</span>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td>
                        @if ($log->is_answered)
                            <span class="badge bg-success">Terjawab</span>
                        @else
                            <span class="badge bg-warning text-dark">Tidak ditemukan</span>
                        @endif

                        @php $fb = $log->feedback->first(); @endphp
                        @if ($fb)
                            <div class="mt-1">
                                @if ($fb->rating === 1)
                                    <span class="badge" style="background:rgba(16,185,129,0.15);color:#10b981;border:1px solid rgba(16,185,129,0.3);" title="Teknisi menilai jawaban membantu">
                                        <i class="bi bi-hand-thumbs-up-fill"></i> Membantu
                                    </span>
                                @else
                                    <span class="badge" style="background:rgba(239,68,68,0.15);color:#ef4444;border:1px solid rgba(239,68,68,0.3);" title="{{ $fb->comment ?: 'Teknisi menilai jawaban kurang' }}">
                                        <i class="bi bi-hand-thumbs-down-fill"></i> Kurang
                                    </span>
                                @endif
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada percakapan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{ $logs->links() }}

@push('scripts')
<script>
    function copyAnswer(btn) {
        const textElement = btn.closest('div.mt-2').querySelector('.text-content');
        if (!textElement) return;

        navigator.clipboard.writeText(textElement.innerText.trim()).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check2 text-success me-1"></i> Disalin!';
            setTimeout(() => { btn.innerHTML = orig; }, 2000);
        }).catch(err => {
            console.error('Gagal menyalin:', err);
        });
    }
</script>
@endpush
@endsection
