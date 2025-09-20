@extends('backend.app')

@section('title', 'About page cms')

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
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">
                            Home </a>
                    </li>

                    <li class="breadcrumb-item text-muted"> Setting </li>
                    <li class="breadcrumb-item text-muted"> System Settings </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div class="card-style mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title"> How It Works</h5>
                        </div>
                       <div class="card-body">
                         <form method="POST" action="{{ route('admin.cms.about.how_works.update') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 mt-4">
                                    <div class="input-style-1">
                                        <label for="title">Title</label>
                                        <input type="text" placeholder="Enter Title" id="title"
                                            class="form-control @error('title') is-invalid @enderror" name="title"
                                            value="{{ old('title',$about_how_it_works->title ??  "") }}" />
                                        @error('title')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12 mt-4">
                                    <div class="input-style-1">
                                        <label for="long_description">Description</label>
                                        <textarea name="description" class="form-control" id="description">{{ old('description',$about_how_it_works->description ?? '') }}</textarea>
                                        @error('description')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12 mt-4">
                                    <div class="input-style-1">
                                        <label for="logo">Image:</label>
                                        <input type="file" class="dropify @error('image_url') is-invalid @enderror" name="image_url"
                                            id="image_url"
                                            data-default-file="@isset($about_how_it_works){{ asset($about_how_it_works->image_url) }}@endisset" />
                                    </div>
                                    @error('image_url')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                       </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card-style mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title"> How we were founded</h5>
                        </div>
                       <div class="card-body">
                         <form method="POST" action="{{ route('admin.cms.about.beginning.update') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 mt-4">
                                    <div class="input-style-1">
                                        <label for="title">Title</label>
                                        <input type="text" placeholder="Enter Title" id="title"
                                            class="form-control @error('title') is-invalid @enderror" name="title"
                                            value="{{ old('title',$about_beginning->title ??  "") }}" />
                                        @error('title')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12 mt-4">
                                    <div class="input-style-1">
                                        <label for="long_description">Description</label>
                                        <textarea name="description" class="form-control" id="beginning_description">{{ old('description',$about_beginning->description ?? '') }}</textarea>
                                        @error('description')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12 mt-4">
                                    <div class="input-style-1">
                                        <label for="logo">Image:</label>
                                        <input type="file" class="dropify @error('image_url') is-invalid @enderror" name="image_url"
                                            id="image_url"
                                            data-default-file="@isset($about_beginning){{ asset($about_beginning->image_url) }}@endisset" />
                                    </div>
                                    @error('image_url')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                       </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mt-4">
                <div class="card-style mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Vision</h5>
                        </div>
                       <div class="card-body">
                         <form method="POST" action="{{ route('admin.cms.about.vision.update') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 mt-4">
                                    <div class="input-style-1">
                                        <label for="title">Title</label>
                                        <input type="text" placeholder="Enter Title" id="title"
                                            class="form-control @error('title') is-invalid @enderror" name="title"
                                            value="{{ old('title',$about_vision->title ??  "") }}" />
                                        @error('title')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12 mt-4">
                                    <div class="input-style-1">
                                        <label for="title">Sub Title</label>
                                        <input type="text" placeholder="Enter Sub Title" id="title" name="sub_title"
                                            class="form-control @error('sub_title') is-invalid @enderror" name="sub_title"
                                            value="{{ old('sub_title',$about_vision->sub_title ??  "") }}" />
                                        @error('sub_title')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12 mt-4">
                                    <div class="input-style-1">
                                        <label for="long_description">Description</label>
                                        <textarea name="description" class="form-control" id="vision_description">{{ old('description',$about_vision->description ?? '') }}</textarea>
                                        @error('description')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>


                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                       </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card-style mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title"> About The Doctor</h5>
                        </div>
                       <div class="card-body">
                         <form method="POST" action="{{ route('admin.cms.about.doctor.update') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 mt-4">
                                    <div class="input-style-1">
                                        <label for="title">Name</label>
                                        <input type="text" placeholder="Enter Title" id="title"
                                            class="form-control @error('title') is-invalid @enderror" name="title"
                                            value="{{ old('title',$about_doctor->title ??  "") }}" />
                                        @error('title')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12 mt-4">
                                    <div class="input-style-1">
                                        <label for="long_description">Description</label>
                                        <textarea name="description" class="form-control" id="doctor_description">{{ old('description',$about_doctor->description ?? '') }}</textarea>
                                        @error('description')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12 mt-4">
                                    <div class="input-style-1">
                                        <label for="logo">Image:</label>
                                        <input type="file" class="dropify @error('image_url') is-invalid @enderror" name="image_url"
                                            id="image_url"
                                            data-default-file="@isset($about_doctor){{ asset($about_doctor->image_url) }}@endisset" />
                                    </div>
                                    @error('image_url')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                       </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        ClassicEditor
            .create(document.querySelector('#description'))
            .catch(error => {
                console.error(error);
            });
        ClassicEditor
            .create(document.querySelector('#vision_description'))
            .catch(error => {
                console.error(error);
            });
        ClassicEditor
            .create(document.querySelector('#beginning_description'))
            .catch(error => {
                console.error(error);
            });
        ClassicEditor
            .create(document.querySelector('#doctor_description'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush
