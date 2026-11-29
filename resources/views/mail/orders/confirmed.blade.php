<x-mail::message>
# {{ __('Thank you for your order') }}

{{ __('Your order :number has been confirmed.', ['number' => $order->order_number]) }}

<x-mail::table>
| {{ __('Product') }} | {{ __('Quantity') }} | {{ __('Price') }} |
| :-- | :-: | --: |
@foreach ($order->items as $item)
| {{ $item->name_at_sale }} | {{ $item->quantity }} | {{ number_format((float) $item->price_at_sale, 2, ',', '.') }} € |
@endforeach
</x-mail::table>

**{{ __('Total') }}: {{ number_format((float) $order->total, 2, ',', '.') }} €**

<x-mail::button :url="route('account.orders.show', $order)">
{{ __('See my order') }}
</x-mail::button>
</x-mail::message>
