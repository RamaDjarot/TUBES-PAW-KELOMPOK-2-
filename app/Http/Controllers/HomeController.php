<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        // 4 KPI Card
        $omzetHariIni = (float) Order::whereDate('created_at', $today)
            ->where('status', 'lunas')
            ->sum('total_price');

        $transaksiLunasHariIni = Order::whereDate('created_at', $today)->where('status', 'lunas')->count();
        $transaksiBelumHariIni = Order::whereDate('created_at', $today)->where('status', 'belum lunas')->count();
        $transaksiHariIni = $transaksiLunasHariIni + $transaksiBelumHariIni;

        $topMenu = OrderDetail::select('menu_id', DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('order', fn ($q) => $q->whereDate('created_at', $today)->where('status', 'lunas'))
            ->with('menu')
            ->groupBy('menu_id')
            ->orderByDesc('total_qty')
            ->first();

        $totalBelumLunasCount = Order::where('status', 'belum lunas')->count();
        $totalBelumLunasAmount = (float) Order::where('status', 'belum lunas')->sum('total_price');

        // Bar Chart: Pendapatan 7 Hari Terakhir (lunas saja)
        $barLabels = [];
        $barValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $barLabels[] = $i === 0 ? 'Hari ini' : $d->translatedFormat('D');
            $barValues[] = (float) Order::whereDate('created_at', $d)
                ->where('status', 'lunas')
                ->sum('total_price');
        }

        // Doughnut Chart: Metode Pembayaran Lunas Hari Ini
        $tunaiCount = Order::whereDate('created_at', $today)->where('status', 'lunas')->where('payment_method', 'tunai')->count();
        $qrisCount = Order::whereDate('created_at', $today)->where('status', 'lunas')->where('payment_method', 'qris')->count();

        return view('home', [
            'pageTitle' => 'Dashboard',
            'todayFormatted' => $today->translatedFormat('l, d F Y'),
            'omzetHariIni' => $omzetHariIni,
            'transaksiHariIni' => $transaksiHariIni,
            'transaksiLunasHariIni' => $transaksiLunasHariIni,
            'transaksiBelumHariIni' => $transaksiBelumHariIni,
            'topMenu' => $topMenu,
            'totalBelumLunasCount' => $totalBelumLunasCount,
            'totalBelumLunasAmount' => $totalBelumLunasAmount,
            'barLabels' => $barLabels,
            'barValues' => $barValues,
            'tunaiCount' => $tunaiCount,
            'qrisCount' => $qrisCount,
        ]);
    }
}
