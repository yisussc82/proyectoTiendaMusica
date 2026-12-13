<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Events\OrderCancelled;
use App\Events\OrderConfirmed;
use App\Events\OrderShipped;
use App\Events\StockRunningLow;
use App\Models\Order;
use App\Models\Product;
use LogicException;

class OrderStatusService
{
    public function change(Order $order, OrderStatus $newStatus): void
    {
        if (! $order->status->canChangeTo($newStatus)) {
            throw new LogicException(__('An order cannot go from :from to :to.', [
                'from' => $order->status->label(),
                'to' => $newStatus->label(),
            ]));
        }

        match ($newStatus) {
            OrderStatus::Confirmed => $order->confirm(),
            OrderStatus::Cancelled => $order->cancel(),
            OrderStatus::Paid => $order->update(['status' => $newStatus, 'paid_at' => now()]),
            default => $order->update(['status' => $newStatus]),
        };

        $this->announce($order, $newStatus);
    }

    public function cancelStale(int $hours): int
    {
        $orders = Order::where('status', OrderStatus::Pending)
            ->where('created_at', '<', now()->subHours($hours))
            ->get();

        foreach ($orders as $order) {
            $this->change($order, OrderStatus::Cancelled);
        }

        return $orders->count();
    }

    private function announce(Order $order, OrderStatus $status): void
    {
        match ($status) {
            OrderStatus::Confirmed => $this->announceConfirmation($order),
            OrderStatus::Shipped => OrderShipped::dispatch($order),
            OrderStatus::Cancelled => OrderCancelled::dispatch($order),
            default => null,
        };
    }

    private function announceConfirmation(Order $order): void
    {
        OrderConfirmed::dispatch($order);

        $lowStock = Product::whereIn('id', $order->items()->pluck('product_id'))
            ->where('stock', '<=', config('shop.low_stock_threshold'))
            ->get();

        if ($lowStock->isNotEmpty()) {
            StockRunningLow::dispatch($lowStock);
        }
    }
}
