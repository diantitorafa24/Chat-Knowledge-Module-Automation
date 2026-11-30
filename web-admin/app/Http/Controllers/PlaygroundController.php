<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Setting;
use App\Services\AnswerService;
use App\Services\RagSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class PlaygroundController extends Controller
{
    public function __construct(
        private RagSearchService $ragSearch,
        private AnswerService $answerService,
    ) {
    }

    /**
     * Tampilkan halaman utama AI Playground / Test Simulator.
     */
    public function index()
    {
        $modules = Module::with('category')
            ->where('status', 'active')
            ->orderBy('code')
            ->get();

        $activeModel = Setting::get('ai_chat_model', config('rag.chat_model', 'gemini-1.5-flash'));
        $minScore = (float) Setting::get('rag_min_score', config('rag.min_score', 0.60));
        $topK = (int) Setting::get('rag_max_results', config('rag.top_k', 5));
        
        $systemPrompt = Setting::get('ai_system_prompt', "Kamu adalah CIKA (Chat Intelligence & Knowledge Assistant), asisten AI internal resmi untuk seluruh divisi di Disacloud.");

        return view('playground.index', compact('modules', 'activeModel', 'minScore', 'topK', 'systemPrompt'));
    }

    /**
     * Endpoint API untuk memproses pertanyaan simulasi AI tanpa mengirim ke Telegram.
     */
    public function ask(Request $request): JsonResponse
    {
        $request->validate([
            'question' => 'required|string|max:1000',
            'module_id' => 'nullable|integer',
        ]);

        $question = trim($request->input('question'));
        $moduleId = $request->filled('module_id') ? (int) $request->input('module_id') : null;

        $startTime = microtime(true);

        try {
            // 1. Eksekusi pencarian vektor Qdrant RAG
            $searchResult = $this->ragSearch->search($question, $moduleId);

            $found = $searchResult['found'] ?? false;
            $results = $searchResult['results'] ?? [];
            $imageUrls = $searchResult['image_urls'] ?? [];
            $context = $searchResult['context'] ?? '';
            $topScore = $searchResult['top_score'] ?? null;
            $minScore = $searchResult['min_score'] ?? 0.60;

            // 2. Jika chunk ditemukan, tanyakan ke Gemini AI
            $answer = '';
            if ($found && !empty($context)) {
                $answer = $this->answerService->answer($question, $context);
            } else {
                $answer = "Maaf, CIKA tidak menemukan informasi atau prosedur yang relevan dalam modul SOP untuk pertanyaan ini.\n\nTips: Pastikan kata kunci berkaitan dengan SOP internal, atau coba pilih filter modul yang sesuai.";
            }

            $endTime = microtime(true);
            $latencyMs = round(($endTime - $startTime) * 1000);
            $activeModel = Setting::get('ai_chat_model', config('rag.chat_model', 'gemini-1.5-flash'));
            $systemPrompt = Setting::get('ai_system_prompt', '');

            return response()->json([
                'success' => true,
                'question' => $question,
                'answer' => $answer,
                'found' => $found,
                'top_score' => $topScore,
                'min_score' => $minScore,
                'latency_ms' => $latencyMs,
                'model' => $activeModel,
                'chunks_count' => count($results),
                'chunks' => $results,
                'images' => $imageUrls,
                'system_prompt' => $systemPrompt,
            ]);
        } catch (Throwable $e) {
            $endTime = microtime(true);
            $latencyMs = round(($endTime - $startTime) * 1000);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kendala saat memproses pertanyaan: ' . $e->getMessage(),
                'latency_ms' => $latencyMs,
            ], 500);
        }
    }
}
