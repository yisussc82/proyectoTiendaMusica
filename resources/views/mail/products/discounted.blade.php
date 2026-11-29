<x-mail::message>
# {{ __('A product on your wishlist is cheaper') }}

**{{ $product->name }}**

{{ __('Before') }}: ~~{{ number_format((float) $product->price, 2, ',', '.') }} €~~
{{ __('Now') }}: **{{ number_format((float) $product->discount_price, 2, ',', '.') }} €**

<x-mail::button :url="route('products.show', $product)">
{{ __('See product') }}
</x-mail::button>
</x-mail::message>
