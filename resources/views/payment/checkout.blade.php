<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Payment Checkout | Steepleton Tire Company</title>

    <link href="{{ asset('assets\css\bootstrap\css\bootstrap5.min.css') }}" rel="stylesheet">

    <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script
        src="https://selectivepay.transactiongateway.com/token/Collect.js"
        data-tokenization-key="{{ env('NMI_COLLECT_JS_KEY') }}">
    </script>

    <style>
        .checkout-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, .25);
        }

        .header {
            background: #e60000;
            color: #fff;
            padding: 30px;
        }

        .header h2 {
            margin: 0;
            font-weight: 700;
        }

        .badge-level3 {
            /* background: #fff; */
            color: #2563eb;
            font-weight: 700;
            padding: 8px 15px;
            border-radius: 30px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 15px;
            border-left: 4px solid #e60000;
            padding-left: 10px;
        }

        .form-control {
            border-radius: 12px;
            min-height: 48px;
        }

        #ccnumber,
        #ccexp,
        #cvv {
            min-height: 50px;
            border: 1px solid #dee2e6;
            border-radius: 12px;
            padding: 10px;
        }

        .btn-add {
            background: #0ea5e9;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
        }

        .btn-remove {
            background: #ef4444;
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 8px;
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
            transition: 1s ease, transform 3s ease;

        }


        .btn-pay:hover {
            color: #fff;
            background-color: #e60000;
            transition: 1s ease, transform 3s ease;
        }


        .payment-secure {
            text-align: center;
            margin-top: 15px;
            color: #64748b;
        }

        .ccnumber iframe body input {
            border: none !important;
        }

        .btn-pay:disabled {
            opacity: 0.8;
            cursor: not-allowed;
        }

        .error-text {
            display: block;
            font-size: 13px;
            color: #dc3545;
            margin-top: 4px;
        }

        .form-control.error {
            border: 1px solid #dc3545 !important;
        }

        .form-control:focus {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25) !important;
            outline: none;
        }

        .ccnumber input {
            border: 0px !important;
        }

        #ccexp input {
            border: 0px !important;
        }

        #cvv input {
            border: 0px !important;
        }

        .logo-img {
            height: auto;
            width: 200px;
        }

        .logo-img img {
            width: 100%;
        }

        body {
            padding: 40px 0;
        }

        .payment-logo {

            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .dots-img img {

            max-width: 35px;
            position: absolute;
            right: 12px;
            top: 5px;
        }

        .sub-total {
            display: inline-block;
            padding: 10px 45px;
            background: #f7f8f8;
            border: 1px solid #ccc;
        }

        .sub-total p {
            margin-bottom: 0px;
            font-weight: 800;
        }


        #itemsTable .form-control {
            min-width: 190px;
            width: 100%;
            font-size: 14px;
            padding: 4px 8px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        #itemsTable td,
        #itemsTable th {
            white-space: nowrap;
        }

        .error {
            font-size: 13px;
            color: #dc3545;
            margin-top: 4px;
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

    <div class="container">

        <div class="checkout-card">

            <div class="header">

                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge-level3">
                        <div class="logo-img">
                            <img src="{{asset('assets/img/logo-2.png')}}" />
                        </div>
                    </span>
                <span style="font-size: 20px; font-weight: bolder;text-shadow: 2px 2px 4px black;">
               
                    {{ ($isWorkOrder ?? false) ? 'Work Order Payment' : 'Invoice Payment' }} - #{{ $invoice->invoice_no }}
                </span>
                </div>
            </div>

            <div class="p-4">

                <form id="paymentForm">
                    <div class="section-title">
                        Billing Information
                    </div>

                    <div class="row">
                        <input type="hidden" name="company" value="{{ $invoice->customer->company_name ?? 'N/A' }}">
                        <input type="hidden" name="orderid" value="{{ $invoice->invoice_no }}">
                        <input type="hidden" name="orderdescription" value="{{ ($isWorkOrder ?? false) ? 'Work Order Authorization' : 'Invoice Payment' }}">

                        @php
                        $customer_name = explode(" ", $invoice->customer->customer_name);
                        @endphp

                        <div class="col-md-6 mb-3">
                            <input class="form-control"
                                name="fname"
                                value="{{ $customer_name[0] ?? '' }}"
                                placeholder="First Name"
                                required>
                            <span class="error-text text-danger"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <input class="form-control"
                                name="lname"
                                value="{{ $customer_name[1] ?? '' }}"
                                placeholder="Last Name"
                                required>
                            <span class="error-text text-danger"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <input class="form-control"
                                name="email"
                                value="{{ $invoice->customer->customer_email ?? '' }}"
                                placeholder="Email"
                                required>
                            <span class="error-text text-danger"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <input class="form-control"
                                name="phone"
                                value="{{ $invoice->customer->customer_mobile ?? '' }}"
                                placeholder="Phone"
                                required>
                            <span class="error-text text-danger"></span>
                        </div>

                        <div class="col-md-12 mb-3">
                            <input class="form-control"
                                name="address"
                                placeholder="Address"
                                value="{{ $invoice->customer->address1 ?? '' }}{{ $invoice->customer->address2 ? ', '.$invoice->customer->address2 : '' }}"
                                required>
                            <span class="error-text text-danger"></span>
                        </div>

                        <div class="col-md-4 mb-3">
                            <input class="form-control"
                                name="city"
                                value="{{ $invoice->customer->city ?? '' }}"
                                placeholder="City">
                        </div>

                        <div class="col-md-4 mb-3">
                            <input class="form-control"
                                name="state"
                                value="{{ $invoice->customer->state ?? '' }}"
                                placeholder="State">
                        </div>

                        <div class="col-md-4 mb-3">
                            <input class="form-control"
                                name="zip"
                                value="{{ $invoice->customer->zip ?? '' }}"
                                placeholder="Zip" required>
                            <span class="error-text text-danger"></span>
                        </div>

                    </div>

                    <div class="section-title">
                        Shipping Information
                    </div>

                    <div class="row">

                        <div class="col-md-12 mb-3">
                            <input class="form-control"
                                name="shipping_address"
                                placeholder="Shipping Address">
                        </div>

                        <div class="col-md-4 mb-3">
                            <input class="form-control"
                                name="shipping_city"
                                placeholder="City">
                        </div>

                        <div class="col-md-4 mb-3">
                            <input class="form-control"
                                name="shipping_state"
                                placeholder="State">
                        </div>

                        <div class="col-md-4 mb-3">
                            <input class="form-control"
                                name="shipping_zip"
                                placeholder="Zip">
                        </div>

                    </div>

                    <div class="section-title">
                        Level 3 Line Items
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="itemsTable">

                            <thead>

                                <tr>
                                    <th colspan="1">SKU</th>
                                    <th colspan="1">Description</th>
                                    <th colspan="1">Qty</th>
                                    <th colspan="1">Unit Cost</th>
                                    <th colspan="1">Tax</th>
                                </tr>

                            </thead>

                            <tbody id="itemsBody">
                                {{-- Before the loop, calculate in blade --}}
                                @php
                                $subtotal = $invoice->items->sum('extension');
                                $salesTax = $invoice->sales_tax;
                                $totalCost = $subtotal + $salesTax;
                                @endphp

                                @foreach($invoice->items as $index => $item)
                                @php $i = $index + 1; $taxAmt = $subtotal > 0 ? number_format(($item->extension / $subtotal) * $salesTax, 2) : '0.00'; @endphp

                                {{-- Hidden inputs - actual values sent to server --}}
                                <input type="hidden" name="item_product_code_{{ $i }}" value="{{ $item->product_code }}">
                                <input type="hidden" name="item_description_{{ $i }}" value="{{ $item->description }}">
                                <input type="hidden" name="item_quantity_{{ $i }}" value="{{ $item->quantity }}">
                                <input type="hidden" name="item_unit_cost_{{ $i }}" value="{{ $item->price }}">
                                <input type="hidden" name="item_tax_amount_{{ $i }}" value="{{ $taxAmt }}">

                                <tr>
                                    <td colspan="1"><input class="form-control" value="{{ $item->product_code }}" disabled></td>
                                    <td colspan="1"><input class="form-control" value="{{ $item->description }}" disabled></td>
                                    <td colspan="1"><input class="form-control" value="{{ $item->quantity }}" disabled></td>
                                    <td colspan="1"><input class="form-control" value="{{ $item->price }}" disabled></td>
                                    <td colspan="1"><input class="form-control" value="{{ $taxAmt }}" disabled></td>
                                </tr>
                                @endforeach

                            </tbody>

                        </table>
                    </div>

                    <div class="row d-flex align-items-center justify-content-end">

                        <div class="col-md-4 d-none">
                            <input class="form-control"
                                name="shipping"
                                value="0.00"
                                readonly
                                disabled
                                placeholder="Shipping Amount">
                        </div>

                        <div class="col-md-4 text-end">
                            <div class="sub-total">
                                <p>Total Cost :
                                    <span>
                                        <svg fill="#000000" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="14px" height="14px" viewBox="0 0 45.958 45.958" xml:space="preserve">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <g>
                                                    <path d="M22.979,0C10.287,0,0,10.288,0,22.979s10.287,22.979,22.979,22.979s22.979-10.289,22.979-22.979S35.67,0,22.979,0z M24.37,33.215v2.66c0,0.415-0.323,0.717-0.739,0.717h-1.773c-0.416,0-0.751-0.302-0.751-0.717v-2.426 c-1.632-0.074-3.278-0.422-4.524-0.896c-0.675-0.256-1.051-0.979-0.872-1.679L16,29.748c0.101-0.395,0.365-0.725,0.726-0.91 c0.361-0.188,0.785-0.207,1.164-0.062c1.187,0.459,2.589,0.793,4.086,0.793c1.906,0,3.211-0.736,3.211-2.074 c0-1.271-1.07-2.074-3.546-2.911c-3.579-1.204-6.03-2.876-6.03-6.121c0-2.943,2.083-5.251,5.644-5.954v-2.426 c0-0.415,0.355-0.787,0.771-0.787h1.773c0.416,0,0.721,0.372,0.721,0.787v2.191c1.557,0.067,2.681,0.298,3.621,0.604 c0.711,0.232,1.131,0.977,0.944,1.703l-0.254,1.008c-0.099,0.384-0.353,0.71-0.701,0.898s-0.759,0.222-1.135,0.093 c-0.854-0.293-1.968-0.559-3.38-0.559c-2.174,0-2.877,0.937-2.877,1.874c0,1.104,1.171,1.806,4.014,2.877 c3.98,1.405,5.579,3.245,5.579,6.254C30.33,30.003,28.227,32.547,24.37,33.215z"></path>
                                                </g>
                                            </g>
                                        </svg> {{$totalCost}}
                                    </span>
                                </p>
                            </div>
                        </div>

                    </div>

                    <div class="section-title mt-4">
                        Card Information
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Cardholder Name</label>
                                <input type="text"
                                    class="form-control"
                                    name="cardholder_name"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Card Number</label>
                                <div class="position-relative dots-img">
                                    <div id="ccnumber" class="ccnumber"></div>
                                    <img src="{{asset('assets/img/3-dots.png')}}" class="w-100" alt="Card Image">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 payment-logo">
                            <div>
                                <img src="{{asset('assets/img/Payment-Logo.png')}}" class="w-100" alt="Card Image">
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Expiry Date</label>
                                <div id="ccexp"></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">CVV</label>
                                <div id="cvv"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">

                                <label class="form-label fw-bold">
                                    Notes
                                </label>

                                <textarea
                                    class="form-control"
                                    name="notes" style="height:70px"
                                    placeholder="Add any notes here..."></textarea>

                            </div>
                        </div>

                        <button type="submit" id="payBtn" class="btn-pay w-100 mt-3">
                            <span id="btnText">
                                <i class="fas fa-lock"></i> Secure Payment
                            </span>
                        </button>

                        <div class="payment-secure">
                            🔒 PCI Compliant Secure Payment
                        </div>

                </form>

                <div id="result" class="mt-3"></div>

            </div>

        </div>

    </div>



    <script>
        CollectJS.configure({

            variant: 'inline',

            validationCallback: function(field, status, message) {

                // Only these 3 iframe fields are handled here
                const fieldMap = {
                    ccnumber: 'ccnumber',
                    ccexp: 'ccexp',
                    cvv: 'cvv'
                };

                if (!fieldMap[field]) return;

                const container = document.getElementById(field);
                if (!container) return;

                let errorEl = container.parentElement.querySelector('.card-field-error');

                if (!status) {
                    // Field is invalid or incomplete - show the error message
                    if (!errorEl) {
                        errorEl = document.createElement('span');
                        errorEl.className = 'card-field-error error-text text-danger';
                        container.parentElement.appendChild(errorEl);
                    }
                    errorEl.innerHTML = message;

                    // Reset the pay button immediately if it was mid-submit,
                    // instead of waiting for the safety timeout
                    const btn = document.getElementById('payBtn');
                    if (btn.disabled) {
                        btn.disabled = false;
                        document.getElementById('btnText').innerHTML =
                            '<i class="fas fa-lock"></i> Secure Payment';

                        if (window.clearCollectJSSafetyTimeout) {
                            window.clearCollectJSSafetyTimeout();
                        }
                    }

                } else if (errorEl) {
                    // Field became valid - clear the error message
                    errorEl.remove();
                }
            },

            callback: function(response) {

                // NEW: Cancel the safety timeout since CollectJS actually responded
                if (window.clearCollectJSSafetyTimeout) {
                    window.clearCollectJSSafetyTimeout();
                }

                const fd = new FormData(
                    document.getElementById('paymentForm')
                );

                fd.append('payment_token', response.token);

                const isWorkOrder = @json($isWorkOrder ?? false);
                const paymentUrl = isWorkOrder
                    ? @json($authorizeUrl ?? '')
                    : @json($processUrl);

                fetch(paymentUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: fd
                    })
                    .then(async r => {
                        const data = await r.json();


                        if (!r.ok && data.errors) {
                            const firstError = Object.values(data.errors)[0][0];

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: firstError,
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#e60000'
                            });

                            document.getElementById('payBtn').disabled = false;
                            document.getElementById('btnText').innerHTML =
                                '<i class="fas fa-lock"></i> Secure Payment';

                            return;
                        }

                        if (data.status) {

                            Swal.fire({
                                icon: data.warning ? 'warning' : 'success',
                                title: data.warning
                                    ? 'Payment Completed with Warning'
                                    : (isWorkOrder ? 'Payment Authorized' : 'Payment Successful'),
                                text: data.warning || data.message || (
                                    isWorkOrder
                                        ? 'Payment authorized successfully.'
                                        : 'Your payment has been processed successfully.'
                                ),
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#28a745'
                            }).then(() => {
                                window.location.href = data.redirect;
                            });

                        } else {

                            Swal.fire({
                                icon: 'error',
                                title: 'Payment Failed',
                                text: data.error,
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#e60000'
                            });

                            document.getElementById('payBtn').disabled = false;
                            document.getElementById('btnText').innerHTML =
                                '<i class="fas fa-lock"></i> Secure Payment';
                        }
                    })
                    .catch(error => {

                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Something went wrong. Please try again.',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#e60000'
                        });

                        document.getElementById('payBtn').disabled = false;
                        document.getElementById('btnText').innerHTML =
                            '<i class="fas fa-lock"></i> Secure Payment';
                    });


            }

        });



        const phoneInput = document.querySelector('[name="phone"]');

        phoneInput.addEventListener('input', function() {

            // Sirf digits rakho
            let value = this.value.replace(/\D/g, '');

            // Remove country code if entered
            if (value.startsWith('1') && value.length > 10) {
                value = value.substring(1);
            }

            // Max 10 digits
            value = value.substring(0, 10);

            // Auto format
            if (value.length > 6) {
                this.value = `(${value.substring(0,3)}) ${value.substring(3,6)}-${value.substring(6)}`;
            } else if (value.length > 3) {
                this.value = `(${value.substring(0,3)}) ${value.substring(3)}`;
            } else {
                this.value = value;
            }
        });



        $(document).ready(function() {

            // jQuery Validate setup - replaces the manual requiredFields array
            // and manual email regex check with a declarative rules object
            $('#paymentForm').validate({

                rules: {
                    email: {
                        required: true,
                        email: true
                    },
                    fname: {
                        required: true
                    },
                    lname: {
                        required: true
                    },
                    phone: {
                        required: true
                    },
                    address: {
                        required: true
                    },
                    zip: {
                        required: true
                    },
                    city: {
                        required: true
                    },
                    state: {
                        required: true
                    },
                    cardholder_name: {
                        required: true
                    }
                },

                messages: {
                    fname: "First Name is required",
                    lname: "Last Name is required",
                    email: {
                        required: "Email is required",
                        email: "Please enter a valid email address"
                    },
                    phone: "Phone is required",
                    address: "Address is required",
                    zip: "Zip Code is required",
                    city: "City is required",
                    state: "State is required",
                    cardholder_name: "Cardholder Name is required"
                },

                errorPlacement: function(error, element) {
                    const errorSpan = element.closest('div').find('.error-text');
                    if (errorSpan.length) {
                        errorSpan.html(error.text());
                    } else {
                        error.insertAfter(element);
                    }
                },

                highlight: function(element) {
                    $(element).css('border', '1px solid #dc3545');
                },

                unhighlight: function(element) {
                    $(element).css('border', '');
                },

                // NEW: This runs when a field becomes VALID (opposite of errorPlacement).
                // Without this, the error message text set by errorPlacement never gets
                // cleared once the user fixes the field - so old "required" messages
                // stay visible even after the field is correctly filled in.
                success: function(label, element) {
                    const errorSpan = $(element).closest('div').find('.error-text');
                    errorSpan.html('');
                },

                submitHandler: function(form) {

                    // Manually check card fields before starting payment request.
                    // CollectJS's validationCallback only fires once the user has
                    // interacted with a field - if a field (like ccexp/cvv) is never
                    // touched, no error ever shows on its own. So we check the
                    // CollectJSValid/CollectJSInvalid CSS classes directly here as a
                    // final gate before allowing the payment to proceed.
                    const cardFields = ['ccnumber', 'ccexp', 'cvv'];
                    let cardHasError = false;

                    cardFields.forEach(fieldId => {

                        const container = document.getElementById(fieldId);
                        if (!container) return;

                        const isValid = container.querySelector('.CollectJSValid') !== null;
                        const isInvalid = container.querySelector('.CollectJSInvalid') !== null;

                        let errorEl = container.parentElement.querySelector('.card-field-error');

                        if (!isValid) {
                            // Either explicitly invalid, or never touched at all - both are errors
                            cardHasError = true;

                            if (!errorEl) {
                                errorEl = document.createElement('span');
                                errorEl.className = 'card-field-error error-text text-danger';
                                container.parentElement.appendChild(errorEl);
                            }

                            errorEl.innerHTML = isInvalid ?
                                'Field is empty' :
                                'Field is empty';

                        } else if (errorEl) {
                            errorEl.remove();
                        }
                    });

                    // Stop here if any card field is missing/invalid
                    if (cardHasError) {
                        return false;
                    }

                    // ---- Everything below this line is your existing submit logic ----

                    const btn = document.getElementById('payBtn');

                    if (btn.disabled) return;

                    btn.disabled = true;

                    document.getElementById('btnText').innerHTML = `
        <span class="spinner-border spinner-border-sm me-2"></span>
        Processing Payment...
    `;

                    const safetyTimeout = setTimeout(() => {

                        if (!btn.disabled) {
                            return;
                        }

                        btn.disabled = false;
                        document.getElementById('btnText').innerHTML =
                            '<i class="fas fa-lock"></i> Secure Payment';

                        const cardErrors = document.querySelectorAll('.card-field-error');

                        if (cardErrors.length === 0) {
                            document.getElementById('result').innerHTML =
                                `<div class="alert alert-danger">
                    Please check your card details and try again.
                </div>`;
                        }

                    }, 15000);

                    window.clearCollectJSSafetyTimeout = () => clearTimeout(safetyTimeout);

                    CollectJS.startPaymentRequest();

                    return false;
                }

            });

        });
    </script>

</body>

</html>
