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
                        <form action="{{ route('admin.condition-treat.store') }}" method="POST"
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
                                            value="{{ old('condition_treat_name') }}">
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
                                            class="form-control @error('condition_treat_description') is-invalid @enderror" placeholder="Enter Description">{{ old('condition_treat_description') }}</textarea>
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
                                <a href="{{ route('admin.condition-treat.index') }}" class="btn btn-danger btn-lg">Back</a>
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
