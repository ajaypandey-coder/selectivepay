@php
    $title = 'Merchants List';
@endphp
@extends('layouts.app') 
@section('page_title', __($title))

@section('breadcrumb')
    <!-- Page-header start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">{{ __($title) }}</h5>
                        <p class="m-b-0">&nbsp;</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}"> <i class="fa fa-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="#!">{{ __($title) }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- Page-header end -->
@endsection

@section('content')
    <div class="col-sm-12">
        <!-- Hover table card start -->
        <div class="card">
            <div class="card-header">
                <h5>Merchant</h5>
                <div class="card-header-right">
                    <ul class="list-unstyled card-option">
                        <li><i class="fa fa fa-wrench open-card-option"></i></li>
                        <li><i class="fa fa-window-maximize full-card"></i></li>
                        <li><i class="fa fa-minus minimize-card"></i></li>
                        <li><i class="fa fa-refresh reload-card"></i></li>
                    </ul>
                </div>
            </div>
            <div class="card-block table-border-style">
                <div class="table-responsive">
                    <table id="users-datatable" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Partner Key ID</th>
                                <th>Phone</th>
                                <th>Merchant & Valor Status</th>
                                <th>Status</th>
                                <th>Created Date</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Hover table card end -->
    </div>
@endsection

@push('dashboard')

    <script>
        $(function () {
            // Initialize server-side AJAX DataTable with built-in search box
            $('#users-datatable').DataTable({
                processing: true,
                serverSide: true,
                searching: true,
                searchDelay: 400,
                order: [[6, 'desc']],
                pageLength: {{ max(1, (int) config('constant.pagpagination_records_per_page', 10)) }},
                ajax: {
                    url: '{{ route('users.index') }}',
                    type: 'GET',
                    error: function (xhr) {
                        console.error('DataTables AJAX Error:', xhr.status, xhr.responseText);
                    }
                },
                columns: [
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    { data: 'partner_key', name: 'partner_key', orderable: false },
                    { data: 'phone', name: 'phone', orderable: false },
                    { data: 'valor_status', name: 'valor_status', orderable: false },
                    { data: 'status', name: 'status' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ]
            });

            // Handle click-to-copy for dynamically rendered DataTables rows
            $(document).on('click', '.copy-key-btn', async function () {
                const btn = $(this);
                const textToCopy = btn.attr('data-copy');
                const icon = btn.find('i');

                if (!textToCopy) {
                    return;
                }

                try {
                    // Use modern Clipboard API when available (HTTPS / localhost)
                    if (navigator.clipboard && window.isSecureContext) {
                        await navigator.clipboard.writeText(textToCopy);
                    } else {
                        // Fallback copy method for non-HTTPS environments
                        const tempInput = $('<textarea>').val(textToCopy).css({
                            position: 'fixed',
                            opacity: '0'
                        }).appendTo('body');

                        tempInput[0].select();
                        document.execCommand('copy');
                        tempInput.remove();
                    }

                    // Briefly show check icon and toast notification
                    icon.removeClass('fa-copy text-primary').addClass('fa-check text-success');
                    setTimeout(function () {
                        icon.removeClass('fa-check text-success').addClass('fa-copy text-primary');
                    }, 1500);

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Copied to clipboard!',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                } catch (err) {
                    console.error('Copy failed:', err);
                }
            });


        });
    </script>
@endpush