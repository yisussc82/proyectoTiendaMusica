<x-pdf-layout :title="__('Sales report')">
    <table class="header">
        <tr>
            <td>
                <h1>{{ __('Sales report') }}</h1>
                <p class="muted">{{ config('app.name') }}</p>
            </td>
            <td class="right">
                <p>{{ __('Period') }}: <strong>{{ $report['from']->format('d/m/Y') }} – {{ $report['to']->format('d/m/Y') }}</strong></p>
                <p class="muted">{{ __('Generated on :date by :name', ['date' => now()->format('d/m/Y H:i'), 'name' => $generatedBy]) }}</p>
            </td>
        </tr>
    </table>

    <h2>{{ __('Summary') }}</h2>
    <table class="cards">
        <tr>
            <td>
                <div class="muted">{{ __('Orders') }}</div>
                <div class="value">{{ $report['summary']['orders'] }}</div>
            </td>
            <td>
                <div class="muted">{{ __('Revenue') }}</div>
                <div class="value"><x-price :amount="$report['summary']['revenue']" /></div>
            </td>
            <td>
                <div class="muted">{{ __('Average order') }}</div>
                <div class="value"><x-price :amount="$report['summary']['average']" /></div>
            </td>
            <td>
                <div class="muted">{{ __('Cancelled orders') }}</div>
                <div class="value">{{ $report['summary']['cancelled'] }}</div>
            </td>
        </tr>
    </table>
    <p class="muted">{{ __('Cancelled orders are not included in the revenue or in the rankings.') }}</p>

    <h2>{{ __('Orders by status') }}</h2>
    <table class="data">
        <thead>
            <tr>
                <th>{{ __('Status') }}</th>
                <th class="right">{{ __('Orders') }}</th>
                <th class="right">{{ __('Amount') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($report['byStatus'] as $row)
                <tr>
                    <td>{{ $row['label'] }}</td>
                    <td class="right">{{ $row['orders'] }}</td>
                    <td class="right"><x-price :amount="$row['amount']" /></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>{{ __('Sales by category') }}</h2>
    <table class="data">
        <thead>
            <tr>
                <th>{{ __('Category') }}</th>
                <th class="right">{{ __('Units') }}</th>
                <th class="right">{{ __('Amount') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($report['byCategory'] as $row)
                <tr>
                    <td>{{ $row->name }}</td>
                    <td class="right">{{ $row->units }}</td>
                    <td class="right"><x-price :amount="$row->amount" /></td>
                </tr>
            @empty
                <tr><td colspan="3" class="muted">{{ __('No sales in this period.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
    <p class="muted">{{ __('Amounts by category and product do not include shipping costs.') }}</p>

    <h2>{{ __('Best-selling products') }}</h2>
    <table class="data">
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('Product') }}</th>
                <th class="right">{{ __('Units') }}</th>
                <th class="right">{{ __('Amount') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($report['topProducts'] as $row)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $row->name }}</td>
                    <td class="right">{{ $row->units }}</td>
                    <td class="right"><x-price :amount="$row->amount" /></td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">{{ __('No sales in this period.') }}</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>{{ __('Top customers') }}</h2>
    <table class="data">
        <thead>
            <tr>
                <th>{{ __('Customer') }}</th>
                <th>{{ __('Email') }}</th>
                <th class="right">{{ __('Orders') }}</th>
                <th class="right">{{ __('Total spent') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($report['topCustomers'] as $row)
                <tr>
                    <td>{{ $row->name }}</td>
                    <td>{{ $row->email }}</td>
                    <td class="right">{{ $row->orders }}</td>
                    <td class="right"><x-price :amount="$row->amount" /></td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">{{ __('No sales in this period.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</x-pdf-layout>
