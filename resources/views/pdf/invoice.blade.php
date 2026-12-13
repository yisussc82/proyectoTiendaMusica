@php
    $productsTotal = $order->items->sum(fn ($item) => $item->subtotal());
    $taxBase = round($order->total / (1 + $vatRate / 100), 2);
    $vat = round($order->total - $taxBase, 2);
@endphp

<x-pdf-layout :title="__('Invoice').' '.$order->order_number">
    <table class="header">
        <tr>
            <td>
                <h1>{{ config('app.name') }}</h1>
                <p class="muted">{{ __('Online music shop') }}</p>
            </td>
            <td class="right">
                <h1>{{ __('Invoice') }}</h1>
                <p>{{ __('Number') }}: <strong>{{ $order->order_number }}</strong></p>
                <p>{{ __('Date') }}: {{ ($order->paid_at ?? $order->created_at)->format('d/m/Y') }}</p>
            </td>
        </tr>
    </table>

    <h2>{{ __('Customer') }}</h2>
    <p>
        <strong>{{ $order->user->client?->full_name ?? $order->user->name }}</strong><br>
        {{ $order->user->email }}<br>
        {{ $order->shipping_address_line_1 }}@if ($order->shipping_address_line_2), {{ $order->shipping_address_line_2 }}@endif<br>
        {{ $order->shipping_postal_code }} {{ $order->shipping_city }} ({{ $order->shipping_province }})
    </p>

    <h2>{{ __('Order details') }}</h2>
    <table class="data">
        <thead>
            <tr>
                <th>{{ __('Product') }}</th>
                <th class="right">{{ __('Price') }}</th>
                <th class="right">{{ __('Quantity') }}</th>
                <th class="right">{{ __('Subtotal') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->name_at_sale }}</td>
                    <td class="right"><x-price :amount="$item->price_at_sale" /></td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right"><x-price :amount="$item->subtotal()" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>{{ __('Products') }}</td>
            <td class="right"><x-price :amount="$productsTotal" /></td>
        </tr>
        <tr>
            <td>{{ __('Shipping') }}</td>
            <td class="right"><x-price :amount="$order->shipping_cost" /></td>
        </tr>
        <tr class="grand">
            <td>{{ __('Total') }}</td>
            <td class="right"><x-price :amount="$order->total" /></td>
        </tr>
        <tr>
            <td class="muted">{{ __('Tax base') }}</td>
            <td class="right muted"><x-price :amount="$taxBase" /></td>
        </tr>
        <tr>
            <td class="muted">{{ __('VAT (:rate%) included', ['rate' => $vatRate]) }}</td>
            <td class="right muted"><x-price :amount="$vat" /></td>
        </tr>
    </table>

    <p class="footer">{{ __('Prices include VAT. Thank you for shopping with us.') }}</p>
</x-pdf-layout>
