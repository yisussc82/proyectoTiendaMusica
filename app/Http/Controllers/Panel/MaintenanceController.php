<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;

class MaintenanceController extends Controller
{
    public function cancelStaleOrders(): RedirectResponse
    {
        return $this->runCommand('orders:cancel-stale');
    }

    public function checkStock(): RedirectResponse
    {
        return $this->runCommand('stock:check');
    }

    public function refreshFeatured(): RedirectResponse
    {
        return $this->runCommand('catalog:refresh-featured');
    }

    private function runCommand(string $command): RedirectResponse
    {
        $exitCode = Artisan::call($command);
        $output = trim(Artisan::output());

        if ($exitCode !== 0) {
            return back()
                ->with('flash.banner', $output)
                ->with('flash.bannerStyle', 'danger');
        }

        return back()->with('flash.banner', $output);
    }
}
