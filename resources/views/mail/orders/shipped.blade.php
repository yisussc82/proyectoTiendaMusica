<x-mail::message>
# {{ __('Your order is on its way') }}

{{ __('We have shipped your order :number.', ['number' => $order->order_number]) }}

{{ __('Shipping address') }}:
{{ $order->shipping_address_line_1 }}, {{ $order->shipping_postal_code }} {{ $order->shipping_city }} ({{ $order->shipping_province }})

<x-mail::button :url="route('account.orders.show', $order)">
{{ __('See my order') }}
</x-mail::button>
</x-mail::message>
