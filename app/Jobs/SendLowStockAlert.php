<?php

namespace App\Jobs;

use App\Mail\LowStockAlertMail;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendLowStockAlert
{
    use Queueable;

    public function __construct(public Collection $products)
    {
    }

    public function handle(): void
    {
        $staff = User::whereHas('roles', fn ($roles) => $roles->whereIn('name', [Role::ADMIN, Role::WAREHOUSE]))->get();

        if ($staff->isEmpty()) {
            return;
        }

        Mail::to($staff)->send(new LowStockAlertMail($this->products));
    }
}
