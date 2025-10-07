@extends('backend.app')
@section('title', 'edit Service')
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

                    <li class="breadcrumb-item text-muted"> Edit blog </li>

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
                        <h1 class="mb-4">update Service</h1>
                        <form action="{{ route('admin.service.update', $data->id) }}') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="mt-4 col-lg-5">
                                    <label for="title" class="form-label">Title</label>
                                    <input name="title" id="title"
                                        class="form-control @error('title') is-invalid @enderror"
                                        placeholder="Enter blog title" value="{{ old('title', $data->title) }}">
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
                                            <div class="row">
                                                @foreach ($data->subServices as $subService)
                                                    <div class="col-lg-6">
                                                        <div
                                                            class=" border singel-service-feature mt-3 p-2 rounded rounded-1">
                                                            <a href="{{ route('admin.service.delete-subservice', $subService->id) }}"
                                                                class="border-0 bg-transparent btn-sm float-end">

                                                                <svg xmlns="http://www.w3.org/2000/svg" width="20"
                                                                    height="20" viewBox="0 0 24 24" fill="none"
                                                                    stroke="#dc3545" stroke-width="2" stroke-linecap="round"
                                                                    stroke-linejoin="round">
                                                                    <path d="M4 7l16 0" />
                                                                    <path d="M10 11l0 6" />
                                                                    <path d="M14 11l0 6" />
                                                                    <path
                                                                        d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                </svg>
                                                            </a>
                                                            <a href="{{ route('admin.service.edit-subservice', $subService->id) }}"
                                                                class="border-0 bg-transparent btn-sm float-end">

                                                                <svg xmlns="http://www.w3.org/2000/svg" width="20"
                                                                    height="20" viewBox="0 0 24 24" fill="none"
                                                                    stroke="#dc3545" stroke-width="2.25"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path
                                                                        d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                                    <path
                                                                        d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                                    <path d="M16 5l3 3" />
                                                                </svg>
                                                            </a>
                                                            <div class="mt-4">
                                                                <h1 for="feature_title" class="form-label">
                                                                    {{ $subService->name }}</h1>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.service.index') }}" class="btn btn-danger btn-lg">Back</a>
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
            $(document).on('click', '.service-feature-remove', function() {
                $(this).parent().remove();
            })
        });
    </script>
@endpush
