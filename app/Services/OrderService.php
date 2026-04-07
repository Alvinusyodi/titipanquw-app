<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PointHistori;
use Illuminate\Support\Facades\DB;

class OrderService
{

    public function handleUpdate(Order $order)
    {
        DB::transaction(function () use ($order) {

            // hanya jalan kalau status pembayaran berubah
            if ($order->isDirty('status_pembayaran')) {

                $customer = $order->customer;

                if (!$customer) return;

                $this->updateLifetimePoints($customer);

                $this->updateCurrentPoints($order, $customer);
            }
        });
    }

    private function updateLifetimePoints($customer)
    {
        $lifetimePoints = $customer->orders()
            ->where('status_pembayaran', 'paid')
            ->sum('total_poin_didapat');

        $customer->update([
            'lifetime_points' => $lifetimePoints
        ]);
    }

    private function updateCurrentPoints($order, $customer)
    {
        $oldStatus = $order->getOriginal('status_pembayaran');

        // dari belum paid → paid
        if ($oldStatus !== 'paid' && $order->status_pembayaran === 'paid') {

            $customer->increment('current_points', $order->total_poin_didapat);

            PointHistori::create([
                'customer_id' => $customer->id,
                'points' => $order->total_poin_didapat,
                'type' => 'order',
                'reference_type' => 'order',
                'reference_id' => $order->id,
                'description' => 'Order #' . $order->id . ' paid'
            ]);
        }

        // dari paid → selain paid
        if ($oldStatus === 'paid' && $order->status_pembayaran !== 'paid') {

            $customer->decrement('current_points', $order->total_poin_didapat);

            if ($customer->current_points < 0) {
                $customer->update(['current_points' => 0]);
            }

            PointHistori::create([
                'customer_id' => $customer->id,
                'points' => -$order->total_poin_didapat,
                'type' => 'refund',
                'reference_type' => 'order',
                'reference_id' => $order->id,
                'description' => 'Order #' . $order->id . ' dibatalkan'
            ]);
        }
    }
}
