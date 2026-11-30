<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeedbackListController extends Controller
{
    public function index(Request $request)
    {
        $ratingFilter = $request->input('rating'); // '1' (positif), '0' (negatif), null (semua)
        $moduleIdFilter = $request->input('module_id');

        // Query tabel feedback dengan eager load
        $query = Feedback::with(['chatLog.module'])->latest();

        if ($ratingFilter !== null && $ratingFilter !== '') {
            $query->where('rating', (int) $ratingFilter);
        }

        if ($moduleIdFilter) {
            $query->whereHas('chatLog', function ($q) use ($moduleIdFilter) {
                $q->where('module_id', $moduleIdFilter);
            });
        }

        $feedbacks = $query->paginate(20)->withQueryString();

        // 1. Ringkasan Keseluruhan (Global KPI Cards)
        $total = Feedback::count();
        $positif = Feedback::where('rating', 1)->count();
        $negatif = Feedback::where('rating', 0)->count();
        $rate = $total > 0 ? round(($positif / $total) * 100, 1) : 0;

        // 2. Breakdown Kepuasan per Modul
        // Menggabungkan feedback -> chat_logs -> modules
        $moduleStats = DB::table('feedback')
            ->join('chat_logs', 'feedback.chat_log_id', '=', 'chat_logs.id')
            ->leftJoin('modules', 'chat_logs.module_id', '=', 'modules.id')
            ->select(
                DB::raw('COALESCE(modules.id, 0) as module_id'),
                DB::raw('COALESCE(modules.code, "NON-SOP") as module_code'),
                DB::raw('COALESCE(modules.name, "Tanpa Modul / Umum") as module_name'),
                DB::raw('COUNT(feedback.id) as total_feedback'),
                DB::raw('SUM(CASE WHEN feedback.rating = 1 THEN 1 ELSE 0 END) as total_positif'),
                DB::raw('SUM(CASE WHEN feedback.rating = 0 THEN 1 ELSE 0 END) as total_negatif'),
                DB::raw('ROUND((SUM(CASE WHEN feedback.rating = 1 THEN 1 ELSE 0 END) / COUNT(feedback.id)) * 100, 1) as satisfaction_rate')
            )
            ->groupBy('modules.id', 'modules.code', 'modules.name')
            ->orderByDesc('total_negatif')
            ->orderByDesc('total_feedback')
            ->get();

        // 3. Modul yang Perlu Perhatian Khusus (Satisfaction rate < 70% atau negatif terbanyak)
        $needAttention = $moduleStats->filter(function ($item) {
            return $item->total_negatif > 0;
        })->take(5);

        // 4. Daftar Modul untuk Dropdown Filter
        $allModules = Module::where('status', 'active')->orderBy('code')->get();

        return view('feedback.index', compact(
            'feedbacks',
            'total',
            'positif',
            'negatif',
            'rate',
            'moduleStats',
            'needAttention',
            'allModules',
            'ratingFilter',
            'moduleIdFilter'
        ));
    }
}
