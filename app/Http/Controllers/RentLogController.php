<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RentLogs;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class RentLogController extends Controller
{
    /**
     * Menampilkan daftar log peminjaman buku beserta rekapan mingguan dan bulanan.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $selectedMonth = $request->month;

        // Ambil semua data rent logs beserta relasi user dan book
        $rentlogs = RentLogs::with(['user', 'book'])->get();

        // Rekapan Mingguan: minggu ke-, tahun, total peminjaman
        $weeklyLogs = DB::table('rent_logs')
            ->selectRaw('WEEK(created_at) as week_number, YEAR(created_at) as year, COUNT(*) as total_rent')
            ->when($selectedMonth, function ($query) use ($selectedMonth) {
                return $query->whereMonth('created_at', $selectedMonth);
            })
            ->groupBy('year', 'week_number')
            ->orderBy('year', 'desc')
            ->orderBy('week_number', 'desc')
            ->get();

        // Rekapan Bulanan: bulan, tahun, total peminjaman
        $monthlyLogs = DB::table('rent_logs')
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as total_rent')
            ->when($selectedMonth, function ($query) use ($selectedMonth) {
                return $query->whereMonth('created_at', $selectedMonth);
            })
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('rent-log', compact('rentlogs', 'weeklyLogs', 'monthlyLogs'));
    }

    /**
     * Mengunduh PDF dari log peminjaman yang ada.
     *
     * @return \Illuminate\Http\Response
     */
    public function downloadPDF()
    {
        // Ambil data sama seperti di index()
        $rentlogs = RentLogs::with(['user', 'book'])->get();

        $weeklyLogs = DB::table('rent_logs')
            ->selectRaw('WEEK(created_at) as week_number, YEAR(created_at) as year, COUNT(*) as total_rent')
            ->groupBy('year', 'week_number')
            ->orderBy('year', 'desc')
            ->orderBy('week_number', 'desc')
            ->get();

        $monthlyLogs = DB::table('rent_logs')
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as total_rent')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Generate PDF dari view 'pdf.rentlog'
        $pdf = Pdf::loadView('pdf.rentlog', compact('rentlogs', 'weeklyLogs', 'monthlyLogs'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-log-peminjaman.pdf');
    }
}
