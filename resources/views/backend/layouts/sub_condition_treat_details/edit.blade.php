@extends('backend.app')
@section('title', 'Edit Sub Service details')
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

                    <li class="breadcrumb-item text-muted"> Edit Sub Service details</li>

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
                <div class="col-md-12 ">
                    <div class="card card-body">
                        <h1 class="mb-4">Edit {{ $data->name }} details</h1>
                        <form action="{{ route('admin.sub-condition-treat-details.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row px-5">

                                @if ($data->is_botox)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Botox</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="botox_title" class="form-label">Title</label>
                                                    <input name="botox_title" id="title"
                                                        class="form-control @error('botox_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('botox_title', $data->subConditionTreatDetails->botox_title ?? '') }}">
                                                    @error('botox_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="botox_description" class="form-label">Description</label>
                                                    <textarea name="botox_description" id="botox_description"
                                                        class="form-control @error('botox_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('botox_description', $data->subConditionTreatDetails->botox_description ?? '') }}</textarea>
                                                    @error('botox_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="botox_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('botox_image') is-invalid @enderror"
                                                            name="botox_image" id="botox_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->botox_image){{ asset($data->subConditionTreatDetails->botox_image) }}@endisset" />
                                                    </div>
                                                    @error('botox_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_dysport)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Dysport</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="dysport_title" class="form-label">Title</label>
                                                    <input name="dysport_title" id="title"
                                                        class="form-control @error('dysport_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('dysport_title', $data->subConditionTreatDetails->dysport_title ?? '') }}">
                                                    @error('dysport_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="dysport_description" class="form-label">Description</label>
                                                    <textarea name="dysport_description" id="dysport_description"
                                                        class="form-control @error('dysport_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('dysport_description', $data->subConditionTreatDetails->dysport_description ?? '') }}</textarea>
                                                    @error('dysport_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="dysport_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('dysport_image') is-invalid @enderror"
                                                            name="dysport_image" id="dysport_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->dysport_image){{ asset($data->subConditionTreatDetails->dysport_image) }}@endisset" />
                                                    </div>
                                                    @error('dysport_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_dyevl)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Dyevl</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="dyevl_title" class="form-label">Title</label>
                                                    <input name="dyevl_title" id="title"
                                                        class="form-control @error('dyevl_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('dyevl_title', $data->subConditionTreatDetails->dyevl_title ?? '') }}">
                                                    @error('dyevl_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="dysport_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="dyevl_description" id="dyevl_description"
                                                        class="form-control @error('dyevl_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('dyevl_description', $data->subConditionTreatDetails->dyevl_description ?? '') }}</textarea>
                                                    @error('dyevl_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="dyevl_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('dyevl_image') is-invalid @enderror"
                                                            name="dyevl_image" id="dyevl_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->dyevl_image){{ asset($data->subConditionTreatDetails->dyevl_image) }}@endisset" />
                                                    </div>
                                                    @error('dyevl_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_dermal_fillers)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Dermal Fillers</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="dermal_fillers_title" class="form-label">Title</label>
                                                    <input name="dermal_fillers_title" id="title"
                                                        class="form-control @error('dermal_fillers_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('dermal_fillers_title', $data->subConditionTreatDetails->dermal_fillers_title ?? '') }}">
                                                    @error('dermal_fillers_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="dydermal_fillers_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="dermal_fillers_description" id="dermal_fillers_description"
                                                        class="form-control @error('dermal_fillers_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('dermal_fillers_description', $data->subConditionTreatDetails->dermal_fillers_description ?? '') }}</textarea>
                                                    @error('dermal_fillers_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="dermal_fillers_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('dermal_fillers_image') is-invalid @enderror"
                                                            name="dermal_fillers_image" id="dermal_fillers_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->dermal_fillers_image){{ asset($data->subConditionTreatDetails->dermal_fillers_image) }}@endisset" />
                                                    </div>
                                                    @error('dermal_fillers_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_morpheus)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Morpheus</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="morpheus_title" class="form-label">Title</label>
                                                    <input name="morpheus_title" id="title"
                                                        class="form-control @error('morpheus_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('morpheus_title', $data->subConditionTreatDetails->morpheus_title ?? '') }}">
                                                    @error('morpheus_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="morpheus_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="morpheus_description" id="morpheus_description"
                                                        class="form-control @error('morpheus_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('morpheus_description', $data->subConditionTreatDetails->morpheus_description ?? '') }}</textarea>
                                                    @error('morpheus_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="morpheus_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('morpheus_image') is-invalid @enderror"
                                                            name="morpheus_image" id="morpheus_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->morpheus_image){{ asset($data->subConditionTreatDetails->morpheus_image) }}@endisset" />
                                                    </div>
                                                    @error('morpheus_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_opus_plasma)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Opus Plasma</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="opus_plasma_title" class="form-label">Title</label>
                                                    <input name="opus_plasma_title" id="title"
                                                        class="form-control @error('opus_plasma_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('opus_plasma_title', $data->subConditionTreatDetails->opus_plasma_title ?? '') }}">
                                                    @error('opus_plasma_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="opus_plasma_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="opus_plasma_description" id="opus_plasma_description"
                                                        class="form-control @error('opus_plasma_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('opus_plasma_description', $data->subConditionTreatDetails->opus_plasma_description ?? '') }}</textarea>
                                                    @error('opus_plasma_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="opus_plasma_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('opus_plasma_image') is-invalid @enderror"
                                                            name="opus_plasma_image" id="opus_plasma_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->opus_plasma_image){{ asset($data->subConditionTreatDetails->opus_plasma_image) }}@endisset" />
                                                    </div>
                                                    @error('opus_plasma_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_tetra_co2)
                                    {{-- {{ $data->subConditionTreatDetails }} --}}
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Tetra CO2</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="tetra_co2_title" class="form-label">Title</label>
                                                    <input name="tetra_co2_title" id="title"
                                                        class="form-control @error('tetra_co2_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('tetra_co2_title', $data->subConditionTreatDetails->tetra_co2_title ?? '') }}">
                                                    @error('tetra_co2_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="tetra_co2_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="tetra_co2_description" id="tetra_co2_description"
                                                        class="form-control @error('tetra_co2_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('tetra_co2_description', $data->subConditionTreatDetails->tetra_co2_description ?? '') }}</textarea>
                                                    @error('tetra_co2_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="tetra_co2_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('tetra_co2_image') is-invalid @enderror"
                                                            name="tetra_co2_image" id="tetra_co2_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->tetra_co2_image){{ asset($data->subConditionTreatDetails->tetra_co2_image) }}@endisset" />
                                                    </div>
                                                    @error('tetra_co2_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                {{-- {{ $data }} --}}
                                @if ($data->is_prp_hair_restoration)
                                    {{-- {{ $data->subConditionTreatDetails }} --}}
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">PRP Hair Restoration</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="prp_hair_restoration_title"
                                                        class="form-label">Title</label>
                                                    <input name="prp_hair_restoration_title" id="title"
                                                        class="form-control @error('prp_hair_restoration_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('prp_hair_restoration_title', $data->subConditionTreatDetails->prp_hair_restoration_title ?? '') }}">
                                                    @error('prp_hair_restoration_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="prp_hair_restoration_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="prp_hair_restoration_description" id="prp_hair_restoration_description"
                                                        class="form-control @error('prp_hair_restoration_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('prp_hair_restoration_description', $data->subConditionTreatDetails->prp_hair_restoration_description ?? '') }}</textarea>
                                                    @error('prp_hair_restoration_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="prp_hair_restoration_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('prp_hair_restoration_image') is-invalid @enderror"
                                                            name="prp_hair_restoration_image"
                                                            id="prp_hair_restoration_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->prp_hair_restoration_image){{ asset($data->subConditionTreatDetails->prp_hair_restoration_image) }}@endisset" />
                                                    </div>
                                                    @error('prp_hair_restoration_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_clear_lift)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Clear Lift</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="clear_lift_title" class="form-label">Title</label>
                                                    <input name="clear_lift_title" id="title"
                                                        class="form-control @error('clear_lift_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('clear_lift_title', $data->subConditionTreatDetails->clear_lift_title ?? '') }}">
                                                    @error('clear_lift_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="clear_lift_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="clear_lift_description" id="clear_lift_description"
                                                        class="form-control @error('clear_lift_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('clear_lift_description', $data->subConditionTreatDetails->clear_lift_description ?? '') }}</textarea>
                                                    @error('clear_lift_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="clear_lift_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('clear_lift_image') is-invalid @enderror"
                                                            name="clear_lift_image" id="clear_lift_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->clear_lift_image){{ asset($data->subConditionTreatDetails->clear_lift_image) }}@endisset" />
                                                    </div>
                                                    @error('clear_lift_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_microneedling)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Microneedling</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="microneedling_title" class="form-label">Title</label>
                                                    <input name="microneedling_title" id="title"
                                                        class="form-control @error('microneedling_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('microneedling_title', $data->subConditionTreatDetails->microneedling_title ?? '') }}">
                                                    @error('microneedling_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="microneedling_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="microneedling_description" id="microneedling_description"
                                                        class="form-control @error('microneedling_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('microneedling_description', $data->subConditionTreatDetails->microneedling_description ?? '') }}</textarea>
                                                    @error('microneedling_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="microneedling_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('microneedling_image') is-invalid @enderror"
                                                            name="microneedling_image" id="microneedling_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->microneedling_image){{ asset($data->subConditionTreatDetails->microneedling_image) }}@endisset" />
                                                    </div>
                                                    @error('microneedling_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_chemical_peels)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Chemical Peels</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="chemical_peels_title" class="form-label">Title</label>
                                                    <input name="chemical_peels_title" id="title"
                                                        class="form-control @error('chemical_peels_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('chemical_peels_title', $data->subConditionTreatDetails->chemical_peels_title ?? '') }}">
                                                    @error('chemical_peels_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="chemical_peels_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="chemical_peels_description" id="chemical_peels_description"
                                                        class="form-control @error('chemical_peels_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('chemical_peels_description', $data->subConditionTreatDetails->chemical_peels_description ?? '') }}</textarea>
                                                    @error('chemical_peels_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="chemical_peels_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('chemical_peels_image') is-invalid @enderror"
                                                            name="chemical_peels_image" id="chemical_peels_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->chemical_peels_image){{ asset($data->subConditionTreatDetails->chemical_peels_image) }}@endisset" />
                                                    </div>
                                                    @error('chemical_peels_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_custom_facials)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Custom Facials</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="custom_facials_title" class="form-label">Title</label>
                                                    <input name="custom_facials_title" id="title"
                                                        class="form-control @error('custom_facials_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('custom_facials_title', $data->subConditionTreatDetails->custom_facials_title ?? '') }}">
                                                    @error('custom_facials_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="custom_facials_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="custom_facials_description" id="custom_facials_description"
                                                        class="form-control @error('custom_facials_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('custom_facials_description', $data->subConditionTreatDetails->custom_facials_description ?? '') }}</textarea>
                                                    @error('custom_facials_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="custom_facials_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('custom_facials_image') is-invalid @enderror"
                                                            name="custom_facials_image" id="custom_facials_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->custom_facials_image){{ asset($data->subConditionTreatDetails->custom_facials_image) }}@endisset" />
                                                    </div>
                                                    @error('custom_facials_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_bodytite)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Body Tite</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="bodytite_title" class="form-label">Title</label>
                                                    <input name="bodytite_title" id="title"
                                                        class="form-control @error('bodytite_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('bodytite_title', $data->subConditionTreatDetails->bodytite_title ?? '') }}">
                                                    @error('bodytite_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="bodytite_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="bodytite_description" id="bodytite_description"
                                                        class="form-control @error('bodytite_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('bodytite_description', $data->subConditionTreatDetails->bodytite_description ?? '') }}</textarea>
                                                    @error('bodytite_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="bodytite_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('bodytite_image') is-invalid @enderror"
                                                            name="bodytite_image" id="bodytite_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->bodytite_image){{ asset($data->subConditionTreatDetails->bodytite_image) }}@endisset" />
                                                    </div>
                                                    @error('bodytite_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_facetite)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Face Tite</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="facetite_title" class="form-label">Title</label>
                                                    <input name="facetite_title" id="title"
                                                        class="form-control @error('facetite_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('facetite_title', $data->subConditionTreatDetails->facetite_title ?? '') }}">
                                                    @error('facetite_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="facetite_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="facetite_description" id="facetite_description"
                                                        class="form-control @error('facetite_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('facetite_description', $data->subConditionTreatDetails->facetite_description ?? '') }}</textarea>
                                                    @error('facetite_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="facetite_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('facetite_image') is-invalid @enderror"
                                                            name="facetite_image" id="facetite_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->facetite_image){{ asset($data->subConditionTreatDetails->facetite_image) }}@endisset" />
                                                    </div>
                                                    @error('facetite_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_accutite)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Accutite</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="accutite_title" class="form-label">Title</label>
                                                    <input name="accutite_title" id="title"
                                                        class="form-control @error('accutite_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('accutite_title', $data->subConditionTreatDetails->accutite_title ?? '') }}">
                                                    @error('accutite_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="accutite_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="accutite_description" id="accutite_description"
                                                        class="form-control @error('accutite_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('accutite_description', $data->subConditionTreatDetails->accutite_description ?? '') }}</textarea>
                                                    @error('accutite_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="accutite_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('accutite_image') is-invalid @enderror"
                                                            name="accutite_image" id="accutite_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->accutite_image){{ asset($data->subConditionTreatDetails->accutite_image) }}@endisset" />
                                                    </div>
                                                    @error('accutite_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_iv_drip_therapy)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Iv Drip Therapy</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="iv_drip_therapy_title" class="form-label">Title</label>
                                                    <input name="iv_drip_therapy_title" id="title"
                                                        class="form-control @error('iv_drip_therapy_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('iv_drip_therapy_title', $data->subConditionTreatDetails->iv_drip_therapy_title ?? '') }}">
                                                    @error('iv_drip_therapy_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="iv_drip_therapy_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="iv_drip_therapy_description" id="iv_drip_therapy_description"
                                                        class="form-control @error('iv_drip_therapy_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('iv_drip_therapy_description', $data->subConditionTreatDetails->iv_drip_therapy_description ?? '') }}</textarea>
                                                    @error('iv_drip_therapy_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="iv_drip_therapy_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('iv_drip_therapy_image') is-invalid @enderror"
                                                            name="iv_drip_therapy_image" id="iv_drip_therapy_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->iv_drip_therapy_image){{ asset($data->subConditionTreatDetails->iv_drip_therapy_image) }}@endisset" />
                                                    </div>
                                                    @error('iv_drip_therapy_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_hormone_therapy)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Hormone Therapy</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="hormone_therapy_title" class="form-label">Title</label>
                                                    <input name="hormone_therapy_title" id="title"
                                                        class="form-control @error('hormone_therapy_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('hormone_therapy_title', $data->subConditionTreatDetails->hormone_therapy_title ?? '') }}">
                                                    @error('hormone_therapy_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="hormone_therapy_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="hormone_therapy_description" id="hormone_therapy_description"
                                                        class="form-control @error('hormone_therapy_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('hormone_therapy_description', $data->subConditionTreatDetails->hormone_therapy_description ?? '') }}</textarea>
                                                    @error('hormone_therapy_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="hormone_therapy_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('hormone_therapy_image') is-invalid @enderror"
                                                            name="hormone_therapy_image" id="hormone_therapy_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->hormone_therapy_image){{ asset($data->subConditionTreatDetails->hormone_therapy_image) }}@endisset" />
                                                    </div>
                                                    @error('hormone_therapy_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_semaglutide)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Semaglutide</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="semaglutide_title" class="form-label">Title</label>
                                                    <input name="semaglutide_title" id="title"
                                                        class="form-control @error('semaglutide_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('semaglutide_title', $data->subConditionTreatDetails->semaglutide_title ?? '') }}">
                                                    @error('semaglutide_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="semaglutide_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="semaglutide_description" id="semaglutide_description"
                                                        class="form-control @error('semaglutide_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('semaglutide_description', $data->subConditionTreatDetails->semaglutide_description ?? '') }}</textarea>
                                                    @error('semaglutide_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="semaglutide_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('semaglutide_image') is-invalid @enderror"
                                                            name="semaglutide_image" id="semaglutide_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->semaglutide_image){{ asset($data->subConditionTreatDetails->semaglutide_image) }}@endisset" />
                                                    </div>
                                                    @error('semaglutide_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_laser_hair_removal)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Laser Hair Removal</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="laser_hair_removal_title" class="form-label">Title</label>
                                                    <input name="laser_hair_removal_title" id="title"
                                                        class="form-control @error('laser_hair_removal_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('laser_hair_removal_title', $data->subConditionTreatDetails->laser_hair_removal_title ?? '') }}">
                                                    @error('laser_hair_removal_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="laser_hair_removal_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="laser_hair_removal_description" id="laser_hair_removal_description"
                                                        class="form-control @error('laser_hair_removal_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('laser_hair_removal_description', $data->subConditionTreatDetails->laser_hair_removal_description ?? '') }}</textarea>
                                                    @error('laser_hair_removal_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="laser_hair_removal_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('laser_hair_removal_image') is-invalid @enderror"
                                                            name="laser_hair_removal_image" id="laser_hair_removal_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->laser_hair_removal_image){{ asset($data->subConditionTreatDetails->laser_hair_removal_image) }}@endisset" />
                                                    </div>
                                                    @error('laser_hair_removal_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_laser_tattoo_removal)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Laser Tattoo Removal</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="laser_tattoo_removal_title"
                                                        class="form-label">Title</label>
                                                    <input name="laser_tattoo_removal_title" id="title"
                                                        class="form-control @error('laser_tattoo_removal_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('laser_tattoo_removal_title', $data->subConditionTreatDetails->laser_tattoo_removal_title ?? '') }}">
                                                    @error('laser_tattoo_removal_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="laser_tattoo_removal_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="laser_tattoo_removal_description" id="laser_tattoo_removal_description"
                                                        class="form-control @error('laser_tattoo_removal_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('laser_tattoo_removal_description', $data->subConditionTreatDetails->laser_tattoo_removal_description ?? '') }}</textarea>
                                                    @error('laser_tattoo_removal_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="laser_tattoo_removal_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('laser_tattoo_removal_image') is-invalid @enderror"
                                                            name="laser_tattoo_removal_image"
                                                            id="laser_tattoo_removal_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->laser_tattoo_removal_image){{ asset($data->subConditionTreatDetails->laser_tattoo_removal_image) }}@endisset" />
                                                    </div>
                                                    @error('laser_tattoo_removal_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_nail_fungus_laser_treatment)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Nail Fungus Laser Treatment</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="nail_fungus_laser_treatment_title"
                                                        class="form-label">Title</label>
                                                    <input name="nail_fungus_laser_treatment_title" id="title"
                                                        class="form-control @error('nail_fungus_laser_treatment_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('nail_fungus_laser_treatment_title', $data->subConditionTreatDetails->nail_fungus_laser_treatment_title ?? '') }}">
                                                    @error('nail_fungus_laser_treatment_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="nail_fungus_laser_treatment_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="nail_fungus_laser_treatment_description" id="nail_fungus_laser_treatment_description"
                                                        class="form-control @error('nail_fungus_laser_treatment_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('nail_fungus_laser_treatment_description', $data->subConditionTreatDetails->nail_fungus_laser_treatment_description ?? '') }}</textarea>
                                                    @error('nail_fungus_laser_treatment_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="nail_fungus_laser_treatment_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('nail_fungus_laser_treatment_image') is-invalid @enderror"
                                                            name="nail_fungus_laser_treatment_image"
                                                            id="nail_fungus_laser_treatment_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->nail_fungus_laser_treatment_image){{ asset($data->subConditionTreatDetails->nail_fungus_laser_treatment_image) }}@endisset" />
                                                    </div>
                                                    @error('nail_fungus_laser_treatment_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_hormone_replacement_therapy)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Hormone Replacement Therapy</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="hormone_replacement_therapy_title"
                                                        class="form-label">Title</label>
                                                    <input name="hormone_replacement_therapy_title" id="title"
                                                        class="form-control @error('hormone_replacement_therapy_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('hormone_replacement_therapy_title', $data->subConditionTreatDetails->hormone_replacement_therapy_title ?? '') }}">
                                                    @error('hormone_replacement_therapy_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="hormone_replacement_therapy_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="hormone_replacement_therapy_description" id="hormone_replacement_therapy_description"
                                                        class="form-control @error('hormone_replacement_therapy_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('hormone_replacement_therapy_description', $data->subConditionTreatDetails->hormone_replacement_therapy_description ?? '') }}</textarea>
                                                    @error('hormone_replacement_therapy_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="hormone_replacement_therapy_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('hormone_replacement_therapy_image') is-invalid @enderror"
                                                            name="hormone_replacement_therapy_image"
                                                            id="hormone_replacement_therapy_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->hormone_replacement_therapy_image){{ asset($data->subConditionTreatDetails->hormone_replacement_therapy_image) }}@endisset" />
                                                    </div>
                                                    @error('hormone_replacement_therapy_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_skin_tag_removal)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Skin Tag Removal</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="skin_tag_removal_title" class="form-label">Title</label>
                                                    <input name="skin_tag_removal_title" id="title"
                                                        class="form-control @error('skin_tag_removal_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('skin_tag_removal_title', $data->subConditionTreatDetails->skin_tag_removal_title ?? '') }}">
                                                    @error('skin_tag_removal_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="skin_tag_removal_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="skin_tag_removal_description" id="skin_tag_removal_description"
                                                        class="form-control @error('skin_tag_removal_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('skin_tag_removal_description', $data->subConditionTreatDetails->skin_tag_removal_description ?? '') }}</textarea>
                                                    @error('skin_tag_removal_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="skin_tag_removal_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('skin_tag_removal_image') is-invalid @enderror"
                                                            name="skin_tag_removal_image" id="skin_tag_removal_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->skin_tag_removal_image){{ asset($data->subConditionTreatDetails->skin_tag_removal_image) }}@endisset" />
                                                    </div>
                                                    @error('skin_tag_removal_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_alma_duo)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Alma Duo</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="alma_duo_title" class="form-label">Title</label>
                                                    <input name="alma_duo_title" id="title"
                                                        class="form-control @error('alma_duo_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('alma_duo_title', $data->subConditionTreatDetails->alma_duo_title ?? '') }}">
                                                    @error('alma_duo_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="alma_duo_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="alma_duo_description" id="alma_duo_description"
                                                        class="form-control @error('alma_duo_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('alma_duo_description', $data->subConditionTreatDetails->alma_duo_description ?? '') }}</textarea>
                                                    @error('alma_duo_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="alma_duo_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('alma_duo_image') is-invalid @enderror"
                                                            name="alma_duo_image" id="alma_duo_image"
                                                            data-default-file="@isset($data->subConditionTreatDetails->alma_duo_image){{ asset($data->subConditionTreatDetails->alma_duo_image) }}@endisset" />
                                                    </div>
                                                    @error('alma_duo_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                    <h5 class="card-title">Co2 Treatment</h5>
                                    <div class="card-body p-2">
                                        <div class="row">
                                            <div class="col-lg-12 mt-4">
                                                <label for="co2_treatment_title" class="form-label">Title</label>
                                                <input name="co2_treatment_title" id="title"
                                                    class="form-control @error('co2_treatment_title') is-invalid @enderror"
                                                    placeholder="Enter {{ $data->name }} definition"
                                                    value="{{ old('co2_treatment_title', $data->subConditionTreatDetails->co2_treatment_title ?? '') }}">
                                                @error('co2_treatment_title')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="col-lg-12 mt-4">
                                                <label for="co2_treatment_description"
                                                    class="form-label">Description</label>
                                                <textarea name="co2_treatment_description" id="dysport_description"
                                                    class="form-control @error('co2_treatment_description') is-invalid @enderror"
                                                    placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('co2_treatment_description', $data->subConditionTreatDetails->co2_treatment_description ?? '') }}</textarea>
                                                @error('co2_treatment_description')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.sub-condition-treat-details.index') }}"
                                    class="btn btn-danger btn-lg">Back</a>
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

            $(document).on('click', '.service-feature-remove', function() {
                $(this).parent().remove();
            })

            $(document).on('click', '#addOption', function() {
                let optionSection = $('#optionSection');
                let optionNewInput = `
                    <div class="row border-2 border p-4 rounded options mt-5">
                        <div class="col-lg-12">
                            <h5 class="d-flex justify-content-between">
                                <span>Option item</span>
                                <span class="btn btn-danger btn-sm option-remove">Remove</span>
                            </h5>
                        </div>

                        <div class="col-lg-12 mt-4">
                            <label class="form-label">Option name</label>
                            <input name="option_names[]"
                                class="form-control @error('option_names') is-invalid @enderror"
                                placeholder="Enter {{ $data->names }} candidate"
                                value="{{ old('option_names') }}">
                            @error('option_names')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="col-lg-12 mt-4">
                            <label class="form-label">Option Description</label>
                            <textarea name="option_descriptions[]"
                                class="form-control @error('option_descriptions') is-invalid @enderror"
                                placeholder="Enter {{ $data->name }} candidate" rows="3"
                                >{{ old('option_descriptions') }}</textarea>
                            @error('option_descriptions')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                `;
                optionSection.append(optionNewInput);
            });
            $(document).on('click', '#addTestimonial', function() {
                let testimonialSection = $('#testimonialSection');
                let testimonialNewInput = `
                    <div class="row border-2 border p-4 rounded testimonials mt-5">
                        <div class="col-lg-12">
                            <h5 class="d-flex justify-content-between">
                                <span>Testimonial item</span>
                                <span class="btn btn-danger btn-sm testimonial-remove">Remove</span>
                            </h5>
                        </div>

                        <div class="col-lg-6 mt-4">
                            <label class="form-label">Customer name</label>
                            <input name="customer_names[]"
                                class="form-control @error('customer_name') is-invalid @enderror"
                                placeholder="Enter customer name"
                                value="{{ old('customer_name') }}" required>
                            @error('customer_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="col-lg-6 mt-4">
                            <label class="form-label">Service name</label>
                            <input name="service_names[]"
                                class="form-control @error('service_names') is-invalid @enderror"
                                placeholder="Enter customer name"
                                value="{{ old('service_names') }}" required>
                            @error('service_names')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="col-lg-12 mt-4">
                            <label class="form-label">Description</label>
                            <textarea name="testimonials[]"
                                class="form-control @error('testimonials') is-invalid @enderror"
                                placeholder="Enter testimonial" required rows="3"
                                >{{ old('testimonials') }}</textarea>
                            @error('testimonials')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                `;
                testimonialSection.append(testimonialNewInput);
            });

            $(document).on('click', '#addTechnology', function() {
                let technologySection = $('#technologySection');
                let technologyNewInput = `
                    <div class="row border-2 border p-4 rounded technologies mt-5">
                        <div class="col-lg-12">
                            <h5 class="d-flex justify-content-between">
                                <span>Technology item</span>
                                <span class="btn btn-danger btn-sm technology-remove">Remove</span>
                            </h5>
                        </div>

                        <div class="col-lg-12">
                            <label class="form-label">Technology name</label>
                            <input name="technology_names[]"
                                class="form-control @error('technology_names') is-invalid @enderror"
                                placeholder="Enter treatmnet area name"
                                value="{{ old('technology_names') }}" required>
                            @error('technology_names')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="col-lg-12 mt-4">
                            <label class="form-label">Technology description</label>
                            <textarea name="technology_descriptions[]"
                                class="form-control @error('technology_descriptions') is-invalid @enderror"
                                placeholder="Enter technology description" rows="3"
                                 required>{{ old('technology_descriptions') }}</textarea
                            @error('technology_descriptions')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                    </div>
                `;
                technologySection.append(technologyNewInput);
            });
            $(document).on('click', '#addTreatment', function() {
                let treatmentSection = $('#treatmentSection');
                let treatmentNewInput = `
                    <div class="row border-2 border p-4 rounded treatments mt-5">
                        <div class="col-lg-12">
                            <h5 class="d-flex justify-content-between">
                                <span>Treatment item</span>
                                <span class="btn btn-danger btn-sm treatment-remove">Remove</span>
                            </h5>
                        </div>

                        <div class="col-lg-12">
                            <label class="form-label">Treatment area name</label>
                            <input name="treatment_names[]"
                                class="form-control @error('treatment_names') is-invalid @enderror"
                                placeholder="Enter treatmnet area name"
                                value="{{ old('treatment_names') }}" required>
                            @error('treatment_names')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                    </div>
                `;
                treatmentSection.append(treatmentNewInput);
            });

            $(document).on('click', '#addResult', function() {

                let resultSection = $('#resultSection');
                let resultNewInput = `
                    <div class="row border-2 border p-4 rounded results mt-5">
                        <div class="col-lg-12">
                            <h5 class="d-flex justify-content-between">
                                <span>Result of {{ $data->name }}</span>
                                <span class="btn btn-danger btn-sm result-remove">Remove</span>
                            </h5>
                        </div>

                        <div class="col-lg-12 mt-4">
                            <label class="form-label">Result name</label>
                            <input name="result_name[]"
                                class="form-control @error('result_name') is-invalid @enderror"
                                placeholder="Enter {{ $data->name }} candidate"
                                value="{{ old('result_name') }}">
                            @error('result_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="col-lg-12 mt-4">
                            <label class="form-label">Result Description</label>
                            <input name="result_descriptions[]"
                                class="form-control @error('result_description') is-invalid @enderror"
                                placeholder="Enter {{ $data->name }} candidate"
                                value="{{ old('result_description') }}">
                            @error('result_description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                `;
                resultSection.append(resultNewInput);
            });


            $(document).on('click', '#addCandidate', function() {

                let candidatesSection = $('#candidatesSection');
                let candidatesNewInput = `
                    <div class="row border-2 border p-4 rounded candidates mt-5">
                        <div class="col-lg-12">
                            <h5 class="d-flex justify-content-between">
                                <span>Benefits</span>
                                <span class="btn btn-danger btn-sm candidate-remove">Remove</span>
                            </h5>
                        </div>

                        <div class="col-lg-12 mt-4">
                            <label class="form-label">Title</label>
                            <input name="candidate_name[]"
                                class="form-control @error('candidate_name') is-invalid @enderror"
                                placeholder="Enter {{ $data->name }} candidate"
                                value="{{ old('candidate_name') }}">
                            @error('candidate_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                `;
                candidatesSection.append(candidatesNewInput);
            });

            $(document).on('click', '#addProcedure', function() {

                let procedureSection = $('#procedureSection');
                let procedureNewInput = `
                    <div class="row border-2 border p-4 rounded procedures mt-5">
                        <div class="col-lg-12">
                            <h5 class="d-flex justify-content-between">
                                <span>Procedure</span>
                                <span class="btn btn-danger btn-sm procedure-remove">Remove</span>
                            </h5>
                        </div>

                        <div class="col-lg-12">
                            <label class="form-label">Title</label>
                            <input name="procedure_name[]"
                                class="form-control @error('procedure_name') is-invalid @enderror"
                                placeholder="Enter {{ $data->name }} candidate"
                                value="{{ old('procedure_name') }}">
                            @error('procedure_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                `;
                procedureSection.append(procedureNewInput);
            });

            $(document).on('click', '#addBenefits', function() {

                let benefitsSection = $('#benefitsSection');
                let benefitsNewInput = `
                    <div class="row border-2 border p-4 rounded benefits mt-5">
                        <div class="col-lg-12">
                            <h5 class="d-flex justify-content-between">
                                <span>Benefits</span>
                                <span class="btn btn-danger btn-sm benefit-remove">Remove</span>
                            </h5>
                        </div>

                        <div class="col-lg-6 mt-4">
                            <label class="form-label">Title</label>
                            <input name="benefit_title[]"
                                class="form-control @error('benefit_title.*') is-invalid @enderror"
                                placeholder="Enter {{ $data->name }} benefit title"
                                value="{{ old('benefit_title.0') }}">
                            @error('benefit_title.*')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="col-lg-6 mt-4">
                            <label class="form-label">Sub Title</label>
                            <input name="benefit_sub_title[]"
                                class="form-control @error('benefit_sub_title.*') is-invalid @enderror"
                                placeholder="Enter sub title"
                                value="{{ old('benefit_sub_title.0') }}">
                            @error('benefit_sub_title.*')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="col-lg-6 mt-4">
                            <label class="form-label">Description</label>
                            <textarea name="benefit_description[]"
                                    class="form-control @error('benefit_description.*') is-invalid @enderror"
                                    placeholder="Enter {{ $data->name }} description"
                                    rows="8">{{ old('benefit_description.0') }}</textarea>
                            @error('benefit_description.*')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="col-lg-6 mt-4">
                            <label>Image</label>
                            <input type="file" class="dropify form-control benefit_image @error('benefit_image.*') is-invalid @enderror"
                                name="benefit_image[]" />
                            @error('benefit_image.*')
                                <span class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                            <div class="mt-3">
                                <img src="" alt="Preview Image" class="preview-benefit-img" style="max-width: 200px; display: none;">
                            </div>
                        </div>
                    </div>

                `;
                benefitsSection.append(benefitsNewInput);
            });

            $(document).on('click', '#addFaq', function() {

                let faqSection = $('#faqSection');
                let faqsNewInput = `
                    <div class="row border p-4 rounded faqs mt-4" >
                        <div class="col-lg-12 mt-4">
                            <label for="question" class="form-label d-flex justify-content-between">
                                <span>Answer</span>
                                <span class="faqRemove">
                                    <button type="button" class="border-0 bg-transparent  btn-sm float-end" id="removeServiceFeature">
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
                                </span>
                            </label>
                            <input name="question[]" id="question" class="form-control @error('question') is-invalid @enderror"
                            placeholder="Enter Question" value="{{ old('question') }}">
                            @error('question')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="col-lg-12 mt-4">
                            <label for="answer" class="form-label">Answer</label>
                            <textarea name="answer[]" id="answer" class="form-control @error('answer') is-invalid @enderror" placeholder="Enter {{ $data->name }} description" rows="2" > {{ old('answer') }}</textarea>
                            @error('answer')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                `;
                faqSection.append(faqsNewInput);
            });

            $(document).on('click', '.faqRemove button', function() {
                $(this).closest('.faqs').remove();
            });
            $(document).on('click', '.benefit-remove', function() {
                $(this).closest('.benefits').remove();
            });
            $(document).on('click', '.candidate-remove', function() {
                $(this).closest('.candidates').remove();
            });
            $(document).on('click', '.procedure-remove', function() {
                $(this).closest('.procedures').remove();
            });
            $(document).on('click', '.result-remove', function() {
                $(this).closest('.results').remove();
            });
            $(document).on('click', '.option-remove', function() {
                $(this).closest('.options').remove();
            });
            $(document).on('click', '.testimonial-remove', function() {
                $(this).closest('.testimonials').remove();
            });
            $(document).on('click', '.treatment-remove', function() {
                $(this).closest('.treatments').remove();
            });
            $(document).on('click', '.technology-remove', function() {
                $(this).closest('.technologies').remove();
            });


            $(document).on('change', '.benefit_image', function(e) {
                let input = this;
                let preview = $(this).closest('.col-lg-6').find('.preview-benefit-img')[0];

                if (input.files && input.files[0]) {
                    let reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    reader.readAsDataURL(input.files[0]);
                } else {
                    preview.style.display = 'none';
                    preview.src = '';
                }
            });

        });
    </script>
@endpush
