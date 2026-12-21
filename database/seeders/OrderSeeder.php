<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $cashiers = User::where('role', 'kasir')->pluck('id');
        $menus = Menu::all();
        $dailyCounter = [];

        for ($d = 6; $d >= 0; $d--) {
            $date = Carbon::today()->subDays($d);
            $countPerDay = ($d === 0) ? 8 : fake()->numberBetween(4, 7);

            for ($i = 0; $i < $countPerDay; $i++) {
                $key = $date->format('Ymd');
                $dailyCounter[$key] = ($dailyCounter[$key] ?? 0) + 1;
                $invoice = 'INV-' . $key . '-' . str_pad($dailyCounter[$key], 4, '0', STR_PAD_LEFT);

                $createdAt = $date->copy()->setTime(fake()->numberBetween(8, 20), fake()->numberBetween(0, 59));
                $method = fake()->randomElement(['tunai', 'tunai', 'qris']);
                $status = ($d === 0 && $i < 2) ? 'belum lunas' : (($i === $countPerDay - 1 && $d % 3 === 0) ? 'batal' : 'lunas');

                $picked = $menus->random(fake()->numberBetween(1, 3));
                $total = 0;
                $rows = [];

                foreach ($picked as $menu) {
                    $qty = fake()->numberBetween(1, 3);
                    $sub = $menu->price * $qty;
                    $total += $sub;
                    $rows[] = [
                        'menu_id' => $menu->id,
                        'quantity' => $qty,
                        'price_at_purchase' => $menu->price,
                        'subtotal' => $sub,
                    ];
                }

                $amountPaid = 0;
                $change = 0;
                if ($status === 'lunas') {
                    if ($method === 'qris') {
                        $amountPaid = $total;
                    } else {
                        $amountPaid = ceil($total / 50000) * 50000;
                        $change = $amountPaid - $total;
                    }
                }

                $order = Order::create([
                    'invoice_number' => $invoice,
                    'user_id' => $cashiers->random(),
                    'total_price' => $total,
                    'payment_method' => $method,
                    'amount_paid' => $amountPaid,
                    'change_amount' => $change,
                    'status' => $status,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                foreach ($rows as $row) {
                    OrderDetail::create(array_merge($row, [
                        'order_id' => $order->id,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]));
                }
            }
        }
    }
}
