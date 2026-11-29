<x-mail::message>
# {{ __('Low stock') }}

{{ __('These products need restocking:') }}

<x-mail::table>
| SKU | {{ __('Product') }} | {{ __('Stock') }} |
| :-- | :-- | --: |
@foreach ($products as $product)
| {{ $product->sku }} | {{ $product->name }} | {{ $product->stock }} |
@endforeach
</x-mail::table>
</x-mail::message>
