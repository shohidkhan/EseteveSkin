@extends('backend.app')
@section('title', 'Add package')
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

                    <li class="breadcrumb-item text-muted"> Add package </li>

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
                        <h1 class="mb-4">Add package</h1>
                        <form action="{{ route('admin.package.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="mt-4 col-lg-4">
                                    <label for="package_name" class="form-label">Package name</label>
                                    <input name="package_name" id="package_name"
                                        class="form-control @error('package_name') is-invalid @enderror"
                                        placeholder="Enter package name"
                                        value="{{ old('package_name', $data->package_name) }}">
                                    @error('package_name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="title" class="form-label">Service Category</label>
                                    <select name="category_id" id="categoryId"
                                        class="form-control @error('category_id') is-invalid @enderror">
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="title" class="form-label">Service</label>
                                    <select name="treatment_id" id="treatmentId"
                                        class="form-control @error('treatment_id') is-invalid @enderror">
                                        <option value="">Select service</option>

                                        @foreach ($treatments as $treatment)
                                            <option value="{{ $treatment->id }}"
                                                {{ old('treatment_id', $data->treatment_id) == $treatment->id ? 'selected' : '' }}>
                                                {{ $treatment->treatment_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('treatment_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-lg-4 mt-4">
                                    <label for="package_description">Package Description</label>
                                    <textarea name="package_description" class="form-control" rows="1" id="">{{ old('package_description', $data->package_description ?? '') }}</textarea>
                                    @error('package_description')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="package_price" class="form-label">package price</label>
                                    <input name="package_price" id="package_price"
                                        class="form-control @error('package_price') is-invalid @enderror"
                                        placeholder="Enter package price"
                                        value="{{ old('package_price', $data->package_price) }}">
                                    @error('package_price')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="package_duration" class="form-label">Package duration</label>
                                    <input name="package_duration" id="number"
                                        class="form-control @error('package_duration') is-invalid @enderror"
                                        placeholder="Enter package duration"
                                        value="{{ old('package_duration', $data->package_duration) }}">
                                    @error('package_duration')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-6">
                                    <label for="package_session" class="form-label">Package session</label>
                                    <input name="package_session" id="number"
                                        class="form-control @error('package_session') is-invalid @enderror"
                                        placeholder="Enter Package session "
                                        value="{{ old('package_session', $data->package_session) }}">
                                    @error('package_session')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-6">
                                    <label for="package_session_details" class="form-label">Package session details</label>
                                    <input name="package_session_details" id="package_session_details"
                                        class="form-control @error('package_session_details') is-invalid @enderror"
                                        placeholder="Enter Package session details"
                                        value="{{ old('package_session_details', $data->package_session_details) }}">
                                    @error('package_session_details')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.package.index') }}" class="btn btn-danger btn-lg">Back</a>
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
            let categoryId = $('#categoryId');
            categoryId.on('change', function() {
                let category_id = $(this).val();
                let url = "{{ route('admin.package.treatment', ':id') }}"
                $.ajax({
                    type: "GET",
                    url: url.replace(':id', category_id),

                    success: function(res) {
                        console.log(res);
                        let html = '';
                        res.forEach(element => {
                            html +=
                                `<option value="${element.id}">${element.treatment_name}</option>`;
                        });
                        $('#treatmentId').html(html);
                    }
                });
            })
        });
    </script>
@endpush
