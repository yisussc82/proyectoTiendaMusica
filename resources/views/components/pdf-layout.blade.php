@props(['title'])

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1f2937; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        h2 { font-size: 13px; margin: 22px 0 6px; padding-bottom: 3px; border-bottom: 1px solid #d1d5db; }
        .muted { color: #6b7280; }
        .header { width: 100%; margin-bottom: 16px; }
        .header td { vertical-align: top; }
        .right { text-align: right; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #f3f4f6; text-align: left; padding: 5px 6px; font-size: 10px; text-transform: uppercase; color: #4b5563; }
        table.data td { padding: 5px 6px; border-bottom: 1px solid #e5e7eb; }
        table.data th.right, table.data td.right { text-align: right; }
        .totals { width: 45%; margin-left: 55%; margin-top: 10px; border-collapse: collapse; }
        .totals td { padding: 4px 6px; }
        .totals .grand td { font-size: 13px; font-weight: bold; border-top: 2px solid #1f2937; }
        .cards { width: 100%; border-collapse: separate; border-spacing: 6px 0; margin: 0 -6px; }
        .cards td { background: #f3f4f6; padding: 8px; width: 25%; }
        .cards .value { font-size: 15px; font-weight: bold; }
        .footer { margin-top: 30px; font-size: 9px; color: #6b7280; }
    </style>
</head>
<body>
    {{ $slot }}
</body>
</html>
