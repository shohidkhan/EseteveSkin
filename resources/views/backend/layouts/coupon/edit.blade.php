@extends('backend.app')
@section('title', 'Edit coupon')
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

                    <li class="breadcrumb-item text-muted"> Edit coupon </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-body">
                        <h1 class="mb-4">Edit coupon</h1>
                        <form action="{{ route('admin.coupon.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="mt-4 col-lg-6">
                                    <label for="code" class="form-label">Coupon Code</label>
                                    <input name="code" id="code"
                                        class="form-control @error('code') is-invalid @enderror"
                                        placeholder="Enter coupon code" value="{{ old('code', $data->code) }}">
                                    @error('code')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-6">
                                    <label for="type" class="form-label">Coupon Type</label>
                                    <select name="type" id=""
                                        class="form-control @error('type') is-invalid @enderror">
                                        <option value="">Select Coupon Type</option>
                                        <option value="fixed" {{ old('type', $data->type) == 'fixed' ? 'selected' : '' }}>
                                            Fixed</option>
                                        <option value="percentage"
                                            {{ old('type', $data->type) == 'percentage' ? 'selected' : '' }}>
                                            Percentage</option>
                                    </select>
                                    @error('type')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-6">
                                    <label for="amount" class="form-label">Amount</label>
                                    <input name="amount" id="amount"
                                        class="form-control @error('amount') is-invalid @enderror"
                                        placeholder="Enter coupon amount" value="{{ old('amount', $data->amount) }}">
                                    @error('amount')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-6">
                                    <label for="usage_limit" class="form-label">Usage Limit</label>
                                    <input name="usage_limit" id="usage_limit"
                                        class="form-control @error('usage_limit') is-invalid @enderror"
                                        placeholder="Enter coupon usage_limit"
                                        value="{{ old('usage_limit', $data->usage_limit) }}">
                                    @error('usage_limit')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-6">
                                    <label for="starts_at" class="form-label">Start date</label>
                                    <input name="starts_at" type="datetime-local" id="starts_at"
                                        class="form-control @error('starts_at') is-invalid @enderror"
                                        placeholder="Enter coupon starts_at"
                                        value="{{ old('starts_at', $data->starts_at) }}">
                                    @error('starts_at')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-6">
                                    <label for="expires_at" class="form-label">Expiry date</label>
                                    <input name="expires_at" type="datetime-local" id="expires_at"
                                        class="form-control @error('expires_at') is-invalid @enderror"
                                        placeholder="Enter coupon expires_at"
                                        value="{{ old('expires_at', $data->expires_at) }}">
                                    @error('expires_at')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.coupon.index') }}" class="btn btn-danger btn-lg">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
