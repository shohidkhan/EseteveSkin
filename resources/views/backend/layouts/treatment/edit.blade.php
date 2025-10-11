@extends('backend.app')
@section('title', 'Edit treatment')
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

                    <li class="breadcrumb-item text-muted"> Edit treatment </li>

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
                        <h1 class="mb-4">Edit Faq</h1>
                        <form action="{{ route('admin.treatment.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="mt-4 col-lg-6">
                                    <label for="treatment_name" class="form-label">Title</label>
                                    <input name="treatment_name" id="treatment_name"
                                        class="form-control @error('treatment_name') is-invalid @enderror"
                                        placeholder="Enter treatment treatment_name"
                                        value="{{ old('treatment_name', $data->treatment_name) }}">
                                    @error('treatment_name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-6">
                                    <label for="title" class="form-label">Title</label>
                                    <select name="category_id" id=""
                                        class="form-control @error('category_id') is-invalid @enderror">
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id', $data->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-6 mt-4">
                                    <div class="input-style-1">
                                        <label for="treatment_image">Image</label>
                                        <input type="file" class="dropify @error('treatment_image') is-invalid @enderror"
                                            name="treatment_image" id="image"
                                            data-default-file="@isset($data){{ asset($data->treatment_image) }}@endisset" />
                                    </div>
                                    @error('treatment_image')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-lg-6 mt-4">
                                    <label for="treatment_description"> Description</label>
                                    <textarea name="treatment_description" class="form-control" rows="8" id="">{{ old('treatment_description', $data->treatment_description) }}</textarea>
                                    @error('treatment_description')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-6">
                                    <label for="price" class="form-label">Price</label>
                                    <input name="price" id="price"
                                        class="form-control @error('price') is-invalid @enderror"
                                        placeholder="Enter treatment price" value="{{ old('price', $data->price) }}">
                                    @error('price')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-6">
                                    <label for="duration" class="form-label">duration</label>
                                    <input name="duration" id="number"
                                        class="form-control @error('duration') is-invalid @enderror"
                                        placeholder="Enter treatment duration"
                                        value="{{ old('duration', $data->duration) }}">
                                    @error('duration')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>



                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.treatment.index') }}" class="btn btn-danger btn-lg">Back</a>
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
        ClassicEditor
            .create(document.querySelector('#long_description'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush
