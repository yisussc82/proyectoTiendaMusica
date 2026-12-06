<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Console\Command;

class OrdersSummary extends Command
{
    protected $signature = 'orders:summary {--days=30 : Días hacia atrás}';

    protected $description = 'Resume los pedidos de los últimos días: cuántos hay de cada estado y su importe';

    public function handle(): int
    {
        $days = $this->option('days');

        if (! ctype_digit((string) $days) || (int) $days < 1) {
            $this->error('Los días deben ser un número entero mayor que 0.');

            return self::FAILURE;
        }

        $days = (int) $days;

        $orders = Order::where('created_at', '>=', now()->subDays($days))->get();

        $rows = collect(OrderStatus::cases())->map(function (OrderStatus $status) use ($orders) {
            $ofStatus = $orders->where('status', $status);

            return [
                $status->label(),
                $ofStatus->count(),
                number_format((float) $ofStatus->sum('total'), 2, ',', '.').' €',
            ];
        });

        $this->info("Pedidos de los últimos {$days} días: {$orders->count()}");
        $this->table(['Estado', 'Pedidos', 'Importe'], $rows);

        return self::SUCCESS;
    }
}
