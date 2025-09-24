@extends('backend.app')
@section('title', 'Edit sub Service ')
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

                    <li class="breadcrumb-item text-muted">Edit sub Service  </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">

            <form action="{{ route('admin.subservice-details.update-benefit', $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-body">
                            <h1 class="mb-4">Edit Service Feature
                            </h1>
                            <div class="card" id="appendServiceFeature">
                                <div class="card-body border singel-service-feature">
                                    <div class="row">
                                         <div class="col-lg-6 mt-4">
                                                <label for="benefit_title" class="form-label">Title</label>
                                                <input name="benefit_title" id="title" class="form-control @error('benefit_title') is-invalid @enderror"
                                                    placeholder="Enter benefit title" value="{{ old('benefit_title',$data->benefit_title ?? '') }}">
                                                @error('benefit_title')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-lg-6 mt-4">
                                                <label for="benefit_sub_title" class="form-label">Sub Title</label>
                                                <input name="benefit_sub_title" id="benefit_sub_title" class="form-control @error('benefit_sub_title') is-invalid @enderror"
                                                    placeholder="Enter  sub title" value="{{ old('benefit_sub_title',$data->benefits_sub_title ?? '') }}">
                                                @error('benefit_sub_title')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="col-lg-12 mt-4">
                                                <label for="benefit_description" class="form-label">Description</label>
                                                <textarea name="benefit_description" id="benefit_description" class="form-control @error('benefit_description') is-invalid @enderror" placeholder="Enter {{ $data->name }} description" rows="8" > {{ old('benefit_description',$data->benefit_description ?? '') }}</textarea>
                                                @error('benefit_description')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-12 mt-4">
                                                <div class="input-style-1">
                                                    <label for="benefit_image">Image</label>
                                                    <input type="file" class="dropify @error('benefit_image') is-invalid @enderror" name="benefit_image"
                                                        id="benefit_image"
                                                        data-default-file="@isset($data->benefit_icon){{ asset($data->benefit_icon) }}@endisset" />
                                                </div>
                                                @error('benefit_image')
                                                    <span class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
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
