@extends('backend.app')
@section('title', 'Review Contact')
@push('styles')
    <style>
        body {
            background: #f4f6f9;
        }

        .contact-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s ease;
        }

        .contact-card:hover {
            transform: translateY(-5px);
        }

        .contact-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #0d6efd;
        }

        .contact-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #0d6efd;
        }

        .contact-label {
            font-weight: 600;
            color: #495057;
        }

        .contact-message {
            background: #f8f9fa;
            border-left: 4px solid #0d6efd;
            padding: 10px 15px;
            border-radius: 8px;
            font-style: italic;
            color: #343a40;
        }
    </style>
@endpush
@section('content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div class=" container-fluid  d-flex flex-stack flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <!--begin::Title-->
                <h1 class="text-dark fw-bold my-1 fs-2">
                    Dashboard <small class="text-muted fs-6 fw-normal ms-1"></small>
                </h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb fw-semibold fs-base my-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary"> Home </a>
                    </li>

                    <li class="breadcrumb-item text-muted"> Review Contact </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-10">
                    <div class="card contact-card p-4 shadow-sm">
                        <div class="d-flex align-items-center mb-3">
                            <div>
                                <h5 class="contact-title mb-0 ">{{ $data->name }}</h5>
                                <small class="text-muted fw-bold">Contact Information</small>
                            </div>
                        </div>

                        <div class="mb-2">
                            <span class="contact-label fw-bold">Email:</span> {{ $data->email }}
                        </div>
                        <div class="mb-2">
                            <span class="contact-label fw-bold">Number:</span> {{ $data->number }}
                        </div>

                        <div class="mt-3">
                            <span class="contact-label fw-bold">Message:</span>
                            <p class="contact-message">
                                {{ $data->message }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
