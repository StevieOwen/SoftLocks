
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>Sales Receipt - {{ $receipt->reference }}</title>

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
            border-bottom: 3px solid #E83E78;
            padding-bottom: 18px;
            margin-bottom: 25px;
        }

        .header-table,
        .details-table,
        .items-table,
        .totals-table,
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            color: #D82F70;
            letter-spacing: -1px;
        }

        .brand-subtitle {
            color: #B96B83;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .receipt-title {
            text-align: right;
            font-size: 21px;
            font-weight: bold;
            color: #292326;
        }

        .receipt-number {
            text-align: right;
            color: #B96B83;
            font-size: 10px;
            margin-top: 5px;
        }

        .section-title {
            color: #D82F70;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 9px;
        }

        .details-table {
            margin-bottom: 25px;
        }

        .details-table td {
            width: 50%;
            vertical-align: top;
            padding: 12px;
            background: #FFF1F4;
            border: 5px solid #FFFFFF;
        }

        .detail-label {
            color: #B96B83;
            font-size: 9px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .detail-value {
            color: #292326;
            font-weight: bold;
            font-size: 11px;
        }

        .muted {
            color: #777078;
            font-size: 10px;
        }

        .items-heading {
            margin-bottom: 10px;
        }

        .items-table th {
            background: #292326;
            color: #FFFFFF;
            padding: 11px 9px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
        }

        .items-table td {
            padding: 11px 9px;
            border-bottom: 1px solid #F0E7EA;
            vertical-align: top;
        }

        .items-table tr:nth-child(even) td {
            background: #FFFAFB;
        }

        .text-right {
            text-align: right !important;
        }

        .product-name {
            font-weight: bold;
            color: #292326;
        }

        .product-reference {
            color: #999099;
            font-size: 9px;
        }

        .totals-wrapper {
            width: 100%;
            margin-top: 20px;
        }

        .totals-table {
            width: 48%;
            margin-left: auto;
        }

        .totals-table td {
            padding: 7px 5px;
            border-bottom: 1px solid #F0E7EA;
        }

        .total-row td {
            background: #FFF1F4;
            color: #D82F70;
            font-size: 13px;
            font-weight: bold;
            padding: 12px 8px;
            border-bottom: none;
        }

        .notes {
            margin-top: 25px;
            padding: 12px;
            background: #FAF7F8;
            border-left: 3px solid #E83E78;
        }

        .thank-you {
            margin-top: 45px;
            padding: 20px 10px;
            text-align: center;
            background: #FFF1F4;
        }

        .thank-you-title {
            font-size: 17px;
            font-weight: bold;
            color: #D82F70;
        }

        .footer {
            margin-top: 25px;
            padding-top: 12px;
            border-top: 1px solid #E8DDE1;
            color: #999099;
            font-size: 9px;
            text-align: center;
        }

        .keep-together {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <div class="brand">Softlocsplug</div>
                    <div class="brand-subtitle">Beautiful Locs. Beautiful You.</div>
                </td>

                <td>
                    <div class="receipt-title">SALES RECEIPT</div>
                    <div class="receipt-number">
                        {{ $receipt->reference }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- RECEIPT AND CUSTOMER DETAILS --}}
    <div class="section-title">Receipt Information</div>

    <table class="details-table">
        <tr>
            <td>
                <div class="detail-label">Receipt Number</div>
                <div class="detail-value">{{ $receipt->reference }}</div>

                <div style="height: 10px;"></div>

                <div class="detail-label">Date Issued</div>
                <div class="detail-value">
                    {{ $receipt->issued_at?->format('d M Y, h:i A') ?? 'N/A' }}
                </div>

                <div style="height: 10px;"></div>

                <div class="detail-label">Order Reference</div>
                <div class="detail-value">
                    {{ $receipt->order?->reference ?? 'N/A' }}
                </div>
            </td>

            <td>
                <div class="detail-label">Customer</div>
                <div class="detail-value">
                    {{ $receipt->order?->customer_name ?? 'N/A' }}
                </div>

                <div style="height: 10px;"></div>

                <div class="detail-label">Phone</div>
                <div class="detail-value">
                    {{ $receipt->order?->customer_phone ?? 'N/A' }}
                </div>

                <div style="height: 10px;"></div>

                <div class="detail-label">Email</div>
                <div class="detail-value">
                    {{ $receipt->order?->customer_email ?? 'N/A' }}
                </div>
            </td>
        </tr>
    </table>

    {{-- CUSTOMER DELIVERY INFORMATION --}}
    <div class="section-title">Delivery Information</div>

    <table class="details-table">
        <tr>
            <td>
                <div class="detail-label">Delivery Method</div>
                <div class="detail-value">
                    {{ $receipt->order?->delivery_method ?? 'N/A' }}
                </div>
            </td>

            <td>
                <div class="detail-label">Delivery Address</div>
                <div class="detail-value">
                    {{ $receipt->order?->customer_address ?? 'N/A' }}
                </div>
            </td>
        </tr>
    </table>

    {{-- ITEMS --}}
    <div class="section-title items-heading">Purchased Products</div>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 38%;">Product</th>
                <th style="width: 18%;">Unit Price</th>
                <th style="width: 12%;" class="text-right">Qty</th>
                <th style="width: 32%;" class="text-right">Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($receipt->order?->orderItems ?? [] as $item)
                <tr>
                    <td>
                        <div class="product-name">{{ $item->product_name }}</div>
                        <div class="product-reference">
                            {{ $item->product_reference }}
                        </div>
                    </td>

                    <td>{{ number_format((float) $item->unit_price, 2) }}</td>

                    <td class="text-right">{{ $item->quantity }}</td>

                    <td class="text-right">
                        {{ number_format((float) $item->subtotal, 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- TOTALS --}}
    <div class="totals-wrapper keep-together">
        <table class="totals-table">

            <tr>
                <td>Items Subtotal</td>
                <td class="text-right">
                    {{ number_format((float) ($receipt->order?->subtotal ?? 0), 2) }}
                </td>
            </tr>

            <tr>
                <td>Delivery Fee</td>
                <td class="text-right">
                    {{ number_format((float) ($receipt->order?->delivery_fee ?? 0), 2) }}
                </td>
            </tr>

            <tr class="total-row">
                <td>TOTAL PAID</td>
                <td class="text-right">
                    {{ number_format((float) ($receipt->order?->total_amount ?? 0), 2) }}
                </td>
            </tr>

        </table>
    </div>

    {{-- NOTES --}}
    @if($receipt->order?->notes)
        <div class="notes keep-together">
            <strong>Order Notes</strong>
            <p>{{ $receipt->order->notes }}</p>
        </div>
    @endif

    {{-- THANK YOU --}}
    <div class="thank-you keep-together">
        <div class="thank-you-title">Thank You for Shopping with Us!</div>
        <p style="color: #777078; margin-bottom: 0;">
            We appreciate your trust in Softlocsplug.
            We hope you love your new look!
        </p>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        This is a computer-generated sales receipt.
        <br>
        Issued by: {{ $receipt->issuer?->name ?? 'Softlocsplug' }}
        <br>
        Softlocsplug &mdash; Beautiful Locs. Beautiful You.
    </div>

</body>
</html>
