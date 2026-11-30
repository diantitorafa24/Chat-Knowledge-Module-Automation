@extends('layouts.app')
@section('title', 'AI Playground')

@push('styles')
<style>
    /* ─── AI PLAYGROUND DEDICATED STYLES ─── */
    .playground-wrapper {
        display: flex;
        flex-direction: column;
        height: calc(100vh - var(--topbar-height) - 48px);
        min-height: 560px;
        gap: 16px;
    }

    .playground-header-card {
        padding: 14px 20px;
        border-radius: 16px;
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-shrink: 0;
    }

    .playground-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 16px;
        flex: 1;
        min-height: 0;
    }

    @media (max-width: 991.98px) {
        .playground-wrapper {
            height: auto;
            min-height: unset;
        }
        .playground-grid {
            grid-template-columns: 1fr;
            height: auto;
        }
    }

    /* ── CHAT PANEL (KOLOM KIRI) ── */
    .chat-panel {
        display: flex;
        flex-direction: column;
        border-radius: 18px;
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
        height: 100%;
        overflow: hidden;
    }

    .chat-history {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        scroll-behavior: smooth;
    }

    .chat-msg {
        display: flex;
        gap: 12px;
        max-width: 88%;
        animation: fadeInMsg 0.25s ease-out;
    }

    @keyframes fadeInMsg {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .chat-msg.user {
        margin-left: auto;
        flex-direction: row-reverse;
    }

    .chat-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1rem;
        font-weight: 700;
    }

    .chat-avatar.cika {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
    }

    .chat-avatar.user {
        background: linear-gradient(135deg, #0ea5e9, #0284c7);
        color: #ffffff;
    }

    .chat-bubble {
        padding: 14px 18px;
        border-radius: 16px;
        font-size: 0.9rem;
        line-height: 1.55;
        position: relative;
        word-break: break-word;
    }

    .chat-msg.cika .chat-bubble {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #1e293b;
        border-top-left-radius: 4px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
    }

    .chat-msg.user .chat-bubble {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        border-top-right-radius: 4px;
        box-shadow: 0 2px 10px rgba(37, 99, 235, 0.25);
    }

    .chat-msg-time {
        font-size: 0.7rem;
        color: #94a3b8;
        margin-top: 4px;
    }

    .chat-msg.user .chat-msg-time {
        color: rgba(255, 255, 255, 0.7);
        text-align: right;
    }

    /* Input area */
    .chat-input-bar {
        padding: 14px 18px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 10px;
        align-items: flex-end;
    }

    .chat-textarea {
        flex: 1;
        resize: none;
        max-height: 120px;
        min-height: 44px;
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 0.9rem;
        border: 1.5px solid #cbd5e1;
        outline: none;
        transition: border-color 0.2s;
    }

    .chat-textarea:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .btn-send {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: white;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        cursor: pointer;
        transition: all 0.2s;
        flex-shrink: 0;
    }

    .btn-send:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
    }

    .btn-send:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    /* ── SUGGESTED CHIPS ── */
    .suggested-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 10px 18px;
        background: #f8fafc;
        border-top: 1px dashed #e2e8f0;
    }

    .chip-item {
        font-size: 0.76rem;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 20px;
        background: #ffffff;
        color: #3b82f6;
        border: 1px solid #bfdbfe;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .chip-item:hover {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
        transform: translateY(-1px);
    }

    /* ── INSPECTOR PANEL (KOLOM KANAN) ── */
    .inspector-panel {
        display: flex;
        flex-direction: column;
        border-radius: 18px;
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
        height: 100%;
        overflow: hidden;
    }

    .inspector-header {
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }

    .inspector-body {
        flex: 1;
        overflow-y: auto;
        padding: 18px;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    /* Metrics Grid */
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .metric-card {
        padding: 12px 14px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .metric-card .label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .metric-card .val {
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f172a;
    }

    /* Chunk cards */
    .chunk-card {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        overflow: hidden;
        transition: border-color 0.2s;
    }

    .chunk-card-header {
        padding: 10px 14px;
        background: #f1f5f9;
        font-size: 0.78rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #e2e8f0;
    }

    .chunk-card-body {
        padding: 12px 14px;
        font-size: 0.82rem;
        line-height: 1.5;
        color: #334155;
        white-space: pre-wrap;
        word-break: break-word;
        max-height: 160px;
        overflow-y: auto;
    }

    /* ── DARK MODE OVERRIDES ── */
    html.dark-mode .playground-header-card,
    html.dark-mode .chat-panel,
    html.dark-mode .inspector-panel,
    html.dark-mode .chat-input-bar {
        background: #111827 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }

    html.dark-mode .suggested-chips,
    html.dark-mode .inspector-header {
        background: #0d1527 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }

    html.dark-mode .chip-item {
        background: #1e293b !important;
        color: #93c5fd !important;
        border-color: rgba(59, 130, 246, 0.3) !important;
    }

    html.dark-mode .chip-item:hover {
        background: #2563eb !important;
        color: #ffffff !important;
    }

    html.dark-mode .chat-msg.cika .chat-bubble {
        background: #1e293b !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #f8fafc !important;
    }

    html.dark-mode .chat-textarea {
        background: #0b1120 !important;
        border-color: rgba(255, 255, 255, 0.18) !important;
        color: #f8fafc !important;
    }

    html.dark-mode .metric-card {
        background: #0d1527 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }

    html.dark-mode .metric-card .label {
        color: #94a3b8 !important;
    }

    html.dark-mode .metric-card .val {
        color: #f8fafc !important;
    }

    html.dark-mode .chunk-card {
        background: #0d1527 !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
    }

    html.dark-mode .chunk-card-header {
        background: #162238 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        color: #e2e8f0 !important;
    }

    html.dark-mode .chunk-card-body {
        color: #cbd5e1 !important;
    }
</style>
@endpush

@section('content')
<div class="playground-wrapper">

    {{-- ── TOP CONTROLS & FILTER BAR ── --}}
    <div class="playground-header-card">
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center justify-content-center rounded-3 text-white" style="width:42px;height:42px;background:linear-gradient(135deg,#3b82f6,#6366f1);box-shadow:0 4px 12px rgba(59,130,246,0.35);">
                <i class="bi bi-robot fs-5"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    AI Playground & Simulator
                    <span class="badge bg-success" style="font-size:.65rem;padding:3px 8px;">Sandbox Aman</span>
                </h5>
                <p class="text-muted small mb-0">Uji coba jawaban AI dan verifikasi dokumen SOP secara live tanpa mengirim notifikasi ke Telegram.</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            {{-- Filter spesifik modul --}}
            <select id="moduleFilter" class="form-select form-select-sm" style="width:auto;min-width:210px;">
                <option value="">-- Semua Modul Aktif --</option>
                @foreach($modules as $mod)
                    <option value="{{ $mod->id }}">[{{ $mod->code }}] {{ Str::limit($mod->name, 28) }}</option>
                @endforeach
            </select>

            <button type="button" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1" id="btnClearChat" title="Mulai sesi obrolan baru">
                <i class="bi bi-trash3"></i> Bersihkan Chat
            </button>
        </div>
    </div>

    {{-- ── 2-COLUMN GRID (CHAT SIMULATOR + X-RAY INSPECTOR) ── --}}
    <div class="playground-grid">

        {{-- KOLOM KIRI: LIVE CHAT SIMULATOR --}}
        <div class="chat-panel">
            <div class="chat-history" id="chatHistory">
                {{-- Welcome Message from CIKA --}}
                <div class="chat-msg cika">
                    <div class="chat-avatar cika">
                        <i class="bi bi-robot"></i>
                    </div>
                    <div>
                        <div class="chat-bubble">
                            <strong>Halo! Saya CIKA Simulator. 👋</strong><br>
                            Ini adalah lingkungan pengujian terisolasi. Anda bisa mencoba menanyakan SOP apa pun yang ada di database Disacloud. Panel di sebelah kanan akan memperlihatkan modul mana yang diambil dan skor akurasinya!
                        </div>
                        <div class="chat-msg-time">Sekarang</div>
                    </div>
                </div>
            </div>

            {{-- Suggested Prompt Chips --}}
            <div class="suggested-chips">
                <span class="text-muted small align-self-center me-1" style="font-size:0.72rem;">Coba tanya:</span>
                <span class="chip-item" onclick="usePrompt('cika cara ganti password wifi pelanggan')">
                    <i class="bi bi-lightning-charge-fill text-warning"></i> Ganti Password Wifi
                </span>
                <span class="chip-item" onclick="usePrompt('cara cek redaman modem atau OLT')">
                    <i class="bi bi-lightning-charge-fill text-warning"></i> Cek Redaman
                </span>
                <span class="chip-item" onclick="usePrompt('bagaimana cara menghubungkan billix ke mikrotik?')">
                    <i class="bi bi-lightning-charge-fill text-warning"></i> Billix ke Mikrotik
                </span>
                <span class="chip-item" onclick="usePrompt('migrasi PPPoE local secret ke PPPoE RADIUS')">
                    <i class="bi bi-lightning-charge-fill text-warning"></i> Migrasi PPPoE RADIUS
                </span>
            </div>

            {{-- Chat Input Bar --}}
            <div class="chat-input-bar">
                <textarea id="chatInput" class="chat-textarea" placeholder="Ketik pertanyaan untuk menguji respon CIKA... (Tekan Enter untuk kirim, Shift+Enter untuk baris baru)" rows="1"></textarea>
                <button type="button" class="btn-send" id="btnSend" title="Kirim Pertanyaan">
                    <i class="bi bi-send-fill" id="sendIcon"></i>
                </button>
            </div>
        </div>

        {{-- KOLOM KANAN: AI INSPECTOR & X-RAY --}}
        <div class="inspector-panel">
            <div class="inspector-header">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-search text-primary fs-5"></i>
                    <strong style="font-size:0.95rem;">AI Inspector & X-Ray</strong>
                </div>
                <span id="ragStatusBadge" class="badge bg-secondary">Menunggu Input</span>
            </div>

            <div class="inspector-body" id="inspectorContent">
                {{-- Placeholder saat belum ada chat --}}
                <div class="text-center py-5 my-auto text-muted" id="emptyInspector">
                    <i class="bi bi-cpu fs-1 d-block mb-3 opacity-50 text-primary"></i>
                    <h6 class="fw-bold">Belum Ada Sesi Pertanyaan</h6>
                    <p class="small mb-0 px-3">Kirim sebuah pertanyaan di jendela chat sebelah kiri untuk membedah skor akurasi, potongan modul SOP (chunks) yang diambil dari Qdrant, dan waktu respon AI.</p>
                </div>

                {{-- Konten Dinamis yang akan muncul setelah ada chat --}}
                <div id="inspectorDetails" style="display:none;" class="d-flex flex-direction-column gap-3">
                    
                    {{-- Metrik Utama --}}
                    <div class="metrics-grid">
                        <div class="metric-card">
                            <div class="label"><i class="bi bi-stopwatch me-1"></i> Waktu Respon</div>
                            <div class="val text-primary" id="valLatency">- ms</div>
                        </div>
                        <div class="metric-card">
                            <div class="label"><i class="bi bi-bullseye me-1"></i> Top Match Score</div>
                            <div class="val text-success" id="valScore">- %</div>
                        </div>
                        <div class="metric-card">
                            <div class="label"><i class="bi bi-cpu me-1"></i> Engine Model</div>
                            <div class="val" style="font-size:0.88rem;" id="valModel">{{ $activeModel }}</div>
                        </div>
                        <div class="metric-card">
                            <div class="label"><i class="bi bi-layers me-1"></i> Chunks Relevan</div>
                            <div class="val text-info" id="valChunksCount">0</div>
                        </div>
                    </div>

                    {{-- Nav Tabs untuk Inspector --}}
                    <ul class="nav nav-tabs nav-fill small mt-2" id="inspectorTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold py-2" id="tab-chunks-btn" data-bs-toggle="tab" data-bs-target="#tab-chunks" type="button" role="tab">
                                <i class="bi bi-file-earmark-text me-1"></i> Chunks Terpanggil
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold py-2" id="tab-images-btn" data-bs-toggle="tab" data-bs-target="#tab-images" type="button" role="tab">
                                <i class="bi bi-images me-1"></i> Gambar Terkait (<span id="imgCount">0</span>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold py-2" id="tab-prompt-btn" data-bs-toggle="tab" data-bs-target="#tab-prompt" type="button" role="tab">
                                <i class="bi bi-code-slash me-1"></i> System Prompt
                            </button>
                        </li>
                    </ul>

                    {{-- Isi Tabs --}}
                    <div class="tab-content pt-2" id="inspectorTabContent">
                        {{-- Tab 1: Chunks List --}}
                        <div class="tab-pane fade show active" id="tab-chunks" role="tabpanel">
                            <div id="chunksList" class="d-flex flex-column gap-2">
                                {{-- Di-inject lewat Javascript --}}
                            </div>
                        </div>

                        {{-- Tab 2: Matched Images --}}
                        <div class="tab-pane fade" id="tab-images" role="tabpanel">
                            <div id="imagesList" class="d-flex flex-column gap-2 text-center">
                                {{-- Di-inject lewat Javascript --}}
                            </div>
                        </div>

                        {{-- Tab 3: System Prompt --}}
                        <div class="tab-pane fade" id="tab-prompt" role="tabpanel">
                            <div class="p-3 rounded-3" style="background:#090e1a;color:#a5f3fc;font-family:monospace;font-size:0.75rem;max-height:260px;overflow-y:auto;white-space:pre-wrap;">{{ $systemPrompt }}</div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    const chatHistory = document.getElementById('chatHistory');
    const chatInput = document.getElementById('chatInput');
    const btnSend = document.getElementById('btnSend');
    const sendIcon = document.getElementById('sendIcon');
    const btnClearChat = document.getElementById('btnClearChat');
    const moduleFilter = document.getElementById('moduleFilter');

    // Inspector elements
    const emptyInspector = document.getElementById('emptyInspector');
    const inspectorDetails = document.getElementById('inspectorDetails');
    const ragStatusBadge = document.getElementById('ragStatusBadge');
    const valLatency = document.getElementById('valLatency');
    const valScore = document.getElementById('valScore');
    const valModel = document.getElementById('valModel');
    const valChunksCount = document.getElementById('valChunksCount');
    const chunksList = document.getElementById('chunksList');
    const imagesList = document.getElementById('imagesList');
    const imgCount = document.getElementById('imgCount');

    let isProcessing = false;

    // Auto-expand textarea
    chatInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });

    // Enter to send
    chatInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    btnSend.addEventListener('click', sendMessage);

    function usePrompt(text) {
        chatInput.value = text;
        chatInput.focus();
        sendMessage();
    }

    btnClearChat.addEventListener('click', function() {
        chatHistory.innerHTML = `
            <div class="chat-msg cika">
                <div class="chat-avatar cika">
                    <i class="bi bi-robot"></i>
                </div>
                <div>
                    <div class="chat-bubble">
                        <strong>Sesi Obrolan Dibersihkan. 🧹</strong><br>
                        Silakan ajukan pertanyaan baru untuk pengujian.
                    </div>
                    <div class="chat-msg-time">Sekarang</div>
                </div>
            </div>
        `;
        emptyInspector.style.display = 'block';
        inspectorDetails.style.display = 'none';
        ragStatusBadge.className = 'badge bg-secondary';
        ragStatusBadge.textContent = 'Menunggu Input';
    });

    function escapeHtml(str) {
        return (str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function appendMessage(sender, text) {
        const now = new Date();
        const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        const isUser = sender === 'user';

        const msgDiv = document.createElement('div');
        msgDiv.className = `chat-msg ${isUser ? 'user' : 'cika'}`;

        const formattedText = escapeHtml(text).replace(/\n/g, '<br>');

        msgDiv.innerHTML = `
            <div class="chat-avatar ${isUser ? 'user' : 'cika'}">
                <i class="bi ${isUser ? 'bi-person-fill' : 'bi-robot'}"></i>
            </div>
            <div>
                <div class="chat-bubble">${formattedText}</div>
                <div class="chat-msg-time">${timeStr}</div>
            </div>
        `;

        chatHistory.appendChild(msgDiv);
        chatHistory.scrollTop = chatHistory.scrollHeight;
        return msgDiv;
    }

    async function sendMessage() {
        const question = chatInput.value.trim();
        if (!question || isProcessing) return;

        isProcessing = true;
        btnSend.disabled = true;
        sendIcon.className = 'spinner-border spinner-border-sm';

        // 1. Tambah bubble user
        appendMessage('user', question);
        chatInput.value = '';
        chatInput.style.height = 'auto';

        // 2. Tambah placeholder loading bubble CIKA
        const loadingMsg = appendMessage('cika', 'Sedang mencari dokumen di Qdrant dan menyusun jawaban...');
        loadingMsg.id = 'loadingBubble';

        // Update inspector badge
        ragStatusBadge.className = 'badge bg-warning text-dark';
        ragStatusBadge.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mencari Vektor...';

        const moduleId = moduleFilter.value;

        try {
            const response = await fetch("{{ route('playground.ask') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    question: question,
                    module_id: moduleId ? parseInt(moduleId) : null
                })
            });

            const data = await response.json();

            // Hapus loading bubble
            loadingMsg.remove();

            if (data.success) {
                // Tampilkan jawaban CIKA asli
                appendMessage('cika', data.answer);

                // Update Inspector
                renderInspector(data);
            } else {
                appendMessage('cika', '❌ ' + (data.message || 'Gagal memproses pertanyaan.'));
                ragStatusBadge.className = 'badge bg-danger';
                ragStatusBadge.textContent = 'Gagal';
            }
        } catch (err) {
            loadingMsg.remove();
            appendMessage('cika', '❌ Terjadi kesalahan jaringan saat menghubungi server: ' + err.message);
            ragStatusBadge.className = 'badge bg-danger';
            ragStatusBadge.textContent = 'Error Jaringan';
        } finally {
            isProcessing = false;
            btnSend.disabled = false;
            sendIcon.className = 'bi bi-send-fill';
            chatInput.focus();
        }
    }

    function renderInspector(data) {
        emptyInspector.style.display = 'none';
        inspectorDetails.style.display = 'flex';

        // 1. Status Badge
        if (data.found) {
            ragStatusBadge.className = 'badge bg-success';
            ragStatusBadge.innerHTML = '<i class="bi bi-check-circle me-1"></i> Vektor Ditemukan';
        } else {
            ragStatusBadge.className = 'badge bg-warning text-dark';
            ragStatusBadge.innerHTML = '<i class="bi bi-exclamation-triangle me-1"></i> Tidak Ada Modul Cocok';
        }

        // 2. Metrik
        valLatency.textContent = data.latency_ms + ' ms';
        valScore.textContent = data.top_score ? (data.top_score * 100).toFixed(1) + '%' : '0%';
        valModel.textContent = data.model || 'gemini-1.5-flash';
        valChunksCount.textContent = (data.chunks || []).length;

        // 3. Render Chunks
        chunksList.innerHTML = '';
        const chunks = data.chunks || [];
        if (chunks.length === 0) {
            chunksList.innerHTML = '<div class="text-muted small text-center py-3">Tidak ada chunk yang memenuhi ambang batas relevansi minimum (' + (data.min_score * 100) + '%).</div>';
        } else {
            chunks.forEach((chunk, i) => {
                const scorePercent = (chunk.score * 100).toFixed(1);
                const scoreColor = chunk.score >= 0.75 ? '#10b981' : (chunk.score >= 0.60 ? '#f59e0b' : '#ef4444');

                const card = document.createElement('div');
                card.className = 'chunk-card';
                card.innerHTML = `
                    <div class="chunk-card-header">
                        <span class="d-flex align-items-center gap-2">
                            <span class="badge" style="background:#2563eb;color:#ffffff;">#${i + 1}</span>
                            <strong>${escapeHtml(chunk.module_code || 'MOD')}</strong> - ${escapeHtml(chunk.module_name || 'Modul')}
                        </span>
                        <span class="badge" style="background:${scoreColor}22;color:${scoreColor};border:1px solid ${scoreColor}44;">
                            Match: ${scorePercent}%
                        </span>
                    </div>
                    ${chunk.section ? `<div class="px-3 pt-2 small text-muted"><i class="bi bi-geo-alt me-1"></i>${escapeHtml(chunk.section)}${chunk.subsection ? ' > ' + escapeHtml(chunk.subsection) : ''}</div>` : ''}
                    <div class="chunk-card-body">${escapeHtml(chunk.content)}</div>
                `;
                chunksList.appendChild(card);
            });
        }

        // 4. Render Images
        imagesList.innerHTML = '';
        const images = data.images || [];
        imgCount.textContent = images.length;
        if (images.length === 0) {
            imagesList.innerHTML = '<div class="text-muted small py-3">Tidak ada lampiran screenshot/gambar terkait pada potongan modul ini.</div>';
        } else {
            images.forEach(url => {
                const imgWrap = document.createElement('div');
                imgWrap.className = 'border rounded-3 p-2 bg-white';
                imgWrap.innerHTML = `
                    <img src="${url}" class="img-fluid rounded-2 mb-1" style="max-height:220px;object-fit:contain;" alt="Gambar Terkait">
                    <div class="small"><a href="${url}" target="_blank" class="text-decoration-none">Buka Resolusi Penuh <i class="bi bi-box-arrow-up-right"></i></a></div>
                `;
                imagesList.appendChild(imgWrap);
            });
        }
    }
</script>
@endpush
