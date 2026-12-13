<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;

class SalesReportService
{
    public function build(CarbonInterface $from, CarbonInterface $to): array
    {
        $start = $from->copy()->startOfDay();
        $end = $to->copy()->endOfDay();

        $validOrders = Order::whereBetween('orders.created_at', [$start, $end])
            ->where('orders.status', '!=', OrderStatus::Cancelled);

        $ordersCount = (clone $validOrders)->count();
        $revenue = (float) (clone $validOrders)->sum('orders.total');

        return [
            'from' => $start,
            'to' => $end,
            'summary' => [
                'orders' => $ordersCount,
                'revenue' => $revenue,
                'average' => $ordersCount > 0 ? round($revenue / $ordersCount, 2) : 0.0,
                'cancelled' => Order::whereBetween('created_at', [$start, $end])->where('status', OrderStatus::Cancelled)->count(),
            ],
            'byStatus' => $this->byStatus($start, $end),
            'byCategory' => $this->soldItems($start, $end)
                ->join('categories', 'categories.id', '=', 'products.category_id')
                ->selectRaw('categories.name as name, SUM(order_items.quantity) as units, SUM(order_items.quantity * order_items.price_at_sale) as amount')
                ->groupBy('categories.name')
                ->orderByDesc('amount')
                ->get(),
            'topProducts' => $this->soldItems($start, $end)
                ->selectRaw('order_items.name_at_sale as name, SUM(order_items.quantity) as units, SUM(order_items.quantity * order_items.price_at_sale) as amount')
                ->groupBy('order_items.product_id', 'order_items.name_at_sale')
                ->orderByDesc('units')
                ->limit(10)
                ->get(),
            'topCustomers' => (clone $validOrders)
                ->join('users', 'users.id', '=', 'orders.user_id')
                ->selectRaw('users.name as name, users.email as email, COUNT(orders.id) as orders, SUM(orders.total) as amount')
                ->groupBy('users.id', 'users.name', 'users.email')
                ->orderByDesc('amount')
                ->limit(5)
                ->get(),
        ];
    }

    private function byStatus(CarbonInterface $start, CarbonInterface $end): array
    {
        $rows = Order::whereBetween('created_at', [$start, $end])
            ->selectRaw('status, COUNT(*) as orders, SUM(total) as amount')
            ->groupBy('status')
            ->get()
            ->keyBy(fn (Order $row) => $row->status->value);

        return collect(OrderStatus::cases())
            ->map(fn (OrderStatus $status) => [
                'label' => $status->label(),
                'orders' => (int) ($rows[$status->value]->orders ?? 0),
                'amount' => (float) ($rows[$status->value]->amount ?? 0),
            ])
            ->all();
    }

    private function soldItems(CarbonInterface $start, CarbonInterface $end): Builder
    {
        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->whereNull('orders.deleted_at')
            ->where('orders.status', '!=', OrderStatus::Cancelled->value)
            ->whereBetween('orders.created_at', [$start, $end]);
    }
}
