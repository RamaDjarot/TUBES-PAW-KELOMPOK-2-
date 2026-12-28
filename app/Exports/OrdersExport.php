<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class OrdersExport implements FromView, ShouldAutoSize
{
    public function __construct(
        protected Collection $orders,
        protected string $startDate,
        protected string $endDate,
        protected float $totalOmzet
    ) {}

    public function view(): View
    {
        return view('orders.export_excel', [
            'orders' => $this->orders,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'totalOmzet' => $this->totalOmzet,
        ]);
    }
}