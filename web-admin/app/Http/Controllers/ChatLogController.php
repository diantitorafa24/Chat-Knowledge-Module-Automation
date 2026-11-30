<?php

namespace App\Http\Controllers;

use App\Models\ChatLog;
use App\Services\SimpleExcelService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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
     * Export seluruh chat log ke file Excel (.xlsx) dengan format tabel rapi dan filter tanggal.
     */
    public function export(Request $request): BinaryFileResponse
    {
        return $this->downloadExcel(false, $request->query('start_date'), $request->query('end_date'));
    }

    /**
     * Export hanya pertanyaan unanswered (belum terjawab) ke Excel (.xlsx) dengan filter tanggal.
     */
    public function exportUnanswered(Request $request): BinaryFileResponse
    {
        return $this->downloadExcel(true, $request->query('start_date'), $request->query('end_date'));
    }

    /**
     * Helper download Excel dengan styling tabel berkelas dan bebas error format.
     */
    private function downloadExcel(bool $unansweredOnly, ?string $startDate = null, ?string $endDate = null): BinaryFileResponse
    {
        $prefix = $unansweredOnly ? 'cika_unanswered_' : 'cika_chat_logs_';
        
        $dateSuffix = '';
        if ($startDate && $endDate) {
            $dateSuffix = "_{$startDate}_sd_{$endDate}";
        } elseif ($startDate) {
            $dateSuffix = "_dari_{$startDate}";
        } elseif ($endDate) {
            $dateSuffix = "_sampai_{$endDate}";
        } else {
            $dateSuffix = '_all_' . date('Y-m-d');
        }

        $filename = $prefix . date('Ymd_His') . $dateSuffix . '.xlsx';
        $sheetTitle = $unansweredOnly ? 'Unanswered' : 'Chat Logs';

        $headers = [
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
        ];

        // Lebar kolom terukur proporsional agar teks tidak terpotong
        $widths = [8, 20, 20, 18, 18, 38, 65, 14, 32, 16, 22];

        $query = ChatLog::with(['module', 'feedback'])->latest();
        if ($unansweredOnly) {
            $query->where('is_answered', false);
        }

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        // Generator untuk membaca data secara efisien tanpa lonjakan memori RAM
        $generator = function () use ($query) {
            foreach ($query->cursor() as $log) {
                $feedbackText = '-';
                $fb = $log->feedback->first();
                if ($fb) {
                    $feedbackText = ($fb->rating === 1) ? 'Membantu (👍)' : 'Kurang (👎)';
                    if (!empty($fb->comment)) {
                        $feedbackText .= ' - ' . $fb->comment;
                    }
                }

                yield [
                    $log->id,
                    $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '-',
                    $log->username ? '@' . $log->username : '-',
                    (string) ($log->telegram_user_id ?? '-'),
                    (string) ($log->group_id ?? '-'),
                    $log->question,
                    $log->answer ?? '-',
                    $log->module->code ?? '-',
                    $log->module->name ?? '-',
                    $log->is_answered ? 'Terjawab' : 'Tidak Ditemukan',
                    $feedbackText,
                ];
            }
        };

        // Tinggi baris diseragamkan 300 point sesuai permintaan pengguna
        return SimpleExcelService::download($filename, $sheetTitle, $headers, $widths, $generator(), 300);
    }
}
