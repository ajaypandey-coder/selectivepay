@extends('layouts.app')
@section('page_title', __('Payment Checkout'))

@section('style')
<link rel="stylesheet" href="{{asset('assets\css\payment-pay.css')}}">
@endsection

@section('breadcrumb')
<!-- Page-header start -->


<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="page-header-title">
                    <h5 class="m-b-10">Invoice Payment</h5>
                    <p class="m-b-0">&nbsp;</p>
                </div>
            </div>
            <div class="col-md-4">
                <ul class="breadcrumb-title">
                    <li class="breadcrumb-item">
                        Invoice Number
                    </li>

                    <li class="breadcrumb-item"><a href="#!">#{{ implode(', #',$invoice_number) }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="pcoded-inner-content invoice-payment-page">

    <div class="main-body">

        <div class="page-wrapper">

            <div class="page-body">

                <div class="invoice-payment-wrapper">
                    {{-- =====================================================
                         CONTENT
                    ====================================================== --}}

                    <div class="invoice-payment-content">

                        <form id="paymentForm">

                            {{-- Hidden Values --}}

                            <input type="hidden"
                                name="company"
                                value="{{ $invoice->customer->company_name ?? 'N/A' }}">

                            <input type="hidden"
                                name="orderid"
                                value="{{ implode('-', $invoice_number) }}">

                            <input type="hidden" name="invoice_ids" value="{{ encryptId(implode(',', $invoice_number)) }}">

                            <input type="hidden"
                                name="orderdescription"
                                value="Invoice Payment">


                            @php
                            $customer_name = explode(
                            " ",
                            $invoice->customer->customer_name ?? ''
                            );

                            $subtotal = $invoice->items->sum('extension');

                            $salesTax = $invoice->sales_tax;

                            $totalCost = $subtotal + $salesTax;
                            @endphp


                            <div class="invoice-payment-grid">


                                {{-- =================================================
                                     LEFT COLUMN
                                ================================================== --}}

                                <div class="invoice-left-column">


                                    {{-- BILLING INFORMATION --}}

                                    <div class="invoice-section">

                                        <div class="invoice-section-header">

                                            <div class="section-number">
                                                1
                                            </div>

                                            <h4>
                                                Billing Information
                                            </h4>

                                        </div>


                                        <div class="invoice-section-body">

                                            <div class="row">

                                                <div class="col-md-6 mb-3">

                                                    <label class="form-label">
                                                        First Name
                                                    </label>

                                                    <input
                                                        class="form-control"
                                                        name="fname"
                                                        value="{{ $customer_name[0] ?? '' }}"
                                                        placeholder="First Name">

                                                    <span class="error-text text-danger"></span>

                                                </div>


                                                <div class="col-md-6 mb-3">

                                                    <label class="form-label">
                                                        Last Name
                                                    </label>

                                                    <input
                                                        class="form-control"
                                                        name="lname"
                                                        value="{{ $customer_name[1] ?? '' }}"
                                                        placeholder="Last Name">

                                                    <span class="error-text text-danger"></span>

                                                </div>


                                                <div class="col-md-6 mb-3">

                                                    <label class="form-label">
                                                        Email
                                                    </label>

                                                    <input
                                                        class="form-control"
                                                        name="email"
                                                        value="{{ $invoice->customer->customer_email ?? '' }}"
                                                        placeholder="Email">

                                                    <span class="error-text text-danger"></span>

                                                </div>


                                                <div class="col-md-6 mb-3">

                                                    <label class="form-label">
                                                        Phone
                                                    </label>

                                                    <input
                                                        class="form-control"
                                                        name="phone"
                                                        value="{{ $invoice->customer->customer_mobile ?? '' }}"
                                                        placeholder="Phone">

                                                    <span class="error-text text-danger"></span>

                                                </div>


                                                <div class="col-md-12 mb-3">

                                                    <label class="form-label">
                                                        Address
                                                    </label>

                                                    <input
                                                        class="form-control"
                                                        name="address"
                                                        value="{{ $invoice->customer->address1 ?? '' }}{{ $invoice->customer->address2 ? ', '.$invoice->customer->address2 : '' }} "
                                                        placeholder="Street Address">

                                                    <span class="error-text text-danger"></span>

                                                </div>


                                                <div class="col-md-4 mb-3">

                                                    <label class="form-label">
                                                        City
                                                    </label>

                                                    <input
                                                        class="form-control"
                                                        name="city"
                                                        value="{{ $invoice->customer->city ?? '' }}"
                                                        placeholder="City">

                                                </div>


                                                <div class="col-md-4 mb-3">

                                                    <label class="form-label">
                                                        State
                                                    </label>

                                                    <input
                                                        class="form-control"
                                                        name="state"
                                                        value="{{ $invoice->customer->state ?? '' }}"
                                                        placeholder="State">

                                                </div>


                                                <div class="col-md-4 mb-3">

                                                    <label class="form-label">
                                                        Zip Code
                                                    </label>

                                                    <input
                                                        class="form-control"
                                                        name="zip"
                                                        value="{{ $invoice->customer->zip ?? '' }}"
                                                        placeholder="Zip Code">

                                                    <span class="error-text text-danger"></span>

                                                </div>

                                            </div>

                                        </div>

                                    </div>


                                    {{-- SHIPPING INFORMATION --}}

                                    <div class="invoice-section shipping-section">

                                        <div class="invoice-section-header">

                                            <div class="section-number">
                                                2
                                            </div>

                                            <h4>
                                                Shipping Information
                                            </h4>

                                        </div>


                                        <div class="invoice-section-body">

                                            <div class="row">

                                                <div class="col-md-12 mb-3">

                                                    <label class="form-label">
                                                        Shipping Address
                                                    </label>

                                                    <input
                                                        class="form-control"
                                                        name="shipping_address"
                                                        placeholder="Shipping Address">

                                                </div>


                                                <div class="col-md-4 mb-3">

                                                    <label class="form-label">
                                                        City
                                                    </label>

                                                    <input
                                                        class="form-control"
                                                        name="shipping_city"
                                                        placeholder="City">

                                                </div>


                                                <div class="col-md-4 mb-3">

                                                    <label class="form-label">
                                                        State
                                                    </label>

                                                    <input
                                                        class="form-control"
                                                        name="shipping_state"
                                                        placeholder="State">

                                                </div>


                                                <div class="col-md-4 mb-3">

                                                    <label class="form-label">
                                                        Zip Code
                                                    </label>

                                                    <input
                                                        class="form-control"
                                                        name="shipping_zip"
                                                        placeholder="Zip Code">

                                                </div>

                                            </div>

                                        </div>

                                    </div>


                                    {{-- LINE ITEMS --}}

                                    <div class="invoice-section">

                                        <div class="invoice-section-header">

                                            <div class="section-number">
                                                3
                                            </div>

                                            <h4>
                                                Invoice Line Items
                                            </h4>

                                        </div>


                                        <div class="invoice-section-body">

                                            <div class="table-responsive">

                                                <table
                                                    class="invoice-items-table w-100"
                                                    id="itemsTable">

                                                    <thead>

                                                        <tr>

                                                            <th style="width:20%;">
                                                                SKU
                                                            </th>
                                                             <th style="width:20%;">
                                                               Invoice Number
                                                            </th>

                                                            <th colspan="3" style="width:40%;">
                                                                Description
                                                            </th>

                                                            <th style="width:10%;">
                                                                Qty
                                                            </th>

                                                            <th style="width:10%;">
                                                                Unit Cost
                                                            </th>

                                                            <th style="width:20%;" >
                                                                Tax
                                                            </th>

                                                        </tr>

                                                    </thead>


                                                    <tbody id="itemsBody">

                                                        @foreach($invoice->items as $index => $item)

                                                        @php
                                                        $i = $index + 1;

                                                       $taxAmt = $subtotal > 0
                                                        ? number_format(
                                                            ($item->extension / $subtotal) * $salesTax,
                                                            2
                                                        )
                                                        : '0.00';

                                                        @endphp


                                                        {{-- Hidden Values --}}

                                                        <input
                                                            type="hidden"
                                                            name="item_product_code_{{ $i }}"
                                                            value="{{ $item->product_code }}">

                                                        <input
                                                            type="hidden"
                                                            name="item_description_{{ $i }}"
                                                            value="{{ $item->description }}">

                                                        <input
                                                            type="hidden"
                                                            name="item_quantity_{{ $i }}"
                                                            value="{{ $item->quantity }}">

                                                        <input
                                                            type="hidden"
                                                            name="item_unit_cost_{{ $i }}"
                                                            value="{{ $item->price }}">

                                                        <input
                                                            type="hidden"
                                                            name="item_tax_amount_{{ $i }}"
                                                            value="{{ $taxAmt }}">

                                                        <tr>

                                                            <td>

                                                                <input
                                                                    class="form-control"
                                                                    value="{{ $item->product_code }}"
                                                                    disabled>

                                                            </td>


                                                            <td>

                                                                <input
                                                                    class="form-control"
                                                                    value="{{ $item->invoice->invoice_no }}"
                                                                    disabled>

                                                            </td>


                                                            <td colspan="3">

                                                                <input
                                                                    class="form-control"
                                                                    value="{{ $item->description }}"
                                                                    disabled>

                                                            </td>


                                                            <td>

                                                                <input
                                                                    class="form-control"
                                                                    value="{{ $item->quantity }}"
                                                                    disabled>

                                                            </td>


                                                            <td>

                                                                <input
                                                                    class="form-control"
                                                                    value="${{ $item->price }}"
                                                                    disabled>

                                                            </td>


                                                            <td>

                                                                <input
                                                                    class="form-control"
                                                                    value="${{ $taxAmt }}"
                                                                    disabled>

                                                            </td>

                                                        </tr>

                                                        @endforeach

                                                    </tbody>

                                                </table>

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                {{-- =================================================
                                     RIGHT COLUMN
                                ================================================== --}}

                                <div class="invoice-right-column">


                                    {{-- INVOICE SUMMARY --}}

                                    <div class="invoice-summary">

                                        <div class="invoice-summary-header">

                                            <h4>
                                                Invoice Summary
                                            </h4>

                                        </div>


                                        <div class="invoice-summary-body">

                                            <div class="summary-invoice-number">

                                                <span>
                                                    Invoice Number
                                                </span>
                                                <span>
                                                   #{{ implode(', #',$invoice_number) }}
                                                </span>

                                            </div>


                                            <div class="summary-row">

                                                <span>
                                                    Subtotal
                                                </span>

                                                <span>
                                                    ${{ number_format($subtotal, 2) }}
                                                </span>

                                            </div>


                                            <div class="summary-row">

                                                <span>
                                                    Sales Tax
                                                </span>

                                                <span>
                                                    ${{ number_format($salesTax, 2) }}
                                                </span>

                                            </div>


                                            <div class="summary-total">

                                                <span>
                                                    Total Amount
                                                </span>

                                                <span>
                                                    ${{ number_format($totalCost, 2) }}
                                                </span>

                                            </div>

                                        </div>

                                        

                                    </div>
                                

                                    {{-- CARD PAYMENT --}}

                                    <div class="payment-section">

                                        <div class="payment-section-header">

                                            <h4>
                                                Card Information
                                            </h4>

                                            <div class="secure-badge">
                                                <svg width="15px" height="15px" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M4 6V4C4 1.79086 5.79086 0 8 0C10.2091 0 12 1.79086 12 4V6H14V16H2V6H4ZM6 4C6 2.89543 6.89543 2 8 2C9.10457 2 10 2.89543 10 4V6H6V4ZM7 13V9H9V13H7Z" fill="#b71c1c"></path> </g></svg> Secure
                                            </div>

                                        </div>


                                        <div class="payment-section-body">


                                            {{-- Cardholder Name --}}

                                            <div class="mb-3">

                                                <label class="form-label">
                                                    Cardholder Name
                                                </label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    name="cardholder_name"
                                                    placeholder="Name on card">

                                            </div>


                                            {{-- Card Number --}}

                                            <div class="mb-3">



                                                <div class="card-number-wrapper">
                                                    <label class="form-label fw-bold">Card Number</label>
                                                    <div class="position-relative dots-img">
                                                        <div id="ccnumber" class="ccnumber"></div>
                                                        <img src="{{asset('assets/img/3-dots.png')}}" class="w-100" alt="Card Image">
                                                    </div>
                                                </div>
                                            </div>


                                            {{-- Expiry + CVV --}}

                                            <div class="row">

                                                <div class="col-md-6 mb-3">

                                                    <label class="form-label">
                                                        Expiry Date
                                                    </label>

                                                    <div id="ccexp"></div>

                                                </div>


                                                <div class="col-md-6 mb-3">

                                                    <label class="form-label">
                                                        CVV
                                                    </label>

                                                    <div id="cvv"></div>

                                                </div>

                                            </div>


                                            {{-- Payment Logo --}}

                                            <div class="payment-logo mb-2">

                                                <img
                                                    src="{{ asset('assets/img/Payment-Logo.png') }}"
                                                    alt="Payment Methods">

                                            </div>

                                              <div class="mb-3">

                                                <label class="form-label">
                                                    Notes
                                                </label>

                                                <textarea
                                                    class="form-control"
                                                    name="notes" style="height:70px"
                                                    placeholder="Add any notes here..."></textarea>

                                            </div>


                                            {{-- Pay Button --}}

                                            <button
                                                type="submit"
                                                id="payBtn"
                                                class="btn-pay w-100 mt-3">

                                                <span id="btnText" class="">
                                                    <img src="{{asset('assets/img/pay.png')}}" alt="Pay Now" style="height: 22px;width: 24px;">
                                                    Secure Payment
                                                </span>

                                            </button>


                                            <div class="payment-secure">

                                                🔒 PCI Compliant Secure Payment

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </form>


                        {{-- Result --}}
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection

@section('push_js')
<script
    src="https://selectivepay.transactiongateway.com/token/Collect.js"
    data-tokenization-key="{{ env('NMI_COLLECT_JS_KEY') }}">
</script>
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
                        `<img src="{{ asset('assets/img/pay.png') }}" alt="Pay Now" style="height: 22px; width: 24px;"> Secure Payment`;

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

            // FIX: The CSRF meta tag might be missing from this page's <head> if
            // it's not present in the parent layout. Guard against null here so
            // the whole callback doesn't crash silently (which was blocking every
            // payment submission from ever reaching the server).
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');

            if (!csrfMeta) {
                showSwal(
                    'error',
                    'Configuration Error',
                    'Page is missing security token. Please refresh and try again.'
                );

                document.getElementById('payBtn').disabled = false;
                document.getElementById('btnText').innerHTML =
                    `<img src="{{ asset('assets/img/pay.png') }}" alt="Pay Now" style="height: 22px; width: 24px;"> Secure Payment`;

                return;
            }

            fetch("{{ route('payment.process.multiple') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfMeta.content
                    },
                    body: fd
                })
                .then(async r => {
                    const data = await r.json();


                    if (!r.ok && data.errors) {
                        const firstError = Object.values(data.errors)[0][0];
                        showSwal(
                            'error',
                            'Validation Error',
                            firstError
                        );

                        document.getElementById('payBtn').disabled = false;
                        document.getElementById('btnText').innerHTML =
                            `<img src="{{ asset('assets/img/pay.png') }}" alt="Pay Now" style="height: 22px; width: 24px;"> Secure Payment`;

                        return;
                    }

                    if (data.status) {

                        Swal.fire({
                            icon: data.warning ? 'warning' : 'success',
                            title: data.warning ? 'Payment Completed with Warning' : 'Payment Successful',
                            text: data.warning || data.message || 'Your payment has been processed successfully.',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#28a745'
                        }).then(() => {
                            window.location.href = data.redirect;
                        });

                    } else {
                        showSwal(
                            'error',
                            'Payment Failed',
                            data.error
                        );

                        document.getElementById('payBtn').disabled = false;
                        document.getElementById('btnText').innerHTML =
                            `<img src="{{ asset('assets/img/pay.png') }}" alt="Pay Now" style="height: 22px; width: 24px;"> Secure Payment`;
                    }
                })
                .catch(error => {

                    showSwal(
                        'error',
                        'Oops...',
                        'Something went wrong. Please try again.'
                    );

                    document.getElementById('payBtn').disabled = false;
                    document.getElementById('btnText').innerHTML =
                        `<img src="{{ asset('assets/img/pay.png') }}" alt="Pay Now" style="height: 22px; width: 24px;"> Secure Payment`;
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
                    email: true,
                    remote: {
                        url: @json(route('admin.invoice.customer-contact.check', ['invoiceNo' => $invoice_number[0]])),
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            _token: '{{ csrf_token() }}',
                            field: 'email'
                        }
                    }
                },
                fname: {
                    required: true
                },
                lname: {
                    required: true
                },
                phone: {
                    required: true,
                    remote: {
                        url: @json(route('admin.invoice.customer-contact.check', ['invoiceNo' => $invoice_number[0]])),
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            _token: '{{ csrf_token() }}',
                            field: 'phone'
                        }
                    }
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
                phone: {
                    required: "Phone is required",
                    remote: "Phone could not be verified. Please try again."
                },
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

            onkeyup: false,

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
                   <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24">
                        <path d="M0 0h24v24H0z" fill="none" />
                        <path fill="currentColor" d="M20.27,4.74a4.93,4.93,0,0,1,1.52,4.61,5.32,5.32,0,0,1-4.1,4.51,5.12,5.12,0,0,1-5.2-1.5,5.53,5.53,0,0,0,6.13-1.48A5.66,5.66,0,0,0,20.27,4.74ZM12.32,11.53a5.49,5.49,0,0,0-1.47-6.2A5.57,5.57,0,0,0,4.71,3.72,5.17,5.17,0,0,1,9.53,2.2,5.52,5.52,0,0,1,13.9,6.45,5.28,5.28,0,0,1,12.32,11.53ZM19.2,20.29a4.92,4.92,0,0,1-4.72,1.49,5.32,5.32,0,0,1-4.34-4.05A5.2,5.2,0,0,1,11.6,12.5a5.6,5.6,0,0,0,1.51,6.13A5.63,5.63,0,0,0,19.2,20.29ZM3.79,19.38A5.18,5.18,0,0,1,2.32,14a5.3,5.3,0,0,1,4.59-4,5,5,0,0,1,4.58,1.61,5.55,5.55,0,0,0-6.32,1.69A5.46,5.46,0,0,0,3.79,19.38ZM12.23,12a5.11,5.11,0,0,0,3.66-5,5.75,5.75,0,0,0-3.18-6,5,5,0,0,1,4.42,2.3,5.21,5.21,0,0,1,.24,5.92A5.4,5.4,0,0,1,12.23,12ZM11.76,12a5.18,5.18,0,0,0-3.68,5.09,5.58,5.58,0,0,0,3.19,5.79c-1,.35-2.9-.46-4-1.68A5.51,5.51,0,0,1,11.76,12ZM23,12.63a5.07,5.07,0,0,1-2.35,4.52,5.23,5.23,0,0,1-5.91.2,5.24,5.24,0,0,1-2.67-4.77,5.51,5.51,0,0,0,5.45,3.33A5.52,5.52,0,0,0,23,12.63ZM1,11.23a5,5,0,0,1,2.49-4.5,5.23,5.23,0,0,1,5.81-.06,5.3,5.3,0,0,1,2.61,4.74A5.56,5.56,0,0,0,6.56,8.06,5.71,5.71,0,0,0,1,11.23Z">
                            <animateTransform attributeName="transform" dur="1.5s" repeatCount="indefinite" type="rotate" values="0 12 12;360 12 12" />
                        </path>
                    </svg>

                    Processing Payment...
                `;

                const safetyTimeout = setTimeout(() => {

                    if (!btn.disabled) {
                        return;
                    }

                    btn.disabled = false;
                    document.getElementById('btnText').innerHTML =
                        `<img src="{{ asset('assets/img/pay.png') }}" alt="Pay Now" style="height: 22px; width: 24px;"> Secure Payment`;

                    const cardErrors = document.querySelectorAll('.card-field-error');

                    if (cardErrors.length === 0) {
                        showSwal(
                            'error',
                            'Error',
                            'Please check your card details and try again.'
                        );
                    }

                }, 15000);

                window.clearCollectJSSafetyTimeout = () => clearTimeout(safetyTimeout);

                CollectJS.startPaymentRequest();

                return false;
            }

        });

        const contactCheckTimers = {};
        $('#paymentForm [name="email"], #paymentForm [name="phone"]').on('input', function() {
            const field = this;
            clearTimeout(contactCheckTimers[field.name]);
            contactCheckTimers[field.name] = setTimeout(function() {
                $('#paymentForm').validate().element(field);
            }, 350);
        });

    });
</script>

@endsection
