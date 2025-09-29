@extends('backend.app')
@section('title', 'Add product')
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

                    <li class="breadcrumb-item text-muted"> Add product </li>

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
                        <h1 class="mb-4">Add Product</h1>
                        <form action="{{ route('admin.product.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="row">
                                        <div class="mt-4 col-lg-6">
                                            <label for="product_name" class="form-label">Product Name</label>
                                            <input name="product_name" id="product_name"
                                                class="form-control @error('product_name') is-invalid @enderror"
                                                placeholder="Enter product name"
                                                value="{{ old('product_name', $data->product_name) }}">
                                            @error('product_name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="mt-4 col-lg-6">
                                            <label for="price" class="form-label">Price</label>
                                            <input name="price" id="price"
                                                class="form-control @error('price') is-invalid @enderror"
                                                placeholder="Enter product price" value="{{ old('price', $data->price) }}">
                                            @error('price')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-md-12 mt-4">
                                            <div class="input-style-1">
                                                <label for="image">Image</label>
                                                <input type="file" class="dropify @error('image') is-invalid @enderror"
                                                    name="image" id="image"
                                                    data-default-file="@isset($data->image){{ asset($data->image) }}@endisset" />
                                            </div>
                                            @error('image')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="col-lg-12 mt-4">
                                            <label for="short_description">Short Description</label>
                                            <textarea name="short_description" class="form-control" rows="6" id="">{{ old('short_description', $data->short_description) }}</textarea>
                                            @error('short_description')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="col-lg-12 mt-4">
                                            <label for="long_description">Long Description</label>
                                            <textarea name="long_description" class="form-control" id="long_description">{{ old('long_description', $data->long_description) }}</textarea>
                                            @error('long_description')
                                                <span class="text-danger" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="">
                                        <h2 class="mb-4">Add Product Benefits
                                            <button type="button" class="btn btn-primary btn-sm mb-3 float-end"
                                                id="addMoreServiceFeature">Add benefit</button>
                                        </h2>

                                        <div id="appendServiceFeature">
                                            {{-- Always show the first input --}}
                                            <div class="mt-5 p-5 rounded border singel-service-feature">
                                                <div class="mt-4">
                                                    <label class="form-label">Sub condition treat Title</label>
                                                    <input type="text" name="benefit_names[]"
                                                        class="form-control @error('benefit_names.0') is-invalid @enderror"
                                                        placeholder="Enter sub condition treat title"
                                                        value="{{ old('benefit_names.0') }}">
                                                    @error('benefit_names.0')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            @foreach ($data->ProductBenefits as $benefit)
                                                <div class="col-lg-12">
                                                    <div
                                                        class="card-body p-2 border rounded-2 rounded singel-service-feature mt-3">
                                                        <a href="{{ route('admin.product.product-benefit-delete', $benefit->id) }}"
                                                            class="border-0 bg-transparent btn-sm float-end">

                                                            <svg xmlns="http://www.w3.org/2000/svg" width="20"
                                                                height="20" viewBox="0 0 24 24" fill="none"
                                                                stroke="#dc3545" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round">
                                                                <path d="M4 7l16 0" />
                                                                <path d="M10 11l0 6" />
                                                                <path d="M14 11l0 6" />
                                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                            </svg>
                                                        </a>
                                                        <a href="{{ route('admin.product.product-benefit-edit', $benefit->id) }}"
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
                                                            {{-- <h4>Sub Condition Treat Name:</h4> --}}
                                                            <h1 for="feature_title" class="form-label">
                                                                {{ $benefit->benefit_name ?? 'N/A' }}
                                                            </h1>
                                                        </div>

                                                    </div>
                                                </div>
                                            @endforeach

                                            {{-- Repopulate old values if validation fails --}}
                                            @if (is_array(old('benefit_names')))
                                                @foreach (old('benefit_names') as $key => $oldValue)
                                                    @if ($key > 0)
                                                        <div class="mt-5 p-5 rounded border singel-service-feature">
                                                            <button type="button"
                                                                class="border-0 bg-transparent service-feature-remove btn-sm float-end">X</button>
                                                            <div class="mt-4">
                                                                <label class="form-label">Sub condition treat
                                                                    Title</label>
                                                                <input type="text" name="benefit_names[]"
                                                                    class="form-control @error('benefit_names.' . $key) is-invalid @enderror"
                                                                    placeholder="Enter sub condition treat title"
                                                                    value="{{ $oldValue }}">
                                                                @error('benefit_names.' . $key)
                                                                    <span class="invalid-feedback" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.product.index') }}" class="btn btn-danger btn-lg">Back</a>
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
            $(document).on('click', '#addMoreServiceFeature', function() {
                let newInputGroup = `
                <div class="mt-5 p-5 rounded border singel-service-feature">
                    <button type="button" class="border-0 bg-transparent service-feature-remove btn-sm float-end">X</button>
                    <div class="mt-4">
                        <label class="form-label">Benefit Name</label>
                        <input type="text" name="benefit_names[]" class="form-control" placeholder="Enter benefit name">
                    </div>
                </div>`;
                $('#appendServiceFeature').append(newInputGroup);
            });

            $(document).on('click', '.service-feature-remove', function() {
                $(this).closest('.singel-service-feature').remove();
            });
        });
    </script>
@endpush
