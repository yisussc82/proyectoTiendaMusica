<?php

use App\Livewire\WishlistButton;
use App\Mail\ProductDiscountedMail;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

it('flujo completo: aviso en la lista de deseos, rebaja, evento, cola y correo', function () {
    config(['queue.default' => 'database']);
    Mail::fake();
    $user = customer();
    $product = Product::factory()->create(['price' => 300, 'discount_price' => null]);

    Livewire::actingAs($user)
        ->test(WishlistButton::class, ['product' => $product])
        ->call('toggle')
        ->set('notifyOnDiscount', true);

    $product->update(['discount_price' => 240]);

    expect(DB::table('jobs')->count())->toBe(1);
    Mail::assertNothingSent();

    $this->artisan('queue:work', ['--once' => true])->assertSuccessful();

    expect(DB::table('jobs')->count())->toBe(0);
    Mail::assertSent(ProductDiscountedMail::class, fn ($mail) => $mail->hasTo($user->email) && $mail->product->is($product));
});
