@extends('backend.app')
@section('title', 'Edit sub Service technology')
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

                    <li class="breadcrumb-item text-muted">Edit sub Service technology </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">

            <form action="{{ route('admin.subservice-details.update-technology', $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-body">
                            <h1 class="mb-4">Edit Service technology
                            </h1>
                            <div class="card" id="appendServiceFeature">
                                <div class="card-body border singel-service-feature">
                                    <div class="mt-4">
                                        <label for="technology_name" class="form-label">Technology Name</label>
                                        <input type="text" name="technology_name" id="result_name"
                                            class="form-control @error('technology_name') is-invalid @enderror"
                                            placeholder="Enter Feature Title" value="{{ old('technology_name') ?? $data->technology_name }}">
                                        @error('technology_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="mt-4">
                                        <label for="technology_description" class="form-label">Technology Description</label>
                                        <textarea type="text" name="technology_description" id="technology_description"
                                            class="form-control @error('option_description') is-invalid @enderror"
                                            placeholder="Enter  description">{{ old('technology_description') ?? $data->technology_description }}</textarea>
                                        @error('technology_description')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="mt-4">
                                        <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                        <a href="{{ route('admin.subservice-details.edit', $data->sub_service_id) }}" class="btn btn-danger btn-lg">Back</a>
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
