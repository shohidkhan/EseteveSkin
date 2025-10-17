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
                        <form action="{{ route('admin.subservice-details.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row px-5">

                                @if ($data->is_definition)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Definition of {{ $data->name }}</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="definition_title" class="form-label">Title</label>
                                                    <input name="definition_title" id="title"
                                                        class="form-control @error('definition_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} definition"
                                                        value="{{ old('definition_title', $data->SubServiceDetails->definition_title ?? '') }}">
                                                    @error('definition_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="definition_sub_title" class="form-label">Sub Title</label>
                                                    <input name="definition_sub_title" id="title"
                                                        class="form-control @error('definition_sub_title') is-invalid @enderror"
                                                        placeholder="Enter sub title"
                                                        value="{{ old('definition_sub_title', $data->SubServiceDetails->definition_sub_title ?? '') }}">
                                                    @error('definition_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="definition_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="definition_description" id="definition_description"
                                                        class="form-control @error('definition_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('definition_description', $data->SubServiceDetails->definition_description ?? '') }}</textarea>
                                                    @error('definition_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="definition_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('definition_image') is-invalid @enderror"
                                                            name="definition_image" id="definition_image"
                                                            data-default-file="@isset($data->SubServiceDetails->definition_image){{ asset($data->SubServiceDetails->definition_image) }}@endisset" />
                                                    </div>
                                                    @error('definition_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($data->is_benefits)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title d-flex justify-content-between"><span>Benefits of
                                                {{ $data->name }}</span> <span class="btn btn-primary btn-sm"
                                                id="addBenefits">Add +</span> </h5>
                                        <div class="card-body p-2" id="benefitsSection">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="benefits_title" class="form-label">Title</label>
                                                    <input name="benefits_title" id="title"
                                                        class="form-control @error('benefits_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} benefits title"
                                                        value="{{ old('benefits_title', $data->SubServiceDetails->benefits_title ?? '') }}">
                                                    @error('benefits_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="benefits_sub_title" class="form-label">Sub Title</label>
                                                    <input name="benefits_sub_title" id="benefits_sub_title"
                                                        class="form-control @error('benefits_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('benefits_sub_title', $data->SubServiceDetails->benefits_sub_title ?? '') }}">
                                                    @error('benefits_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="benefits_description" class="form-label">Description</label>
                                                    <textarea name="benefits_description" id="benefits_description"
                                                        class="form-control @error('benefits_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('benefits_description', $data->SubServiceDetails->benefits_description ?? '') }}</textarea>
                                                    @error('benefits_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="benefits_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('benefits_image') is-invalid @enderror"
                                                            name="benefits_image" id="benefits_image"
                                                            data-default-file="@isset($data->SubServiceDetails->benefits_image){{ asset($data->SubServiceDetails->benefits_image) }}@endisset" />
                                                    </div>
                                                    @error('benefits_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($data->subServiceBenefits->isNotEmpty())
                                        <div class="row border-1 p-4 rounded mt-4">
                                            @foreach ($data->subServiceBenefits as $benefit)
                                                <div class="col-lg-6">
                                                    <div class="card-body border singel-service-feature mt-3">

                                                        <a href="{{ route('admin.subservice-details.delete-benefit', $benefit->id) }}"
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
                                                        <a href="{{ route('admin.subservice-details.edit-benefit', $benefit->id) }}"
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

                                                            <div class="row">
                                                                @if ($benefit->benefit_title)
                                                                    <div class="col-lg-6">
                                                                        <strong class="d-block mb-2">Benefit
                                                                            Title:</strong>
                                                                        <span for="feature_title"
                                                                            class="form-label mb-3">{{ $benefit->benefit_title ?? 'N/A' }}</span>
                                                                    </div>
                                                                @endif
                                                                @if ($benefit->benefit_sub_title)
                                                                    <div class="col-lg-6">
                                                                        <strong class="d-block mb-2">Benefit sub
                                                                            Title:</strong>
                                                                        <span for="feature_title"
                                                                            class="form-label mb-3">{{ $benefit->benefit_sub_title ?? 'N/A' }}</span>
                                                                    </div>
                                                                @endif
                                                                @if ($benefit->benefit_icon)
                                                                    <div class="col-lg-6">
                                                                        <strong class="d-block mb-2">Benefit
                                                                            image:</strong>
                                                                        @if ($benefit->benefit_icon)
                                                                            <img src="{{ asset($benefit->benefit_icon) }}"
                                                                                style="width: 50px; height: 50px;"
                                                                                alt="">
                                                                        @else
                                                                            N/A
                                                                        @endif
                                                                    </div>
                                                                @endif
                                                                @if ($benefit->benefit_description)
                                                                    <div class="col-lg-12 mt-4">
                                                                        <strong class="d-block mb-2">Benefit
                                                                            Description:</strong> <span for="feature_title"
                                                                            class="form-label mb-3">{{ $benefit->benefit_description ?? 'N/A' }}</span>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @endif

                                @if ($data->is_faq)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title d-flex justify-content-between"> <span> FAQ of
                                                {{ $data->name }} </span> <span class="btn btn-primary btn-sm"
                                                id="addFaq">Add +</span> </h5>
                                        <div class="card-body p-2" id="faqSection">
                                            <div class="row border p-4 rounded faqs">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="question" class="form-label">Question</label>
                                                    <input name="question[]" id="question"
                                                        class="form-control @error('question') is-invalid @enderror"
                                                        placeholder="Enter Question" value="{{ old('question') }}">
                                                    @error('question')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-12 mt-4">
                                                    <label for="answer" class="form-label">Answer</label>
                                                    <textarea name="answer[]" id="answer" class="form-control @error('answer') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="2"> {{ old('answer') }}</textarea>
                                                    @error('answer')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        @if ($data->serviceFaqs->isNotEmpty())
                                            <div class="row border-1 p-4 rounded mt-4">
                                                @foreach ($data->serviceFaqs as $faq)
                                                    <div class="col-lg-6">
                                                        <div class="card-body border singel-service-feature mt-3">

                                                            <a href="{{ route('admin.subservice-details.delete-service-faq', $faq->id) }}"
                                                                class="border-0 bg-transparent btn-sm float-end">

                                                                <svg xmlns="http://www.w3.org/2000/svg" width="20"
                                                                    height="20" viewBox="0 0 24 24" fill="none"
                                                                    stroke="#dc3545" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="M4 7l16 0" />
                                                                    <path d="M10 11l0 6" />
                                                                    <path d="M14 11l0 6" />
                                                                    <path
                                                                        d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                </svg>
                                                            </a>
                                                            <a href="{{ route('admin.subservice-details.edit-service-faq', $faq->id) }}"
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
                                                                <h4>Question:</h4>
                                                                <h6 for="feature_title" class="form-label mb-3">
                                                                    {{ $faq->question }}</h6>

                                                                <h4>Answer: </h4>
                                                                <p>{{ $faq->answer }}</p>
                                                            </div>

                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                @if ($data->is_process)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">Process of {{ $data->name }}</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="process_title" class="form-label">Title</label>
                                                    <input name="process_title" id="title"
                                                        class="form-control @error('process_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} process title"
                                                        value="{{ old('process_title', $data->SubServiceDetails->process_title ?? '') }}">
                                                    @error('process_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="process_sub_title" class="form-label">Sub Title</label>
                                                    <input name="process_sub_title" id="process_sub_title"
                                                        class="form-control @error('process_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('process_sub_title', $data->SubServiceDetails->process_sub_title ?? '') }}">
                                                    @error('process_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="process_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="process_description" id="process_description"
                                                        class="form-control @error('process_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('process_description', $data->SubServiceDetails->process_description ?? '') }}</textarea>
                                                    @error('process_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="process_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('process_image') is-invalid @enderror"
                                                            name="process_image" id="process_image"
                                                            data-default-file="@isset($data->SubServiceDetails->process_image){{ asset($data->SubServiceDetails->process_image) }}@endisset" />
                                                    </div>
                                                    @error('process_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_how_works)
                                    {{-- {{ dd($data) }} --}}
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title">How works of {{ $data->name }}</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="how_works_title" class="form-label">Title</label>
                                                    <input name="how_works_title" id="title"
                                                        class="form-control @error('how_works_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} how_works title"
                                                        value="{{ old('how_works_title', $data->SubServiceDetails->how_works_title ?? '') }}">
                                                    @error('how_works_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="how_works_sub_title" class="form-label">Sub Title</label>
                                                    <input name="how_works_sub_title" id="how_works_sub_title"
                                                        class="form-control @error('how_works_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('how_works_sub_title', $data->SubServiceDetails->how_works_sub_title ?? '') }}">
                                                    @error('how_works_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="how_works_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="how_works_description" id="how_works_description"
                                                        class="form-control @error('how_works_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('how_works_description', $data->SubServiceDetails->how_works_description ?? '') }}</textarea>
                                                    @error('how_works_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="how_works_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('how_works_image') is-invalid @enderror"
                                                            name="how_works_image" id="how_works_image"
                                                            data-default-file="@isset($data->SubServiceDetails->how_works_image){{ asset($data->SubServiceDetails->how_works_image) }}@endisset" />
                                                    </div>
                                                    @error('how_works_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_candidate)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title d-flex justify-content-between"><span>Candidates of
                                                {{ $data->name }}</span><span class="btn btn-primary btn-sm"
                                                id="addCandidate">Add + </span> </h5>
                                        <div class="card-body p-2" id="candidatesSection">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="candidate_title" class="form-label">Title</label>
                                                    <input name="candidate_title" id="title"
                                                        class="form-control @error('candidate_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} candidate title"
                                                        value="{{ old('candidate_title', $data->SubServiceDetails->candidate_title ?? '') }}">
                                                    @error('candidate_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="candidate_sub_title" class="form-label">Sub Title</label>
                                                    <input name="candidate_sub_title" id="candidate_sub_title"
                                                        class="form-control @error('candidate_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('candidate_sub_title', $data->SubServiceDetails->candidate_sub_title ?? '') }}">
                                                    @error('candidate_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="candidate_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="candidate_description" id="candidate_description"
                                                        class="form-control @error('candidate_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('candidate_description', $data->SubServiceDetails->candidate_description ?? '') }}</textarea>
                                                    @error('candidate_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="candidate_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('candidate_image') is-invalid @enderror"
                                                            name="candidate_image" id="candidate_image"
                                                            data-default-file="@isset($data->SubServiceDetails->candidate_image){{ asset($data->SubServiceDetails->candidate_image) }}@endisset" />
                                                    </div>
                                                    @error('candidate_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        @if ($data->subServiceCandidates->isNotEmpty())
                                            <div class="row border-1 p-4 rounded mt-4">
                                                @foreach ($data->subServiceCandidates as $candidate)
                                                    <div class="col-lg-4">
                                                        <div class="card-body border single-service-feature mt-3">
                                                            <div class="d-flex justify-content-end gap-2">
                                                                <a href="{{ route('admin.subservice-details.delete-candidate', $candidate->id) }}"
                                                                    class="border-0 bg-transparent btn-sm float-end"> <svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="20"
                                                                        height="20" viewBox="0 0 24 24" fill="none"
                                                                        stroke="#dc3545" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="M4 7l16 0" />
                                                                        <path d="M10 11l0 6" />
                                                                        <path d="M14 11l0 6" />
                                                                        <path
                                                                            d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                        <path
                                                                            d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                    </svg> </a> <a
                                                                    href="{{ route('admin.subservice-details.edit-candidate', $candidate->id) }}"
                                                                    class="border-0 bg-transparent btn-sm float-end"> <svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="20"
                                                                        height="20" viewBox="0 0 24 24" fill="none"
                                                                        stroke="#dc3545" stroke-width="2.25"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path
                                                                            d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                                        <path
                                                                            d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                                        <path d="M16 5l3 3" />
                                                                    </svg> </a>
                                                            </div>
                                                            <div class="">
                                                                <strong class="d-block">Candidate name:</strong>
                                                                <span>{{ $candidate->candidate_name ?? 'N/A' }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                @if ($data->is_procedure)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title d-flex justify-content-between"> <span>{{ $data->name }}
                                                procedure</span> <span class="btn btn-primary btn-sm" id="addProcedure">
                                                Add +</span> </h5>
                                        <div class="card-body p-2" id="procedureSection">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="procedure_title" class="form-label">Title</label>
                                                    <input name="procedure_title" id="procedure_title"
                                                        class="form-control @error('procedure_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} candidate title"
                                                        value="{{ old('procedure_title', $data->SubServiceDetails->procedure_title ?? '') }}">
                                                    @error('procedure_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="procedure_sub_title" class="form-label">Sub Title</label>
                                                    <input name="procedure_sub_title" id="procedure_sub_title"
                                                        class="form-control @error('procedure_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('procedure_sub_title', $data->SubServiceDetails->procedure_sub_title ?? '') }}">
                                                    @error('procedure_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="procedure_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="procedure_description" id="procedure_description"
                                                        class="form-control @error('procedure_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('procedure_description', $data->SubServiceDetails->procedure_description ?? '') }}</textarea>
                                                    @error('procedure_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="procedure_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('procedure_image') is-invalid @enderror"
                                                            name="procedure_image" id="procedure_image"
                                                            data-default-file="@isset($data->SubServiceDetails->procedure_image){{ asset($data->SubServiceDetails->procedure_image) }}@endisset" />
                                                    </div>
                                                    @error('procedure_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        @if ($data->subServiceProcedures->isNotEmpty())
                                            <div class="row border-1 p-4 rounded mt-1">
                                                @foreach ($data->subServiceProcedures as $procedure)
                                                    <div class="col-lg-4">
                                                        <div class="card-body border single-service-feature mt-3">
                                                            <div class="d-flex justify-content-end gap-2">
                                                                <a href="{{ route('admin.subservice-details.edit-procedure', $procedure->id) }}"
                                                                    class="border-0 bg-transparent btn-sm float-end"> <svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="20"
                                                                        height="20" viewBox="0 0 24 24" fill="none"
                                                                        stroke="#dc3545" stroke-width="2.25"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path
                                                                            d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                                        <path
                                                                            d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                                        <path d="M16 5l3 3" />
                                                                    </svg> </a>
                                                                <a href="{{ route('admin.subservice-details.delete-procedure', $procedure->id) }}"
                                                                    class="border-0 bg-transparent btn-sm float-end"> <svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="20"
                                                                        height="20" viewBox="0 0 24 24" fill="none"
                                                                        stroke="#dc3545" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="M4 7l16 0" />
                                                                        <path d="M10 11l0 6" />
                                                                        <path d="M14 11l0 6" />
                                                                        <path
                                                                            d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                        <path
                                                                            d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                    </svg> </a>
                                                            </div>
                                                            @if ($procedure->procedure_name)
                                                                <div class="">
                                                                    <strong class="d-block">Procedure name:</strong>
                                                                    <span>{{ $procedure->procedure_name ?? 'N/A' }}</span>
                                                                </div>
                                                            @endif
                                                            @if ($procedure->procedure_description)
                                                                <div class="mt-3">
                                                                    <strong class="d-block">Procedure description:</strong>
                                                                    <span>{{ $procedure->procedure_description ?? 'N/A' }}</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                @if ($data->is_result)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title d-flex justify-content-between"> <span>Result of
                                                {{ $data->name }} </span> <span class="btn btn-primary btn-sm"
                                                id="addResult">Add +</span></h5>
                                        <div class="card-body p-2" id="resultSection">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="result_title" class="form-label">Title</label>
                                                    <input name="result_title" id="result_title"
                                                        class="form-control @error('result_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} result title"
                                                        value="{{ old('result_title', $data->SubServiceDetails->result_title ?? '') }}">
                                                    @error('result_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="result_sub_title" class="form-label">Sub Title</label>
                                                    <input name="result_sub_title" id="result_sub_title"
                                                        class="form-control @error('result_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('result_sub_title', $data->SubServiceDetails->result_sub_title ?? '') }}">
                                                    @error('result_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="result_description" class="form-label">Description</label>
                                                    <textarea name="result_description" id="result_description"
                                                        class="form-control @error('result_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('result_description', $data->SubServiceDetails->result_description ?? '') }}</textarea>
                                                    @error('result_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="result_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('result_image') is-invalid @enderror"
                                                            name="result_image" id="result_image"
                                                            data-default-file="@isset($data->SubServiceDetails->result_image){{ asset($data->SubServiceDetails->result_image) }}@endisset" />
                                                    </div>
                                                    @error('result_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        @if ($data->subServiceResults->isNotEmpty())
                                            <div class="row border-1 p-4 rounded mt-1">
                                                @foreach ($data->subServiceResults as $result)
                                                    <div class="col-lg-4">
                                                        <div class="card-body border single-service-feature mt-3">
                                                            <div class="d-flex justify-content-end gap-2">
                                                                <a href="{{ route('admin.subservice-details.edit-result', $result->id) }}"
                                                                    class="border-0 bg-transparent btn-sm float-end"> <svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="20"
                                                                        height="20" viewBox="0 0 24 24" fill="none"
                                                                        stroke="#dc3545" stroke-width="2.25"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path
                                                                            d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                                        <path
                                                                            d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                                        <path d="M16 5l3 3" />
                                                                    </svg> </a>
                                                                <a href="{{ route('admin.subservice-details.delete-result', $result->id) }}"
                                                                    class="border-0 bg-transparent btn-sm float-end"> <svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="20"
                                                                        height="20" viewBox="0 0 24 24" fill="none"
                                                                        stroke="#dc3545" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="M4 7l16 0" />
                                                                        <path d="M10 11l0 6" />
                                                                        <path d="M14 11l0 6" />
                                                                        <path
                                                                            d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                        <path
                                                                            d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                    </svg> </a>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-12">
                                                                    <strong>Result name:</strong>
                                                                    <span>{{ $result->result_name ?? 'N/A' }}</span>
                                                                </div>
                                                                <div class="col-lg-12">
                                                                    <strong>Result description:</strong>
                                                                    <span>{{ $result->result_description ?? 'N/A' }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                @if ($data->is_consultation)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title"> {{ $data->name }} Consultation</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="consultation_title" class="form-label">Title</label>
                                                    <input name="consultation_title" id="consultation_title"
                                                        class="form-control @error('consultation_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} consultation title"
                                                        value="{{ old('consultation_title', $data->SubServiceDetails->consultation_title ?? '') }}">
                                                    @error('consultation_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-12 mt-4">
                                                    <label for="consultation_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="consultation_description" id="consultation_description"
                                                        class="form-control @error('consultation_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('consultation_description', $data->SubServiceDetails->consultation_description ?? '') }}</textarea>
                                                    @error('consultation_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_option)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title d-flex justify-content-between"><span>Options of
                                                {{ $data->name }}</span> <span class="btn btn-primary btn-sm"
                                                id="addOption">Add +</span></h5>
                                        <div class="card-body p-2" id="optionSection">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="option_title" class="form-label">Title</label>
                                                    <input name="option_title" id="option_title"
                                                        class="form-control @error('option_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} result title"
                                                        value="{{ old('option_title', $data->SubServiceDetails->option_title ?? '') }}">
                                                    @error('option_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="option_sub_title" class="form-label">Sub Title</label>
                                                    <input name="option_sub_title" id="option_sub_title"
                                                        class="form-control @error('option_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('option_sub_title', $data->SubServiceDetails->option_sub_title ?? '') }}">
                                                    @error('option_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-12 mt-4">
                                                    <label for="option_description" class="form-label">Description</label>
                                                    <textarea name="option_description" id="option_description"
                                                        class="form-control @error('option_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('option_description', $data->SubServiceDetails->option_description ?? '') }}</textarea>
                                                    @error('option_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        {{-- {{ $data->subServiceOptions }} --}}
                                        @if ($data->subServiceOptions->isNotEmpty())
                                            <div class="row border-1 p-4 rounded mt-1">
                                                @foreach ($data->subserviceOptions as $option)
                                                    <div class="col-lg-6">
                                                        <div class="card-body border single-service-feature mt-3">
                                                            <div class="d-flex justify-content-end gap-2">
                                                                <a href="{{ route('admin.subservice-details.edit-option', $option->id) }}"
                                                                    class="border-0 bg-transparent btn-sm float-end"> <svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="20"
                                                                        height="20" viewBox="0 0 24 24" fill="none"
                                                                        stroke="#dc3545" stroke-width="2.25"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path
                                                                            d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                                        <path
                                                                            d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                                        <path d="M16 5l3 3" />
                                                                    </svg> </a>
                                                                <a href="{{ route('admin.subservice-details.delete-option', $option->id) }}"
                                                                    class="border-0 bg-transparent btn-sm float-end"> <svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="20"
                                                                        height="20" viewBox="0 0 24 24" fill="none"
                                                                        stroke="#dc3545" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="M4 7l16 0" />
                                                                        <path d="M10 11l0 6" />
                                                                        <path d="M14 11l0 6" />
                                                                        <path
                                                                            d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                        <path
                                                                            d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                    </svg> </a>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-12">
                                                                    <strong class="d-block">Option name:</strong>
                                                                    <span>{{ $option->option_name ?? 'N/A' }}</span>
                                                                </div>
                                                                <div class="col-lg-12 mt-3">
                                                                    <strong class="d-block">Option description:</strong>
                                                                    <span
                                                                        style="text-align: justify;">{{ $option->option_description ?? 'N/A' }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                @if ($data->is_after_before)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title"> {{ $data->name }} After and before</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="after_before_title" class="form-label">Title</label>
                                                    <input name="after_before_title" id="after_before_title"
                                                        class="form-control @error('after_before_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} result title"
                                                        value="{{ old('after_before_title', $data->SubServiceDetails->after_before_title ?? '') }}">
                                                    @error('after_before_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="after_before_sub_title" class="form-label">Sub
                                                        Title</label>
                                                    <input name="after_before_sub_title" id="after_before_sub_title"
                                                        class="form-control @error('after_before_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('after_before_sub_title', $data->SubServiceDetails->after_before_sub_title ?? '') }}">
                                                    @error('after_before_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-4 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="after_before_image_1">After Before Image one</label>
                                                        <input type="file"
                                                            class="dropify @error('after_before_image_1') is-invalid @enderror"
                                                            name="after_before_image_1" id="after_before_image"
                                                            data-default-file="@isset($data->SubServiceDetails->after_before_image_1){{ asset($data->SubServiceDetails->after_before_image_1) }}@endisset" />
                                                    </div>
                                                    @error('after_before_image_1')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-4 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="after_before_image_2">After Before Image two</label>
                                                        <input type="file"
                                                            class="dropify @error('after_before_image_2') is-invalid @enderror"
                                                            name="after_before_image_2" id="after_before_image_2"
                                                            data-default-file="@isset($data->SubServiceDetails->after_before_image_2){{ asset($data->SubServiceDetails->after_before_image_2) }}@endisset" />
                                                    </div>
                                                    @error('after_before_image_2')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-4 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="after_before_image_3">After Before Image three</label>
                                                        <input type="file"
                                                            class="dropify @error('after_before_image_3') is-invalid @enderror"
                                                            name="after_before_image_3" id="after_before_image_3"
                                                            data-default-file="@isset($data->SubServiceDetails->after_before_image_3){{ asset($data->SubServiceDetails->after_before_image_3) }}@endisset" />
                                                    </div>
                                                    @error('after_before_image_3')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($data->is_recovery)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title"> {{ $data->name }} Recovery</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="recovery_title" class="form-label">Title</label>
                                                    <input name="recovery_title" id="recovery_title"
                                                        class="form-control @error('recovery_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} result title"
                                                        value="{{ old('recovery_title', $data->SubServiceDetails->recovery_title ?? '') }}">
                                                    @error('recovery_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="recovery_sub_title" class="form-label">Sub Title</label>
                                                    <input name="recovery_sub_title" id="recovery_sub_title"
                                                        class="form-control @error('recovery_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('recovery_sub_title', $data->SubServiceDetails->recovery_sub_title ?? '') }}">
                                                    @error('recovery_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-12 mt-4">
                                                    <label for="recovery_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="recovery_description" id="recovery_description"
                                                        class="form-control @error('recovery_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('recovery_description', $data->SubServiceDetails->recovery_description ?? '') }}</textarea>
                                                    @error('recovery_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                {{-- <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="recovery_image">Image</label>
                                                        <input type="file" class="dropify @error('recovery_image') is-invalid @enderror" name="recovery_image"
                                                            id="recovery_image"
                                                            data-default-file="@isset($data->SubServiceDetails->recovery_image){{ asset($data->SubServiceDetails->recovery_image) }}@endisset" />
                                                    </div>
                                                    @error('recovery_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div> --}}
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($data->is_choose)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title"> Why you choose us about {{ $data->name }}</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="choose_title" class="form-label">Title</label>
                                                    <input name="choose_title" id="choose_title"
                                                        class="form-control @error('choose_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} result title"
                                                        value="{{ old('choose_title', $data->SubServiceDetails->choose_title ?? '') }}">
                                                    @error('choose_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="choose_sub_title" class="form-label">Sub Title</label>
                                                    <input name="choose_sub_title" id="choose_sub_title"
                                                        class="form-control @error('choose_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('choose_sub_title', $data->SubServiceDetails->choose_sub_title ?? '') }}">
                                                    @error('choose_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="choose_description" class="form-label">Description</label>
                                                    <textarea name="choose_description" id="choose_description"
                                                        class="form-control @error('choose_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('choose_description', $data->SubServiceDetails->choose_description ?? '') }}</textarea>
                                                    @error('choose_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="choose_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('choose_image') is-invalid @enderror"
                                                            name="choose_image" id="choose_image"
                                                            data-default-file="@isset($data->SubServiceDetails->choose_image){{ asset($data->SubServiceDetails->choose_image) }}@endisset" />
                                                    </div>
                                                    @error('choose_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($data->is_treatment)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title d-flex justify-content-between"> <span>{{ $data->name }}
                                                Treatment</span> <span class="btn btn-primary btn-sm"
                                                id="addTreatment">Add +</span> </h5>
                                        <div class="card-body p-2" id="treatmentSection">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="treatment_title" class="form-label">Title</label>
                                                    <input name="treatment_title" id="treatment_title"
                                                        class="form-control @error('treatment_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} result title"
                                                        value="{{ old('treatment_title', $data->SubServiceDetails->treatment_title ?? '') }}">
                                                    @error('treatment_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="treatment_sub_title" class="form-label">Sub Title</label>
                                                    <input name="treatment_sub_title" id="treatment_sub_title"
                                                        class="form-control @error('treatment_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('treatment_sub_title', $data->SubServiceDetails->treatment_sub_title ?? '') }}">
                                                    @error('treatment_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="treatment_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="treatment_description" id="treatment_description"
                                                        class="form-control @error('treatment_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('treatment_description', $data->SubServiceDetails->treatment_description ?? '') }}</textarea>
                                                    @error('treatment_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="treatment_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('treatment_image') is-invalid @enderror"
                                                            name="treatment_image" id="treatment_image"
                                                            data-default-file="@isset($data->SubServiceDetails->treatment_image){{ asset($data->SubServiceDetails->treatment_image) }}@endisset" />
                                                    </div>
                                                    @error('treatment_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        @if ($data->subServiceTreatments->isNotEmpty())
                                            <div class="row border-1 p-4 rounded mt-1">
                                                @foreach ($data->subServiceTreatments as $treatment)
                                                    <div class="col-lg-4">
                                                        <div class="card-body border single-service-feature mt-3">
                                                            <div class="d-flex justify-content-end gap-2">
                                                                <a href="{{ route('admin.subservice-details.edit-treatment', $treatment->id) }}"
                                                                    class="border-0 bg-transparent btn-sm float-end"> <svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="20"
                                                                        height="20" viewBox="0 0 24 24" fill="none"
                                                                        stroke="#dc3545" stroke-width="2.25"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path
                                                                            d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                                        <path
                                                                            d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                                        <path d="M16 5l3 3" />
                                                                    </svg> </a>
                                                                <a href="{{ route('admin.subservice-details.delete-treatment', $treatment->id) }}"
                                                                    class="border-0 bg-transparent btn-sm float-end"> <svg
                                                                        xmlns="http://www.w3.org/2000/svg" width="20"
                                                                        height="20" viewBox="0 0 24 24" fill="none"
                                                                        stroke="#dc3545" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="M4 7l16 0" />
                                                                        <path d="M10 11l0 6" />
                                                                        <path d="M14 11l0 6" />
                                                                        <path
                                                                            d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                        <path
                                                                            d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                    </svg> </a>
                                                            </div>
                                                            {{-- {{ $treatment }} --}}
                                                            <div class="row">
                                                                <div class="col-lg-12">
                                                                    @if ($treatment->treatment_name)
                                                                        <div>
                                                                            <strong>Treatment area name:</strong>
                                                                            <span
                                                                                class="d-block">{{ $treatment->treatment_name ?? 'N/A' }}
                                                                            </span>
                                                                        </div>
                                                                    @endif
                                                                    @if ($treatment->treatment_description)
                                                                        <div>
                                                                            <strong>Treatment Description:</strong>
                                                                            <span
                                                                                class="d-block">{{ $treatment->treatment_description ?? 'N/A' }}
                                                                            </span>
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                @if ($data->is_difference)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title"> {{ $data->name }} difference</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="difference_title" class="form-label">Title</label>
                                                    <input name="difference_title" id="difference_title"
                                                        class="form-control @error('difference_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }}  title"
                                                        value="{{ old('difference_title', $data->SubServiceDetails->difference_title ?? '') }}">
                                                    @error('difference_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="difference_sub_title" class="form-label">Sub Title</label>
                                                    <input name="difference_sub_title" id="difference_sub_title"
                                                        class="form-control @error('difference_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('difference_sub_title', $data->SubServiceDetails->difference_sub_title ?? '') }}">
                                                    @error('difference_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="difference_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="difference_description" id="difference_description"
                                                        class="form-control @error('difference_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('difference_description', $data->SubServiceDetails->difference_description ?? '') }}</textarea>
                                                    @error('difference_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="difference_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('difference_image') is-invalid @enderror"
                                                            name="difference_image" id="difference_image"
                                                            data-default-file="@isset($data->SubServiceDetails->difference_image){{ asset($data->SubServiceDetails->difference_image) }}@endisset" />
                                                    </div>
                                                    @error('difference_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_versa)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title"> {{ $data->name }} Versa</h5>
                                        <div class="card-body p-2">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="versa_title" class="form-label">Title</label>
                                                    <input name="versa_title" id="versa_title"
                                                        class="form-control @error('versa_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }}  title"
                                                        value="{{ old('versa_title', $data->SubServiceDetails->versa_title ?? '') }}">
                                                    @error('versa_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="versa_sub_title" class="form-label">Sub Title</label>
                                                    <input name="versa_sub_title" id="versa_sub_title"
                                                        class="form-control @error('versa_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('versa_sub_title', $data->SubServiceDetails->versa_sub_title ?? '') }}">
                                                    @error('versa_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-12 mt-4">
                                                    <label for="versa_description" class="form-label">Description</label>
                                                    <textarea name="versa_description" id="versa_description"
                                                        class="form-control @error('versa_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('versa_description', $data->SubServiceDetails->versa_description ?? '') }}</textarea>
                                                    @error('versa_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_technology)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title d-flex justify-content-between"> <span>Technology of
                                                {{ $data->name }}</span> <span class="btn btn-primary btn-sm"
                                                id="addTechnology">Add +</span></h5>
                                        <div class="card-body p-2" id="technologySection">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="technology_title" class="form-label">Title</label>
                                                    <input name="technology_title" id="technology_title"
                                                        class="form-control @error('technology_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }}  title"
                                                        value="{{ old('technology_title', $data->SubServiceDetails->technology_title ?? '') }}">
                                                    @error('technology_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="technology_sub_title" class="form-label">Sub Title</label>
                                                    <input name="technology_sub_title" id="technology_sub_title"
                                                        class="form-control @error('technology_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('technology_sub_title', $data->SubServiceDetails->technology_sub_title ?? '') }}">
                                                    @error('technology_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="technology_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="technology_description" id="technology_description"
                                                        class="form-control @error('technology_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('technology_description', $data->SubServiceDetails->technology_description ?? '') }}</textarea>
                                                    @error('technology_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="technology_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('technology_image') is-invalid @enderror"
                                                            name="technology_image" id="technology_image"
                                                            data-default-file="@isset($data->SubServiceDetails->technology_image){{ asset($data->SubServiceDetails->technology_image) }}@endisset" />
                                                    </div>
                                                    @error('technology_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        @if ($data->subServiceTechnologies->isNotEmpty())
                                            <div class="row border-1 p-4 rounded mt-1">
                                                <div class="col-lg-12">
                                                    <div class="row">
                                                        @foreach ($data->subServiceTechnologies as $technology)
                                                            <div class="col-lg-6">
                                                                <div class="card-body border single-service-feature mt-3">
                                                                    <div class="d-flex justify-content-end gap-2">
                                                                        <a href="{{ route('admin.subservice-details.edit-technology', $technology->id) }}"
                                                                            class="border-0 bg-transparent btn-sm float-end">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="20" height="20"
                                                                                viewBox="0 0 24 24" fill="none"
                                                                                stroke="#dc3545" stroke-width="2.25"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round">
                                                                                <path
                                                                                    d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                                                <path
                                                                                    d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                                                <path d="M16 5l3 3" />
                                                                            </svg> </a>
                                                                        <a href="{{ route('admin.subservice-details.delete-technology', $technology->id) }}"
                                                                            class="border-0 bg-transparent btn-sm float-end">
                                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                                width="20" height="20"
                                                                                viewBox="0 0 24 24" fill="none"
                                                                                stroke="#dc3545" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round">
                                                                                <path d="M4 7l16 0" />
                                                                                <path d="M10 11l0 6" />
                                                                                <path d="M14 11l0 6" />
                                                                                <path
                                                                                    d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                                <path
                                                                                    d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                            </svg> </a>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-lg-12">
                                                                            <strong class="">Technology
                                                                                name:</strong>
                                                                            <span>{{ $technology->technology_name ?? 'N/A' }}</span>
                                                                        </div>

                                                                        <div class="col-lg-12 mt-2">
                                                                            <strong class="d-block"> Technology
                                                                                Description:</strong>
                                                                            <span>{{ $technology->technology_description ?? 'N/A' }}</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                @if ($data->is_testimonial)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title d-flex justify-content-between"> <span>Testimonial</span>
                                            <span class="btn btn-primary btn-sm" id="addTestimonial">Add +</span>
                                        </h5>
                                        <div class="card-body p-2" id="testimonialSection">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="testimonial_title" class="form-label">Title</label>
                                                    <input name="testimonial_title" id="testimonial_title"
                                                        class="form-control @error('testimonial_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }}  title"
                                                        value="{{ old('testimonial_title', $data->SubServiceDetails->testimonial_title ?? '') }}">
                                                    @error('testimonial_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="testimonial_sub_title" class="form-label">Sub
                                                        Title</label>
                                                    <input name="testimonial_sub_title" id="testimonial_sub_title"
                                                        class="form-control @error('testimonial_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('testimonial_sub_title', $data->SubServiceDetails->testimonial_sub_title ?? '') }}">
                                                    @error('testimonial_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                            </div>
                                        </div>

                                        @if ($data->subServiceTestimonials->isNotEmpty())
                                            <div class="row border-1 p-4 rounded mt-1">
                                                @foreach ($data->subServiceTestimonials as $testimonial)
                                                    <div class="col-lg-4">
                                                        <div class="card-body border single-service-feature mt-3">
                                                            <div class="d-flex justify-content-end gap-2">
                                                                <a href="{{ route('admin.subservice-details.edit-testimonial', $testimonial->id) }}"
                                                                    class="border-0 bg-transparent btn-sm float-end"> <svg
                                                                        xmlns="http://www.w3.org/2000/svg"
                                                                        width="20" height="20"
                                                                        viewBox="0 0 24 24" fill="none"
                                                                        stroke="#dc3545" stroke-width="2.25"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path
                                                                            d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                                        <path
                                                                            d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                                        <path d="M16 5l3 3" />
                                                                    </svg> </a>
                                                                <a href="{{ route('admin.subservice-details.delete-testimonial', $testimonial->id) }}"
                                                                    class="border-0 bg-transparent btn-sm float-end"> <svg
                                                                        xmlns="http://www.w3.org/2000/svg"
                                                                        width="20" height="20"
                                                                        viewBox="0 0 24 24" fill="none"
                                                                        stroke="#dc3545" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path d="M4 7l16 0" />
                                                                        <path d="M10 11l0 6" />
                                                                        <path d="M14 11l0 6" />
                                                                        <path
                                                                            d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                        <path
                                                                            d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                    </svg> </a>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-lg-6">
                                                                    <strong class="d-block">Customer name:</strong>
                                                                    <span>{{ $testimonial->customer_name ?? 'N/A' }}</span>
                                                                </div>
                                                                <div class="col-lg-6">
                                                                    <strong class="d-block">Service Name:</strong>
                                                                    <span>{{ $testimonial->service_name ?? 'N/A' }}</span>
                                                                </div>
                                                                <div class="col-lg-12 mt-5 px-4">
                                                                    <strong class="d-block text-justify"> Service
                                                                        Testimonial:</strong>
                                                                    <span>{{ $testimonial->testimonial ?? 'N/A' }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                @if ($data->is_others)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title"> <span>Other One</span>
                                        </h5>
                                        <div class="card-body p-2" id="testimonialSection">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="others_title" class="form-label">Title</label>
                                                    <input name="others_title" id="others_title"
                                                        class="form-control @error('others_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }}  title"
                                                        value="{{ old('others_title', $data->SubServiceDetails->others_title ?? '') }}">
                                                    @error('others_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="others_sub_title" class="form-label">Sub
                                                        Title</label>
                                                    <input name="others_sub_title" id="others_sub_title"
                                                        class="form-control @error('others_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('others_sub_title', $data->SubServiceDetails->others_sub_title ?? '') }}">
                                                    @error('others_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="others_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="others_description" id="others_description"
                                                        class="form-control @error('others_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('others_description', $data->SubServiceDetails->others_description ?? '') }}</textarea>
                                                    @error('others_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="others_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('others_image') is-invalid @enderror"
                                                            name="others_image" id="others_image"
                                                            data-default-file="@isset($data->SubServiceDetails->others_image){{ asset($data->SubServiceDetails->others_image) }}@endisset" />
                                                    </div>
                                                    @error('others_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($data->is_others2)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title"> <span>Other One</span>
                                        </h5>
                                        <div class="card-body p-2" id="testimonialSection">
                                            <div class="row">
                                                <div class="col-lg-6 mt-4">
                                                    <label for="others2_title" class="form-label">Title</label>
                                                    <input name="others2_title" id="others2_title"
                                                        class="form-control @error('others2_title') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }}  title"
                                                        value="{{ old('others2_title', $data->SubServiceDetails->others2_title ?? '') }}">
                                                    @error('others2_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-6 mt-4">
                                                    <label for="others2_sub_title" class="form-label">Sub
                                                        Title</label>
                                                    <input name="others2_sub_title" id="others2_sub_title"
                                                        class="form-control @error('others2_sub_title') is-invalid @enderror"
                                                        placeholder="Enter  sub title"
                                                        value="{{ old('others2_sub_title', $data->SubServiceDetails->others2_sub_title ?? '') }}">
                                                    @error('others2_sub_title')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <label for="others2_description"
                                                        class="form-label">Description</label>
                                                    <textarea name="others2_description" id="others2_description"
                                                        class="form-control @error('others2_description') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="8"> {{ old('others2_description', $data->SubServiceDetails->others2_description ?? '') }}</textarea>
                                                    @error('others2_description')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="others2_image">Image</label>
                                                        <input type="file"
                                                            class="dropify @error('others2_image') is-invalid @enderror"
                                                            name="others2_image" id="others2_image"
                                                            data-default-file="@isset($data->SubServiceDetails->others2_image){{ asset($data->SubServiceDetails->others2_image) }}@endisset" />
                                                    </div>
                                                    @error('others2_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif


                                @if ($data->is_type)
                                    <div class="col-lg-12 card shadow-sm py-5 mt-5">
                                        <h5 class="card-title d-flex justify-content-between"> <span> Types
                                                {{ $data->name }} </span> <span class="btn btn-primary btn-sm"
                                                id="addType">Add +</span> </h5>
                                        <div class="card-body p-2" id="typeSection">
                                            <div class="row border p-4 rounded types">
                                                <div class="col-lg-12 mt-4">
                                                    <label for="type_titles" class="form-label">Title</label>
                                                    <input name="type_titles[]" id="type_titles"
                                                        class="form-control @error('type_titles') is-invalid @enderror"
                                                        placeholder="Enter type title"
                                                        value="{{ old('type_titles') }}">
                                                    @error('type_titles')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-lg-12 mt-4">
                                                    <label for="type_descriptions"
                                                        class="form-label">Description</label>
                                                    <textarea name="type_descriptions[]" id="type_descriptions"
                                                        class="form-control @error('type_descriptions') is-invalid @enderror"
                                                        placeholder="Enter {{ $data->name }} description" rows="2"> {{ old('type_descriptions') }}</textarea>
                                                    @error('type_descriptions')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        @if ($data->subServiceTypes->isNotEmpty())
                                            <div class="row border-1 p-4 rounded mt-4">
                                                @foreach ($data->subServiceTypes as $type)
                                                    <div class="col-lg-6">
                                                        <div class="card-body border singel-service-feature mt-3">

                                                            <a href="{{ route('admin.subservice-details.delete-service-type', $type->id) }}"
                                                                class="border-0 bg-transparent btn-sm float-end">

                                                                <svg xmlns="http://www.w3.org/2000/svg" width="20"
                                                                    height="20" viewBox="0 0 24 24" fill="none"
                                                                    stroke="#dc3545" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round">
                                                                    <path d="M4 7l16 0" />
                                                                    <path d="M10 11l0 6" />
                                                                    <path d="M14 11l0 6" />
                                                                    <path
                                                                        d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                </svg>
                                                            </a>
                                                            <a href="{{ route('admin.subservice-details.edit-service-type', $type->id) }}"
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
                                                                <h4>Title:</h4>
                                                                <h6 for="feature_title" class="form-label mb-3">
                                                                    {{ $type->type_title }}</h6>

                                                                <h4>Description: </h4>
                                                                <p>{{ $type->type_description }}</p>
                                                            </div>

                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endif


                            </div>

                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.subservice-details.index') }}"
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
                        <div class="col-lg-12">
                            <label class="form-label">Title</label>
                            <textarea rows="4" name="procedure_descriptions[]"
                                class="form-control @error('procedure_descriptions') is-invalid @enderror"
                                placeholder="Enter {{ $data->name }} candidate"
                                ></textarea>
                            @error('procedure_descriptions')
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

                        <div class="col-lg-12 mt-4">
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
                            <label class="form-label">Descriptions</label>
                            <textarea name="benefit_descriptions[]"
                                class="form-control @error('benefit_descriptions.*') is-invalid @enderror"
                                placeholder="Enter {{ $data->name }} benefit title"
                                value="{{ old('benefit_descriptions.0') }}" rows="3"></textarea>
                            @error('benefit_descriptions.*')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                                                                        <div class="col-lg-6 mt-4">
                                                    <div class="input-style-1">
                                                        <label for="benefit_image">Image</label>
                                                        <input type="file"
                                                            class="dropify benefit_image @error('benefit_image') is-invalid @enderror"
                                                            name="benefit_image[]" id="benefit_image"
                                                            data-default-file="@isset($data->SubServiceDetails->benefit_image){{ asset($data->SubServiceDetails->benefit_image) }}@endisset" />
                                                            <img src="" class="preview-benefit-img mt-3" width="100px" height="100px">
                                                    </div>
                                                    @error('benefit_image')
                                                        <span class="text-danger" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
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

            $(document).on('click', '#addType', function() {

                let typeSection = $('#typeSection');
                let typesNewInput = `
                    <div class="row border p-4 rounded types mt-4" >
                        <div class="col-lg-12 mt-4">
                            <label for="question" class="form-label d-flex justify-content-between">
                                <span>Title</span>
                                <span class="typeRemove">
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
                            <input name="type_titles[]" id="type_titles" class="form-control @error('type_titles') is-invalid @enderror"
                            placeholder="Enter type titles" value="{{ old('type_titles') }}">
                            @error('type_titles')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="col-lg-12 mt-4">
                            <label for="type_descriptions" class="form-label">Description</label>
                            <textarea name="type_descriptions[]" id="type_descriptions" class="form-control @error('type_descriptions') is-invalid @enderror" placeholder="Enter {{ $data->name }} description" rows="2" > {{ old('type_descriptions') }}</textarea>
                            @error('type_descriptions')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                `;
                typeSection.append(typesNewInput);
            });

            $(document).on('click', '.faqRemove button', function() {
                $(this).closest('.faqs').remove();
            });
            $(document).on('click', '.typeRemove button', function() {
                $(this).closest('.types').remove();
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
