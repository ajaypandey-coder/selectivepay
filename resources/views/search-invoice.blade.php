<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice Payment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   
    <style>
        .payment-card {
            width: 100%;
            max-width: 500px;
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .25);
        }

        .card-header-custom {
            background: #e60000;
            color: #fff;
            padding: 15px 30px;
            text-align: center;
        }

        .card-header-custom h2 {
            margin: 0;
            font-weight: 700;
            text-shadow: 2px 2px 2px black;
        }

        .card-header-custom p {
            margin-top: 8px;
            opacity: .9;
            text-shadow: 2px 2px 2px black;
        }

        .card-body {
            padding: 35px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
        }

        .form-control {
            height: 55px;
            border-radius: 12px;
            border: 1px solid #dbeafe;
            padding-left: 15px;
        }

        .form-control:focus {
            border-color: #e60000;
            box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .15);
        }

        .form-control {
            border-radius: 0px !important;
        }

        .btn-pay {
            background: #e60000;
            color: white;
            border: 2px solid #fff;
            height: 55px;
            font-size: 18px;
            font-weight: 600;
        }

        .form-control {
            border-radius: 0px !important;
        }

        .btn-pay {
            position: relative;
            overflow: hidden;
            background: #000;
            color: #fff;
            z-index: 1;
            transition: .8s ease, transform 3s ease;
            border-radius: 0px!important;
        }

    
         .btn-pay:hover {
            color: #fff;
            background-color: #e60000;
             transition:  .8s ease, transform 3s ease;
        }

        .invoice-icon {
            /* width: 70px; */
            height: 70px;
            border-radius: 50%;
            /* background: rgba(255, 255, 255, .15); */
            display: flex;
            align-items: center;
            justify-content: center;
            /* margin: 0 auto 15px; */
            font-size: 30px;
        }

        .invoice-icon img {
            width: 150px;
        }

        .secure-text {
            text-align: center;
            margin-top: 15px;
            color: #64748b;
            font-size: 13px;
        }

            .image-body {
            background-image: url('{{ asset("assets/img/payment_icons_dense_bg.png") }}');
            min-height: 100vh;
            display: flex;
            justify-content: center;    
            align-items: center; 
            font-family: 'Segoe UI', sans-serif;
            background-size: contain;
            background-repeat: repeat;
            background-position: center;
            /* backdrop-filter: blur(1.2px); */
        } 
    </style>
</head>

<body class="image-body">

    <div class="card payment-card">

        <div class="card-header-custom">
            <div class="invoice-icon">
                <img src="{{asset('assets/img/logo-2.png')}}" />
            </div>

            <h2>Invoice Payment</h2>
            <p>Enter your invoice number to continue</p>
        </div>

        <div class="card-body">
            @if(session('error'))

            <div class="alert alert-danger">
                {{ session('error') }}
            </div>

            @endif
            <form action="{{ route('invoice.load') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label">
                        Invoice Number
                    </label>

                    <input type="text"
                        name="invoice_number"
                        class="form-control"
                        placeholder="e.g. INV-10167614"
                        required>
                </div>

                <button type="submit" class="btn btn-pay w-100">
                    Search Invoice
                </button>
            </form>

        </div>

    </div>

</body>

</html>