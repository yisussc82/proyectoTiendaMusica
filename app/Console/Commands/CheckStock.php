<?php

namespace App\Console\Commands;

use App\Events\StockRunningLow;
use App\Models\Product;
use Illuminate\Console\Command;

class CheckStock extends Command
{
    protected $signature = 'stock:check {--threshold= : Stock máximo para avisar (por defecto, el de config/shop.php)}';

    protected $description = 'Avisa por correo a almacén y administración de los productos con poco stock';

    public function handle(): int
    {
        $threshold = $this->option('threshold') ?? config('shop.low_stock_threshold');

        if (! ctype_digit((string) $threshold)) {
            $this->error('El umbral debe ser un número entero igual o mayor que 0.');

            return self::FAILURE;
        }

        $products = Product::active()
            ->where('stock', '<=', (int) $threshold)
            ->orderBy('stock')
            ->get();

        if ($products->isEmpty()) {
            $this->info('Todo el stock está bien: no se ha enviado ningún aviso.');

            return self::SUCCESS;
        }

        StockRunningLow::dispatch($products);

        $this->info("Aviso de stock bajo enviado: {$products->count()} productos.");

        return self::SUCCESS;
    }
}
