<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Details</title>
</head>

<body style="margin:0; padding:0; background:#ffffff; font-family:Arial, Helvetica, sans-serif; color:#263238; font-size:11px;">
    <div style="width:100%; margin:0; padding:0; background:#ffffff; box-sizing:border-box;">
        <!-- HEADER -->
        <div style="padding:15px 20px 12px; border-bottom:1px solid #e8edf2;">

            <table style="width:100%; border-collapse:collapse;">
                <tr>
                    <td style="width:55%; vertical-align:top;">
                        <img src="{{ public_path('assets/images/logo.png') }}"
                            alt="logo"
                            style="width:157px; height:60px; object-fit:contain; display:block;">

                        <div style="margin-top:18px; font-size:11px; color:#8995a1; text-transform:uppercase; letter-spacing:1.5px;">
                            Payment Invoice
                        </div>
                    </td>

                    <td style="width:45%; text-align:right; vertical-align:top;">
                        <div style="font-size:30px; font-weight:700; color:#17212b; letter-spacing:1px;">
                            INVOICE
                        </div>

                        <div style="margin-top:8px; font-size:13px; color:#6d7883;">
                            #{{ $invoice->invoice_no ?? '-' }}
                        </div>

                        <div style="margin-top:5px; font-size:12px; color:#9aa4ad;">
                            {{ !empty($invoice->invoice_date) ? \Carbon\Carbon::parse($invoice->invoice_date)->format('M d, Y') : '-' }}
                        </div>
                    </td>
                </tr>
            </table>

        </div>


        <!-- INVOICE META -->
        <div style="padding:12px 20px;">

            <table style="width:100%; border-collapse:separate; border-spacing:12px 0; margin:0 -12px;">
                <tr>

                    <td style="width:33.33%; padding:10px 12px; background:#f8fafc; border:1px solid #edf1f5; vertical-align:top;">
                        <div style="font-size:10px; color:#9aa4ad; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">
                            Customer
                        </div>

                        <div style="font-size:14px; font-weight:700; color:#27323d;">
                            {{ $invoice->customer->customer_name ?? '-' }}
                        </div>

                        <div style="margin-top:6px; font-size:11px; color:#7d8893;">
                            Customer ID: {{ $invoice->customer->customer_code ?? '-' }}
                        </div>
                    </td>

                    <td style="width:33.33%; padding:10px 12px; background:#f8fafc; border:1px solid #edf1f5; vertical-align:top;">
                        <div style="font-size:10px; color:#9aa4ad; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">
                            Contact Information
                        </div>
                        <div style="margin-top:10px; font-size:10px; color:#9aa4ad; text-transform:uppercase; letter-spacing:.7px;">
                            Customer Email
                        </div>
                        <div style="margin-top:4px; font-size:11px; font-weight:600; color:#3b4650; word-break:break-all;">
                            {{ $invoice->customer->customer_email ?? '-' }}
                        </div>
                        <div style="margin-top:10px; font-size:10px; color:#9aa4ad; text-transform:uppercase; letter-spacing:.7px;">
                            Customer Phone
                        </div>

                        <div style="margin-top:4px; font-size:11px; font-weight:600; color:#3b4650; word-break:break-all;">
                            {{ formatUSPhoneNumber($invoice->customer->customer_mobile ?? '-') }}
                        </div>
                    </td>

                    <td style="width:33.33%; padding:10px 12px; background:#f8fafc; border:1px solid #edf1f5; vertical-align:top;">
                        <div style="font-size:10px; color:#9aa4ad; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">
                            Payment Status
                        </div>

                        <span style="
                        display:inline-block;
                        padding:6px 13px;
                        border-radius:20px;
                        font-size:11px;
                        font-weight:700;
                        {{ strtolower($invoice->status ?? 'pending') === 'paid'
                            ? 'background:#eaf8f0; color:#219653; border:1px solid #ccebd9;'
                            : (strtolower($invoice->status ?? 'pending') === 'overdue'
                                ? 'background:#fff0f0; color:#dc3545; border:1px solid #f5c2c7;'
                                : 'background:#fff8e1; color:#d99a00; border:1px solid #ffe69c;')
                        }}
                    ">
                            {{ ucfirst($invoice->status ?? 'Pending') }}
                        </span>

                        <div style="margin-top:10px; font-size:10px; color:#9aa4ad; text-transform:uppercase; letter-spacing:.7px;">
                            Transaction ID
                        </div>

                        <div style="margin-top:4px; font-size:11px; font-weight:600; color:#3b4650; word-break:break-all;">
                            {{ $invoice->transaction_id ?? '-' }}
                        </div>

                          <div style="margin-top:10px; font-size:10px; color:#9aa4ad; text-transform:uppercase; letter-spacing:.7px;">
                            Transaction Date
                        </div>
                        <div style="margin-top:4px; font-size:11px; font-weight:600; color:#3b4650; word-break:break-all;">
                            {{ showDateWithFormat($invoice->trans_date, 'M d, Y') ?? '-' }}
                        </div>
                    </td>

                </tr>
            </table>

        </div>


        <!-- BILLING -->
        <div style="padding:0 20px 12px;">

            <div style="font-size:12px; font-weight:700; color:#263238; text-transform:uppercase; letter-spacing:1px; margin-bottom:12px;">
                Bill To
            </div>

            <div style="padding:18px 20px; border:1px solid #e8edf2; background:#ffffff; border-radius:8px;">

                <table style="width:100%; border-collapse:collapse;">
                    <tr>

                        <td style="width:25%; vertical-align:top;">
                            <div style="font-size:10px; color:#9aa4ad; text-transform:uppercase; margin-bottom:6px;">
                                Address
                            </div>
                            <div style="font-size:12px; color:#394650;">
                                {{ $invoice->customer->address1 ?? '-' }}
                                {{ ($invoice->customer->address2 ? ', ' . $invoice->customer->address2 : '') }}
                            </div>
                        </td>

                        <td style="width:25%; vertical-align:top;">
                            <div style="font-size:10px; color:#9aa4ad; text-transform:uppercase; margin-bottom:6px;">
                                City
                            </div>
                            <div style="font-size:12px; color:#394650;">
                                {{ $invoice->customer->city ?? '-' }}
                            </div>
                        </td>

                        <td style="width:25%; vertical-align:top;">
                            <div style="font-size:10px; color:#9aa4ad; text-transform:uppercase; margin-bottom:6px;">
                                State
                            </div>
                            <div style="font-size:12px; color:#394650;">
                                {{ $invoice->customer->state ?? '-' }}
                            </div>
                        </td>

                        <td style="width:25%; vertical-align:top;">
                            <div style="font-size:10px; color:#9aa4ad; text-transform:uppercase; margin-bottom:6px;">
                                Zip Code
                            </div>
                            <div style="font-size:12px; color:#394650;">
                                {{ $invoice->customer->zip ?? '-' }}
                            </div>
                        </td>

                    </tr>
                </table>

            </div>

        </div>


        <!-- ITEMS -->
        <div style="padding:0 38px 30px;">

            <div style="font-size:12px; font-weight:700; color:#263238; text-transform:uppercase; letter-spacing:1px; margin-bottom:12px;">
                Invoice Items
            </div>

            @php
            $subtotal = 0;
            $salesTax = 0;
            @endphp

            <table style="width:100%; border-collapse:collapse;">

                <thead>
                    <tr style="background:#202b36;">

                        <th style="padding:13px 10px; color:#ffffff; font-size:10px; font-weight:600; text-align:left; letter-spacing:.5px;">
                            #
                        </th>

                        <th style="padding:13px 10px; color:#ffffff; font-size:10px; font-weight:600; text-align:left; letter-spacing:.5px;">
                            SKU
                        </th>

                        <th style="padding:13px 10px; color:#ffffff; font-size:10px; font-weight:600; text-align:left; letter-spacing:.5px;">
                            DESCRIPTION
                        </th>

                        <th style="padding:13px 10px; color:#ffffff; font-size:10px; font-weight:600; text-align:center; letter-spacing:.5px;">
                            QTY
                        </th>

                        <th style="padding:13px 10px; color:#ffffff; font-size:10px; font-weight:600; text-align:right; letter-spacing:.5px;">
                            UNIT COST
                        </th>

                        <th style="padding:13px 10px; color:#ffffff; font-size:10px; font-weight:600; text-align:right; letter-spacing:.5px;">
                            TAX
                        </th>

                        <th style="padding:13px 10px; color:#ffffff; font-size:10px; font-weight:600; text-align:right; letter-spacing:.5px;">
                            TOTAL
                        </th>

                    </tr>
                </thead>

                <tbody>
                    @php
                    $subtotal = $invoice->items->sum('extension');
                    $salesTax = $invoice->sales_tax ?? 0;
                    $totalCost = $subtotal + $salesTax;
                    @endphp
                    @foreach($invoice->items ?? [] as $index => $item)

                    @php
                    $quantity = $item->quantity ?? 1;
                    $unitCost = $item->price ?? 0;

                    $taxAmt = $subtotal > 0
                    ? number_format(
                    ($item->extension / $subtotal) * $salesTax,
                    2
                    )
                    : '0.00';

                    $lineTotal = ($item->extension ?? 0) + (float) $taxAmt;
                    @endphp

                    <tr style="border-bottom:1px solid #edf1f4;">

                        <td style="padding:14px 10px; color:#7d8893; font-size:11px;">
                            {{ $index + 1 }}
                        </td>

                        <td style="padding:14px 10px; color:#37434e; font-size:11px; font-weight:600;">
                            {{ $item->product_code ?? '-' }}
                        </td>

                        <td style="padding:14px 10px; color:#596672; font-size:11px;">
                            {{ $item->description ?? '-' }}
                        </td>

                        <td style="padding:14px 10px; text-align:center; color:#37434e; font-size:11px;">
                            {{ $quantity }}
                        </td>

                        <td style="padding:14px 10px; text-align:right; color:#37434e; font-size:11px;">
                            ${{ number_format($unitCost, 2) }}
                        </td>

                        <td style="padding:14px 10px; text-align:right; color:#6f7b86; font-size:11px;">
                            ${{ number_format($taxAmt, 2) }}
                        </td>

                        <td style="padding:14px 10px; text-align:right; color:#202b36; font-size:11px; font-weight:700;">
                            ${{ number_format($lineTotal, 2) }}
                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>


        <!-- SUMMARY -->
        <div style="padding:0 38px 35px;">

            <table style="width:100%; border-collapse:collapse;">
                <tr>

                    <td style="width:55%; vertical-align:bottom; padding-right:30px;">

                        <div style="font-size:10px; color:#9aa4ad; text-transform:uppercase; letter-spacing:1px; margin-bottom:7px;">
                            Payment Reference
                        </div>

                        <div style="font-size:11px; color:#66727d; line-height:18px;">
                            Transaction ID:
                            <strong style="color:#36424d;">
                                {{ $invoice->transaction_id ?? '-' }}
                            </strong>
                        </div>

                    </td>

                    <td style="width:45%;">

                        <div style="border:1px solid #e6ebef; border-radius:8px; overflow:hidden;">

                            <table style="width:100%; border-collapse:collapse;">

                                <tr>
                                    <td style="padding:11px 15px; color:#7b8791; font-size:11px;">
                                        Subtotal
                                    </td>

                                    <td style="padding:11px 15px; text-align:right; color:#37434e; font-size:11px; font-weight:600;">
                                        ${{ number_format($subtotal, 2) }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding:11px 15px; color:#7b8791; font-size:11px;">
                                        Sales Tax
                                    </td>

                                    <td style="padding:11px 15px; text-align:right; color:#37434e; font-size:11px; font-weight:600;">
                                        ${{ number_format($salesTax, 2) }}
                                    </td>
                                </tr>

                                <tr style="background:#202b36;">

                                    <td style="padding:16px 15px; color:#ffffff; font-size:12px; font-weight:700;">
                                        TOTAL
                                    </td>

                                    <td style="padding:16px 15px; text-align:right; color:#ffffff; font-size:17px; font-weight:700;">
                                        ${{ number_format($totalCost, 2) }}
                                    </td>

                                </tr>

                            </table>

                        </div>

                    </td>

                </tr>
            </table>

        </div>


        <!-- FOOTER -->
        <div style="padding:18px 38px; background:#f8fafc; border-top:1px solid #edf1f4; text-align:center;">

            <div style="font-size:10px; color:#9aa4ad;">
                &copy;Copyright {{date('Y')}} STEEPLETON TIRE All Rights Reserved
            </div>

        </div>

    </div>

</body>

</html>