<?php

namespace App\Http\Controllers;

use App\Models\ChatLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChatLogController extends Controller
{
    public function index()
    {
        $logs = ChatLog::with(['module', 'feedback'])->latest()->paginate(20);

        return view('chat_logs.index', ['logs' => $logs, 'unansweredOnly' => false]);
    }

    public function unanswered()
    {
        $logs = ChatLog::with(['module', 'feedback'])->where('is_answered', false)->latest()->paginate(20);

        return view('chat_logs.index', ['logs' => $logs, 'unansweredOnly' => true]);
    }

    /**
     * Export seluruh chat log ke file CSV / Excel.
     */
    public function export(Request $request): StreamedResponse
    {
        return $this->streamCsv(false);
    }

    /**
     * Export hanya pertanyaan unanswered (belum terjawab) ke CSV.
     */
    public function exportUnanswered(Request $request): StreamedResponse
    {
        return $this->streamCsv(true);
    }

    /**
     * Helper stream CSV dengan chunking hemat RAM dan UTF-8 BOM.
     */
    private function streamCsv(bool $unansweredOnly): StreamedResponse
    {
        $filename = ($unansweredOnly ? 'cika_unanswered_' : 'cika_chat_logs_') . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($unansweredOnly) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM untuk Microsoft Excel agar huruf dan simbol tidak acak-acakan
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Kolom CSV
            fputcsv($handle, [
                'ID',
                'Waktu',
                'Username Telegram',
                'Telegram User ID',
                'ID Grup',
                'Pertanyaan',
                'Jawaban CIKA',
                'Kode Modul',
                'Nama Modul',
                'Status Jawaban',
                'Feedback Teknisi',
            ]);

            $query = ChatLog::with(['module', 'feedback'])->latest();
            if ($unansweredOnly) {
                $query->where('is_answered', false);
            }

            // Stream dalam batch 200 baris agar penggunaan RAM tetap minimal
            $query->chunk(200, function ($logs) use ($handle) {
                foreach ($logs as $log) {
                    $feedbackText = '-';
                    $fb = $log->feedback->first();
                    if ($fb) {
                        $feedbackText = ($fb->rating === 1) ? 'Membantu (👍)' : 'Kurang (👎)';
                        if (!empty($fb->comment)) {
                            $feedbackText .= ' - ' . $fb->comment;
                        }
                    }

                    fputcsv($handle, [
                        $log->id,
                        $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '-',
                        $log->username ? '@' . $log->username : '-',
                        $log->telegram_user_id ?? '-',
                        $log->group_id ?? '-',
                        $log->question,
                        $log->answer ?? '-',
                        $log->module->code ?? '-',
                        $log->module->name ?? '-',
                        $log->is_answered ? 'Terjawab' : 'Tidak Ditemukan',
                        $feedbackText,
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}
