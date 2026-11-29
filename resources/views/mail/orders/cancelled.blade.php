<x-mail::message>
# {{ __('Order cancelled') }}

{{ __('Your order :number has been cancelled.', ['number' => $order->order_number]) }}

@if ($order->paid_at)
{{ __('You will receive a refund of :amount € in the next few days.', ['amount' => number_format((float) $order->total, 2, ',', '.')]) }}
@endif

<x-mail::button :url="route('account.orders.show', $order)">
{{ __('See my order') }}
</x-mail::button>
</x-mail::message>
