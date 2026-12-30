@php
    $title = $title ?? 'Import Work Order';
    $documentLabel = $documentLabel ?? 'Work Order File';
    $moduleName = $moduleName ?? 'Work Orders';
    $fileFieldName = $fileFieldName ?? 'work_order_file';
    $uploadRoute = $uploadRoute ?? route('admin.work.order.import.upload');
    $cancelRoute = $cancelRoute ?? route('admin.work.order');
    $listRoute = $listRoute ?? route('admin.work.order');
    $dropZoneId = str_replace('_', '-', $fileFieldName) . '-drop-zone';
    $fileHelpId = str_replace('_', '-', $fileFieldName) . '-help';
    $selectedFileId = 'selected-' . str_replace('_', '-', $fileFieldName);
@endphp
@extends('layouts.app')
@section('page_title', __($title))

@section('breadcrumb')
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
                            <a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ $listRoute }}">{{ __($moduleName) }}</a></li>
                        <li class="breadcrumb-item"><a href="#!">{{ __($title) }}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <style>
        .work-order-import {
            --import-ink: #183a3b;
            --import-muted: #6b7c7c;
            --import-teal: #167a72;
            --import-coral: #df755a;
        }

        .work-order-import .import-panel {
            overflow: hidden;
            border: 1px solid #e4ebE8;
            border-radius: 6px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(24, 58, 59, .06);
        }

        .work-order-import .import-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 22px 26px;
            border-bottom: 1px solid #e8eeeb;
        }

        .work-order-import .import-icon {
            display: grid;
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            place-items: center;
            border-radius: 6px;
            background: #e9f4f0;
            color: var(--import-teal);
            font-size: 20px;
        }

        .work-order-import .import-heading h5 {
            margin: 0 0 4px;
            color: var(--import-ink);
            font-size: 16px;
            font-weight: 700;
        }

        .work-order-import .import-heading p {
            margin: 0;
            color: var(--import-muted);
            font-size: 13px;
        }

        .work-order-import .import-body {
            padding: 26px;
        }

        .work-order-import .drop-zone {
            position: relative;
            display: flex;
            min-height: 220px;
            align-items: center;
            justify-content: center;
            padding: 28px;
            border: 2px dashed #b9d2ca;
            border-radius: 6px;
            background: #f7faf8;
            text-align: center;
            transition: background-color .18s ease, border-color .18s ease;
        }

        .work-order-import .drop-zone:hover,
        .work-order-import .drop-zone.is-dragging {
            border-color: var(--import-teal);
            background: #eff8f4;
        }

        .work-order-import .drop-zone:focus-within {
            outline: 3px solid rgba(22, 122, 114, .2);
            outline-offset: 2px;
        }

        .work-order-import .file-input {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
            opacity: 0;
        }

        .work-order-import .drop-content {
            pointer-events: none;
        }

        .work-order-import .drop-symbol {
            display: grid;
            width: 54px;
            height: 54px;
            margin: 0 auto 14px;
            place-items: center;
            border-radius: 50%;
            background: #dcefe8;
            color: var(--import-teal);
            font-size: 23px;
        }

        .work-order-import .drop-title {
            margin: 0 0 7px;
            color: var(--import-ink);
            font-size: 16px;
            font-weight: 700;
        }

        .work-order-import .browse-label {
            color: var(--import-teal);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .work-order-import .drop-meta,
        .work-order-import .selected-file {
            color: var(--import-muted);
            font-size: 12px;
        }

        .work-order-import .selected-file {
            min-height: 18px;
            margin-top: 10px;
            color: var(--import-teal);
            font-weight: 600;
        }

        .work-order-import .import-error {
            margin-top: 14px;
            padding: 10px 12px;
            border-left: 3px solid var(--import-coral);
            background: #fff3ef;
            color: #94432f;
        }

        .work-order-import .import-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .work-order-import .submit-button {
            border-color: var(--import-teal);
            background: var(--import-teal);
        }

        .work-order-import .submit-button:hover,
        .work-order-import .submit-button:focus {
            border-color: #105f59;
            background: #105f59;
        }

        @media (max-width: 575px) {
            .work-order-import .import-heading,
            .work-order-import .import-body {
                padding: 18px;
            }

            .work-order-import .drop-zone {
                min-height: 190px;
                padding: 20px 14px;
            }

            .work-order-import .import-actions {
                flex-direction: column-reverse;
            }

            .work-order-import .import-actions .btn {
                width: 100%;
            }
        }
    </style>

    <div class="col-sm-12 work-order-import">
        <section class="import-panel" aria-labelledby="import-panel-title">
            <div class="import-heading">
                <span class="import-icon" aria-hidden="true"><i class="ti-upload"></i></span>
                <div>
                    <h5 id="import-panel-title">{{ $documentLabel }}</h5>
                    {{-- <p>Import a text file to add its work order and line items.</p> --}}
                </div>
            </div>
            <div class="import-body">
                <form action="{{ $uploadRoute }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="drop-zone" id="{{ $dropZoneId }}" for="{{ $fileFieldName }}">
                        <input
                            type="file"
                            id="{{ $fileFieldName }}"
                            name="{{ $fileFieldName }}"
                            class="file-input"
                            accept=".txt,text/plain"
                            aria-describedby="{{ $fileHelpId }} {{ $selectedFileId }}"
                            required
                        >
                        <span class="drop-content">
                            <span class="drop-symbol" aria-hidden="true"><i class="ti-cloud-up"></i></span>
                            <span class="drop-title d-block">Drop your TXT file here</span>
                            <span class="browse-label">Browse files</span>
                            <span class="drop-meta d-block mt-2" id="{{ $fileHelpId }}">TXT format · Up to 1 MB</span>
                            <span class="selected-file d-block" id="{{ $selectedFileId }}" aria-live="polite">No file selected</span>
                        </span>
                    </label>
                    @error($fileFieldName)
                        <div class="import-error" role="alert">{{ $message }}</div>
                    @enderror
                    <div class="import-actions">
                        <a href="{{ $cancelRoute }}" class="btn waves-effect waves-light hor-grd btn-grd-primary">Cancel</a>
                        <button type="submit" class="btn btn-primary submit-button">
                            <i class="ti-upload mr-1" aria-hidden="true"></i> {{ $title }}
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <script>
        (() => {
            const input = document.getElementById(@json($fileFieldName));
            const dropZone = document.getElementById(@json($dropZoneId));
            const selectedFile = document.getElementById(@json($selectedFileId));

            if (!input || !dropZone || !selectedFile) return;

            const showSelectedFile = () => {
                selectedFile.textContent = input.files.length
                    ? input.files[0].name
                    : 'No file selected';
            };

            input.addEventListener('change', showSelectedFile);
            ['dragenter', 'dragover'].forEach((eventName) => {
                dropZone.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    dropZone.classList.add('is-dragging');
                });
            });
            ['dragleave', 'drop'].forEach((eventName) => {
                dropZone.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    dropZone.classList.remove('is-dragging');
                });
            });
            dropZone.addEventListener('drop', (event) => {
                if (event.dataTransfer.files.length) {
                    input.files = event.dataTransfer.files;
                    showSelectedFile();
                }
            });
        })();
    </script>
@endsection
