@extends('backend.app')
@section('title', 'Add Service')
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

                    <li class="breadcrumb-item text-muted"> Add Service </li>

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
                        <h1 class="mb-4">Update Sub Service configuration</h1>
                        <form action="{{ route('admin.service.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="mt-4 col-lg-5">
                                    <label for="title" class="form-label">Title</label>
                                    <input name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                                        placeholder="Enter blog title" value="{{ old('title') }}">
                                    @error('title')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                               <div class="col-md-7">
                                    <div class="">
                                        <h1 class="mb-4">Add Sub Service
                                            <button type="button" class="btn btn-primary btn-sm float-end"
                                                id="addMoreServiceFeature">Add Sub service</button>
                                        </h1>
                                        <div class="" id="appendServiceFeature">
                                            <div class="mt-5 p-5 rounded border singel-service-feature">
                                                <div class="mt-4">
                                                    <label for="feature_title" class="form-label">Sub Service Title</label>
                                                    <input type="text" name="subServices[0][name]" id="feature_title"
                                                        class="form-control @error('name') is-invalid @enderror"
                                                        placeholder="Enter sub service title" value="{{ old('name') }}">
                                                    @error('name')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.blog.index') }}" class="btn btn-danger btn-lg">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('script')
    <script>
        $(document).ready(function() {
            let serviceFeatureNumber = 0;
            $(document).on('click', '#addMoreServiceFeature', function() {
                serviceFeatureNumber++;
                let newInputGroup = `
                <div data-id="${serviceFeatureNumber}" class="card-body border singel-service-feature mt-4">
                    <button type="button" class="border-0 bg-transparent service-feature-remove btn-sm float-end" id="removeServiceFeature">

                    <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="#dc3545"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    >
                    <path d="M4 7l16 0" />
                    <path d="M10 11l0 6" />
                    <path d="M14 11l0 6" />
                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                    </svg>

                    </button>
                    <div class="mt-4">
                        <label for="feature_title" class="form-label">Sub Service Title</label>
                        <input type="text" name="subServices[${serviceFeatureNumber}][name]" id="feature_title"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Enter Feature Title" value="{{ old('name') }}">
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>


                </div>
                `;
                $('#appendServiceFeature').append(newInputGroup);
            });
             $(document).on('click','.service-feature-remove',function (){
                $(this).parent().remove();
            })
        });
    </script>
@endpush
