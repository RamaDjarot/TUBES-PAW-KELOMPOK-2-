<?php

namespace App\Http\Controllers;

use App\Exports\OrdersExport;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function exportExcel(Request $request): BinaryFileResponse|RedirectResponse
    {
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->toDateString());

        if ($endDate < $startDate) {
            return back()->with('error', 'Tanggal Sampai tidak boleh sebelum tanggal Dari.');
        }

        $orders = Order::with('user')
            ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
            ->orderByDesc('created_at')
            ->get();

        if ($orders->isEmpty()) {
            return back()->with('error', 'Tidak ada data pada rentang ini untuk diunduh.');
        }

        $totalOmzet = (float) $orders->where('status', 'lunas')->sum('total_price');
        $filename = "laporan-transaksi_{$startDate}_{$endDate}.xlsx";

        return Excel::download(new OrdersExport($orders, $startDate, $endDate, $totalOmzet), $filename);
    }

    public function exportPdf(Request $request): Response|RedirectResponse
    {
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->toDateString());

        if ($endDate < $startDate) {
            return back()->with('error', 'Tanggal Sampai tidak boleh sebelum tanggal Dari.');
        }

        $orders = Order::with('user')
            ->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate])
            ->orderByDesc('created_at')
            ->get();

        if ($orders->isEmpty()) {
            return back()->with('error', 'Tidak ada data pada rentang ini untuk diunduh.');
        }

        $totalOmzet = (float) $orders->where('status', 'lunas')->sum('total_price');
        $filename = "laporan-transaksi_{$startDate}_{$endDate}.pdf";

        $pdf = Pdf::loadView('orders.export_pdf', compact('orders', 'startDate', 'endDate', 'totalOmzet'))
            ->setPaper('a4', 'portrait');

        return $pdf->download($filename);
    }
}