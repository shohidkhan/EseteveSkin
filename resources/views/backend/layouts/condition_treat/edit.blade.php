@extends('backend.app')
@section('title', 'Add condition treat')
@section('content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div class=" container-fluid  d-flex flex-stack flex-wrap flex-sm-nowrap">
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <h1 class="text-dark fw-bold my-1 fs-2">Dashboard</h1>
                <ul class="breadcrumb fw-semibold fs-base my-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary"> Home </a>
                    </li>
                    <li class="breadcrumb-item text-muted"> Add Condition Treat </li>
                </ul>
            </div>
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-body">
                        <h1 class="mb-4">Add Condition Treat</h1>
                        <form action="{{ route('admin.condition-treat.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="row">
                                <div class="mt-4 col-lg-5">
                                    {{-- Condition Treat Name --}}
                                    <div class="mt-4">
                                        <label for="condition_treat_name" class="form-label">Title</label>
                                        <input type="text" name="condition_treat_name" id="condition_treat_name"
                                            class="form-control @error('condition_treat_name') is-invalid @enderror"
                                            value="{{ old('condition_treat_name', $data->condition_treat_name) }}">
                                        @error('condition_treat_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    {{-- Condition Treat Description --}}
                                    <div class="mt-4">
                                        <label for="condition_treat_description" class="form-label">Description</label>
                                        <textarea name="condition_treat_description" id="condition_treat_description"
                                            class="form-control @error('condition_treat_description') is-invalid @enderror" placeholder="Enter Description">{{ old('condition_treat_description', $data->condition_treat_description) }}</textarea>
                                        @error('condition_treat_description')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Sub Condition Treats --}}
                                <div class="col-md-7">
                                    <div class="">
                                        <h2 class="mb-4">Add Sub condition treat
                                            <button type="button" class="btn btn-primary btn-sm mb-3 float-end"
                                                id="addMoreServiceFeature">Add Sub condition treat</button>
                                        </h2>

                                        <div id="appendServiceFeature">
                                            {{-- Always show the first input --}}
                                            <div class="mt-5 p-5 rounded border singel-service-feature">
                                                <div class="mt-4">
                                                    <label class="form-label">Sub condition treat Title</label>
                                                    <input type="text" name="names[]"
                                                        class="form-control @error('names.0') is-invalid @enderror"
                                                        placeholder="Enter sub condition treat title"
                                                        value="{{ old('names.0') }}">
                                                    @error('names.0')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="row shadow-sm py-3 rounded border border-1 mt-4">
                                                <div class="col-lg-12 mt-4">
                                                    <h3>Sub condition treats name</h3>
                                                </div>
                                                @foreach ($data->subConditionTreats as $subConditionTreat)
                                                    <div class="col-lg-6">
                                                        <div
                                                            class="card-body p-2 border rounded-2 rounded singel-service-feature mt-3">
                                                            <a href="{{ route('admin.condition-treat.delete-sub-condition-treat', $subConditionTreat->id) }}"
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
                                                            <a href="{{ route('admin.condition-treat.edit-sub-condition-treat', $subConditionTreat->id) }}"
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
                                                                    {{ $subConditionTreat->name }}
                                                                </h1>
                                                            </div>

                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>


                                            {{-- Repopulate old values if validation fails --}}
                                            @if (is_array(old('names')))
                                                @foreach (old('names') as $key => $oldValue)
                                                    @if ($key > 0)
                                                        <div class="mt-5 p-5 rounded border singel-service-feature">
                                                            <button type="button"
                                                                class="border-0 bg-transparent service-feature-remove btn-sm float-end">X</button>
                                                            <div class="mt-4">
                                                                <label class="form-label">Sub condition treat Title</label>
                                                                <input type="text" name="names[]"
                                                                    class="form-control @error('names.' . $key) is-invalid @enderror"
                                                                    placeholder="Enter sub condition treat title"
                                                                    value="{{ $oldValue }}">
                                                                @error('names.' . $key)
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
                                <a href="{{ route('admin.condition-treat.index') }}"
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
            $(document).on('click', '#addMoreServiceFeature', function() {
                let newInputGroup = `
                <div class="mt-5 p-5 rounded border singel-service-feature">
                    <button type="button" class="border-0 bg-transparent service-feature-remove btn-sm float-end">X</button>
                    <div class="mt-4">
                        <label class="form-label">Sub condition treat Title</label>
                        <input type="text" name="names[]" class="form-control" placeholder="Enter sub condition treat title">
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
