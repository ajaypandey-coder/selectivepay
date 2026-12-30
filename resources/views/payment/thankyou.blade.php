<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{asset('assets/css/style.css')}}" rel="stylesheet">
    <style>


        .card {
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, .25);
        }

        .check-icon {
            font-size: 50px;
            color: #22c55e;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .detail-label {
            color: #64748b;
        }

        .detail-value {
            font-weight: 600;
        }

        .btn-thankyou {
            background: #23a95c;
            color: white;
            border: 2px solid #fff;
            font-size: 18px;
            font-weight: 600;
            border-radius: 0px !important;
            padding: 10px;

}
            .form-control {
                border-radius: 0px !important;
            }


            .btn-thankyou:hover {
                color: #fff;
                background-color: #000;
                transition: 1s ease, transform 3s ease;
            }
    </style>
</head>

<body class="image-body">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-5 text-center">

                    <div class="check-icon">✅</div>
                    <h2 class="mt-3 fw-bold">Payment Successful!</h2>
                    <p class="text-muted">Your payment has been processed successfully.</p>

                    <div class="text-start mt-4">
                        <div class="detail-row">
                            <span class="detail-label">Transaction ID</span>
                            <span class="detail-value">{{ $payment->transaction_id }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Amount Paid</span>
                            <span class="detail-value">${{ number_format($payment->amount, 2) }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Order ID</span>
                            <span class="detail-value">{{ $payment->order_id }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Status</span>
                            <span class="detail-value text-success">Paid</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Date</span>
                            <span class="detail-value">{{ $payment->created_at->format('M d, Y h:i A') }}</span>
                        </div>
                    </div>

                    <a href="{{ auth()->user() ? route('admin.invoices.index') : route('invoice-payment') }}" class="btn  btn-thankyou mt-4 rounded-pill px-5">
                       {{ auth()->user() ? 'Go to Invoices' : 'Go to Home' }}
                    </a>

                </div>
            </div>
        </div>
    </div>
</body>

</html>
