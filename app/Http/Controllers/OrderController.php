<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $status = $request->query('status');

        $orders = Order::with(['user', 'details'])
            ->when($startDate, fn ($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('created_at', '<=', $endDate))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        return view('orders.index', [
            'pageTitle' => 'Riwayat Transaksi',
            'orders' => $orders,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'status' => $status,
        ]);
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $menus = Menu::with('category')->orderBy('name')->get();

        return view('orders.create', [
            'pageTitle' => 'Kasir POS',
            'categories' => $categories,
            'menus' => $menus,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'in:tunai,qris'],
            'status' => ['required', 'in:lunas,belum lunas'],
            'amount_paid' => ['nullable', 'numeric', 'min:0'],
        ], [
            'items.required' => 'Keranjang pesanan masih kosong.',
            'items.min' => 'Pilih minimal 1 menu terlebih dahulu.',
        ]);

        // Gabungkan item dengan menu_id yang sama jika ada
        $groupedItems = [];
        foreach ($validated['items'] as $item) {
            $menuId = (int) $item['menu_id'];
            $groupedItems[$menuId] = ($groupedItems[$menuId] ?? 0) + (int) $item['quantity'];
        }

        $order = DB::transaction(function () use ($groupedItems, $validated) {
            $totalPrice = 0;
            $preparedDetails = [];

            $menus = Menu::whereIn('id', array_keys($groupedItems))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($groupedItems as $menuId => $qty) {
                $menu = $menus->get($menuId);

                if (!$menu || $menu->stock < $qty) {
                    $name = $menu?->name ?? 'Menu';
                    $available = $menu?->stock ?? 0;
                    throw ValidationException::withMessages([
                        'items' => "Stok {$name} tidak mencukupi (tersisa {$available}).",
                    ]);
                }

                $unitPrice = (float) $menu->price;
                $subtotal = $unitPrice * $qty;
                $totalPrice += $subtotal;

                $menu->decrement('stock', $qty);

                $preparedDetails[] = [
                    'menu_id' => $menu->id,
                    'quantity' => $qty,
                    'price_at_purchase' => $unitPrice,
                    'subtotal' => $subtotal,
                ];
            }

            $status = $validated['status'];
            $paymentMethod = $validated['payment_method'];
            $amountPaid = 0;
            $changeAmount = 0;

            if ($status === 'lunas') {
                if ($paymentMethod === 'qris') {
                    $amountPaid = $totalPrice;
                    $changeAmount = 0;
                } else {
                    $amountPaid = (float) ($validated['amount_paid'] ?? 0);
                    if ($amountPaid < $totalPrice) {
                        throw ValidationException::withMessages([
                            'amount_paid' => 'Nominal uang dibayar kurang dari total tagihan.',
                        ]);
                    }
                    $changeAmount = $amountPaid - $totalPrice;
                }
            }

            $todayPrefix = 'INV-' . now()->format('Ymd') . '-';
            $lastSequence = Order::where('invoice_number', 'like', $todayPrefix . '%')
                ->lockForUpdate()
                ->count();
            $invoiceNumber = $todayPrefix . str_pad((string) ($lastSequence + 1), 4, '0', STR_PAD_LEFT);

            while (Order::where('invoice_number', $invoiceNumber)->exists()) {
                $lastSequence++;
                $invoiceNumber = $todayPrefix . str_pad((string) ($lastSequence + 1), 4, '0', STR_PAD_LEFT);
            }

            $order = Order::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => Auth::id(),
                'total_price' => $totalPrice,
                'payment_method' => $paymentMethod,
                'amount_paid' => $amountPaid,
                'change_amount' => $changeAmount,
                'status' => $status,
            ]);

            $order->details()->createMany($preparedDetails);

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('toast', [
                'icon' => 'success',
                'title' => "Transaksi {$order->invoice_number} berhasil disimpan!",
            ]);
    }

    public function show(Order $order)
    {
        $order->load(['user', 'details.menu']);

        return view('orders.show', [
            'pageTitle' => "Detail {$order->invoice_number}",
            'order' => $order,
        ]);
    }

    public function settle(Request $request, Order $order)
    {
        if ($order->status !== 'belum lunas') {
            return back()->with('error', 'Hanya transaksi berstatus Belum Lunas yang bisa dilunasi.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:tunai,qris'],
            'amount_paid' => ['nullable', 'numeric', 'min:0'],
        ]);

        $totalPrice = (float) $order->total_price;
        $paymentMethod = $validated['payment_method'];

        if ($paymentMethod === 'qris') {
            $amountPaid = $totalPrice;
            $changeAmount = 0;
        } else {
            $amountPaid = (float) ($validated['amount_paid'] ?? 0);
            if ($amountPaid < $totalPrice) {
                return back()->with('error', 'Nominal uang dibayar kurang dari total tagihan.');
            }
            $changeAmount = $amountPaid - $totalPrice;
        }

        $order->update([
            'payment_method' => $paymentMethod,
            'amount_paid' => $amountPaid,
            'change_amount' => $changeAmount,
            'status' => 'lunas',
        ]);

        return back()->with('toast', [
            'icon' => 'success',
            'title' => "Transaksi {$order->invoice_number} telah dilunasi!",
        ]);
    }

    public function cancel(Order $order)
    {
        if ($order->status === 'batal') {
            return back()->with('error', 'Transaksi ini sudah dibatalkan sebelumnya.');
        }

        DB::transaction(function () use ($order) {
            $order->load('details');

            foreach ($order->details as $detail) {
                Menu::where('id', $detail->menu_id)->increment('stock', $detail->quantity);
            }

            $order->update(['status' => 'batal']);
        });

        return back()->with('toast', [
            'icon' => 'success',
            'title' => "Transaksi {$order->invoice_number} dibatalkan & stok dikembalikan.",
        ]);
    }

    public function receiptPdf(Order $order)
    {
        $order->load(['user', 'details.menu']);

        // Kertas struk thermal 80mm (~226.77 pt), tinggi menyesuaikan jumlah item
        $itemCount = max(1, $order->details->count());
        $heightPt = 360 + ($itemCount * 28);

        $pdf = Pdf::loadView('orders.receipt', compact('order'))
            ->setPaper([0, 0, 226.77, $heightPt], 'portrait');

        return $pdf->stream("struk-{$order->invoice_number}.pdf");
    }
}
