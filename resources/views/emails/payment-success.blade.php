<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payment Confirmation</title>
</head>

<body style="margin:0;padding:20px;background:#f4f6f9;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" border="0">
<tr>
<td align="center">

<table width="800" cellpadding="0" cellspacing="0" border="0" style="background:#ffffff;border-radius:12px;overflow:hidden;">

    <!-- Header -->
    <tr>
        <td align="center" style="background:#111827;padding:40px;">

            <div style="width:70px;height:70px;line-height:70px;background:#10b981;color:#ffffff;border-radius:50%;font-size:36px;font-weight:bold;margin:auto;">
                ✓
            </div>

            <h1 style="margin:20px 0 10px 0;color:#ffffff;font-size:30px;">
                Payment Successful
            </h1>

            <p style="margin:0;color:#d1d5db;font-size:15px;">
                Your payment has been successfully processed
            </p>

        </td>
    </tr>

    <!-- Greeting -->
    <tr>
        <td style="padding:35px;">

            <p style="margin:0;font-size:16px;color:#374151;">
                Dear <strong>{{ $invoice->customer->customer_name }}</strong>,
            </p>

            <p style="margin-top:15px;color:#6b7280;line-height:24px;">
                Thank you for your payment. Below are your payment and invoice details.
            </p>

        </td>
    </tr>

    <!-- Invoice Information -->
    <tr>
        <td style="padding:0 35px 20px;">

            <table width="100%" cellpadding="10" cellspacing="0" style="border:1px solid #e5e7eb;border-radius:10px;background:#f9fafb;">

                <tr>
                    <td colspan="2" style="font-size:20px;font-weight:bold;color:#111827;padding-bottom:15px;">
                        Invoice Information
                    </td>
                </tr>

                <tr>
                    <td width="35%"><strong>Company</strong></td>
                    <td>{{ $invoice->customer->company_name }}</td>
                </tr>

                <tr>
                    <td><strong>Invoice Number</strong></td>
                    <td>{{ $invoice->invoice_no }}</td>
                </tr>

                <tr>
                    <td><strong>Customer</strong></td>
                    <td>{{ $invoice->customer->customer_name }}</td>
                </tr>

                <tr>
                    <td><strong>Invoice Date</strong></td>
                    <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('m/d/Y') }}</td>
                </tr>

                <tr>
                    <td><strong>Due Date</strong></td>
                    <td>{{ \Carbon\Carbon::parse($invoice->due_date)->format('m/d/Y') }}</td>
                </tr>

            </table>

        </td>
    </tr>

    <!-- Invoice Items -->
    <tr>
        <td style="padding:0 35px;">

            <table width="100%" cellpadding="10" cellspacing="0" style="border:1px solid #e5e7eb;">

                <tr style="background:#111827;color:#ffffff;">
                    <td colspan="4" style="font-weight:bold;">
                        Invoice Items
                    </td>
                </tr>

                <tr style="background:#f3f4f6;font-weight:bold;">
                    <td>Product Code</td>
                    <td>Description</td>
                    <td align="center">Qty</td>
                    <td align="right">Price</td>
                </tr>

                @foreach($invoice->items as $item)

                <tr>
                    <td>{{ $item->product_code }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td align="center">{{ $item->quantity }}</td>
                    <td align="right">
                        ${{ number_format($item->price,2) }}
                    </td>
                </tr>

                @endforeach

            </table>

        </td>
    </tr>

    <!-- Payment Summary -->
    <tr>
        <td style="padding:25px 35px;">

            <table width="100%" cellpadding="10" cellspacing="0" style="background:#111827;border-radius:10px;color:#ffffff;">

                <tr>
                    <td colspan="2" style="font-size:22px;font-weight:bold;">
                        Payment Summary
                    </td>
                </tr>

                <tr>
                    <td>Sales Tax</td>
                    <td align="right">
                        <span style="color:#fff;">${{ number_format($invoice->sales_tax,2) }}</span>
                    </td>
                </tr>

                <tr>
                    <td>Invoice Total</td>
                    <td align="right">
                        <span style="color:#fff;">${{ number_format($invoice->invoice_total,2) }}</span>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <hr style="border:none;border-top:1px solid #374151;">
                    </td>
                </tr>

                <tr>
                    <td style="font-size:20px;font-weight:bold;">
                        Amount Paid
                    </td>

                    <td align="right" style="font-size:24px;font-weight:bold;color:#10b981;">
                        ${{ number_format($payment->amount,2) }}
                    </td>
                </tr>

            </table>

        </td>
    </tr>

    <!-- Transaction Details -->
    <tr>
        <td style="padding:0 35px 35px;">

            <table width="100%" cellpadding="12" cellspacing="0" style="background:#ecfdf5;border-left:5px solid #10b981;border-radius:8px;">

                <tr>
                    <td>

                        <div style="font-size:20px;font-weight:bold;color:#065f46;margin-bottom:15px;">
                            Payment Details
                        </div>

                        <div style="color:#065f46;line-height:28px;font-size:14px;">

                            <strong>PAYMENT STATUS :</strong>
                            {{ strtoupper($payment->status) }}

                            <br>

                            <strong>TRANSACTION ID :</strong>
                            {{ $payment->transaction_id }}

                            <br>

                            <strong>PAYMENT DATE :</strong>
                            {{ $payment->updated_at->format('m/d/Y h:i A') }}

                            <br>

                            <strong>AMOUNT PAID :</strong>
                            ${{ number_format($payment->amount,2) }}

                        </div>

                    </td>
                </tr>

            </table>

        </td>
    </tr>

    <!-- Footer -->
    <tr>
        <td align="center" style="padding:25px;background:#f9fafb;border-top:1px solid #e5e7eb;">

            <div style="font-size:13px;color:#6b7280;line-height:24px;">

                © {{ date('Y') }}
                    {{ $invoice->customer->company_name ?? 'Steepleton Tire Company' }}

                <br>

                Payment Confirmation Receipt

                <br>

                Thank you for your business.

            </div>

        </td>
    </tr>

</table>

</td>
</tr>
</table>

</body>
</html>