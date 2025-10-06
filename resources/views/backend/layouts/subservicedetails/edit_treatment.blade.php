@extends('backend.app')
@section('title', 'Edit sub Service treatment')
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

                    <li class="breadcrumb-item text-muted">Edit sub Service treatment </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">

            <form action="{{ route('admin.subservice-details.update-treatment', $data->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-body">
                            <h1 class="mb-4">Edit Service Treatment area
                            </h1>
                            <div class="card" id="appendServiceFeature">
                                <div class="card-body border singel-service-feature">
                                    <div class="mt-4">
                                        <label for="treatment_name" class="form-label">Treatment area Name</label>
                                        <input type="text" name="treatment_name" id="treatment_name"
                                            class="form-control @error('treatment_name') is-invalid @enderror"
                                            placeholder="Enter Feature Title"
                                            value="{{ old('treatment_name') ?? $data->treatment_name }}">
                                        @error('treatment_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="mt-4">
                                        <label for="treatment_description" class="form-label">Treatment area Name</label>
                                        <textarea type="text" name="treatment_description" rows="4" id="treatment_description"
                                            class="form-control @error('treatment_description') is-invalid @enderror" placeholder="Enter Feature Title">{{ old('treatment_description') ?? $data->treatment_description }}</textarea>
                                        @error('treatment_description')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="mt-4">
                                        <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                        <a href="{{ route('admin.subservice-details.edit', $data->sub_service_id) }}"
                                            class="btn btn-danger btn-lg">Back</a>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
@push('script')
@endpush
