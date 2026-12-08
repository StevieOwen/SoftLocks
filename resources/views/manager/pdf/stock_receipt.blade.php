
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Stock Receipt - {{ $receipt->reference }}</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #292326;
            font-size: 11px;
            line-height: 1.5;
        }

        .header {
            width: 100%;
            border-bottom: 3px solid #D82F70;
            padding-bottom: 18px;
            margin-bottom: 25px;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            color: #D82F70;
            letter-spacing: .5px;
        }

        .subtitle {
            color: #777;
            font-size: 10px;
            margin-top: 3px;
        }

        .document-title {
            text-align: right;
            font-size: 19px;
            font-weight: bold;
            color: #292326;
        }

        .document-reference {
            text-align: right;
            color: #D82F70;
            font-weight: bold;
            margin-top: 5px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #D82F70;
            margin-bottom: 9px;
            text-transform: uppercase;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .info-table td {
            width: 50%;
            padding: 9px 11px;
            background: #FFF1F4;
            border: 3px solid #fff;
        }

        .label {
            color: #777;
            font-size: 9px;
            text-transform: uppercase;
        }

        .value {
            font-weight: bold;
            margin-top: 3px;
            color: #292326;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .items th {
            background: #D82F70;
            color: #fff;
            padding: 11px 8px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
        }

        .items td {
            padding: 10px 8px;
            border-bottom: 1px solid #eee;
        }

        .items tr:nth-child(even) {
            background: #FFF8FA;
        }

        .right {
            text-align: right !important;
        }

        .summary {
            width: 45%;
            margin-left: auto;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .summary td {
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
        }

        .summary .total {
            background: #FFF1F4;
            color: #D82F70;
            font-weight: bold;
            font-size: 12px;
        }

        .note {
            margin-top: 25px;
            padding: 13px;
            background: #FFF1F4;
            border-left: 3px solid #D82F70;
        }

        .footer {
            margin-top: 45px;
            padding-top: 12px;
            border-top: 1px solid #eee;
            text-align: center;
            color: #888;
            font-size: 9px;
        }

        .signature {
            margin-top: 45px;
            width: 100%;
        }

        .signature td {
            width: 50%;
            text-align: center;
            padding: 10px;
        }

        .signature-line {
            border-top: 1px solid #aaa;
            width: 75%;
            margin: 35px auto 7px;
        }
    </style>
</head>

<body>

    {{-- Header --}}
    <table class="header">
        <tr>
            <td>
                <div class="brand">Softlocsplug</div>
                <div class="subtitle">Inventory Management</div>
            </td>
            <td>
                <div class="document-title">STOCK RECEIPT</div>
                <div class="document-reference">
                    {{ $receipt->reference }}
                </div>
            </td>
        </tr>
    </table>

    {{-- Receipt information --}}
    <div class="section-title">Receipt information</div>

    <table class="info-table">
        <tr>
            <td>
                <div class="label">Receipt reference</div>
                <div class="value">{{ $receipt->reference }}</div>
            </td>
            <td>
                <div class="label">Purchase reference</div>
                <div class="value">
                    {{ $receipt->purchase?->reference ?? 'N/A' }}
                </div>
            </td>
        </tr>

        <tr>
            <td>
                <div class="label">Reception date</div>
                <div class="value">
                    {{ $receipt->receipt_date?->format('d M Y, H:i') ?? 'N/A' }}
                </div>
            </td>
            <td>
                <div class="label">Recorded by</div>
                <div class="value">
                    {{ $receipt->recorder?->name ?? 'N/A' }}
                </div>
            </td>
        </tr>
    </table>

    {{-- Received products --}}
    <div class="section-title">Received products</div>

    @php
        $items = $receipt->purchase?->items ?? collect();
        $totalUnits = $items->sum('quantity');
    @endphp

    <table class="items">
        <thead>
            <tr>
                <th style="width: 7%">#</th>
                <th style="width: 35%">Product</th>
                <th style="width: 20%">Reference</th>
                <th class="right" style="width: 12%">Quantity</th>
                <th class="right" style="width: 13%">Unit cost</th>
                <th class="right" style="width: 13%">Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @forelse($items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        {{ $item->product_name ?? $item->product?->title ?? 'Product' }}
                    </td>
                    <td>{{ $item->product?->reference ?? 'N/A' }}</td>
                    <td class="right">{{ number_format($item->quantity) }}</td>
                    <td class="right">{{ number_format($item->unit_cost, 2) }}</td>
                    <td class="right">{{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">
                        No purchase items found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Summary --}}
    <table class="summary">
        <tr>
            <td>Total product types</td>
            <td class="right">{{ $items->count() }}</td>
        </tr>
        <tr>
            <td>Total units received</td>
            <td class="right">{{ number_format($totalUnits) }}</td>
        </tr>
        <tr class="total">
            <td>Purchase total</td>
            <td class="right">
                {{ number_format($receipt->purchase?->total_amount ?? 0, 2) }}
            </td>
        </tr>
    </table>

    {{-- Note --}}
    @if($receipt->note)
        <div class="note">
            <strong>Reception note</strong>
            <p>{{ $receipt->note }}</p>
        </div>
    @endif

    {{-- Signatures --}}
    <table class="signature">
        <tr>
            <td>
                <div class="signature-line"></div>
                <strong>Received by</strong>
            </td>
            <td>
                <div class="signature-line"></div>
                <strong>Authorized by</strong>
            </td>
        </tr>
    </table>

    <div class="footer">
        This document confirms the physical reception of stock.
        <br>
        Generated by Softlocsplug Inventory Management System.
    </div>

</body>
</html>
