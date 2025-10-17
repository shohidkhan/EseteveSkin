@extends('backend.app')
@section('title', 'Edit Sub Service configuration')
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

                    <li class="breadcrumb-item text-muted"> Edit Sub Service configuration </li>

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
                        <h1 class="mb-4">Edit Sub Service configuration</h1>
                        <form id="SubServiceForm" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="mt-4 col-lg-6">
                                    <label for="title" class="form-label">Title</label>
                                    <input id="title" class="form-control @error('title') is-invalid @enderror"
                                        placeholder="Enter blog title" value="{{ old('title', $data->title) }}">
                                    @error('title')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-6 mt-4">
                                    <label for="feature_title" class="form-label">Sub Services</label>
                                    <select name="sub_service_id"
                                        class="form-control @error('sub_service_id') is-invalid @enderror"
                                        id="SubserviceId">
                                        <option value="">Select Sub Services</option>
                                        @foreach ($data->SubServices as $subService)
                                            <option value="{{ $subService->id }}"
                                                {{ old('sub_service_id', $data->name) == $subService->id ? 'selected' : '' }}>
                                                {{ $subService->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="row mt-5">
                                    <div class="col-lg-6 mt-4">
                                        <label for="title" class="form-label">Sub service Title</label>
                                        <input name="title" id="SubServiceTitle"
                                            class="form-control @error('title') is-invalid @enderror"
                                            placeholder="Enter subservice title" value="{{ old('title') }}">
                                        @error('title')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-lg-6 mt-4">
                                        <label for="sub_title" class="form-label">Sub service Sub Title</label>
                                        <input name="sub_title" id="SubServiceSubTitle"
                                            class="form-control @error('sub_title') is-invalid @enderror"
                                            placeholder="Enter subservice sub title" value="{{ old('sub_title') }}">
                                        @error('sub_title')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-lg-6 mt-4">
                                        <label for="banner_text" class="form-label">Sub service Banner Description</label>
                                        <textarea name="banner_text" id="banner_text" class="form-control @error('banner_text') is-invalid @enderror"
                                            placeholder="Enter subservice sub banner description" value="{{ old('banner_text') }}" cols="30"
                                            id="text" rows="8">{{ old('banner_text') }}</textarea>
                                        @error('banner_text')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-lg-6 mt-4">
                                        <div class="input-style-1">
                                            <label for="banner_image">Image</label>
                                            <input type="file"
                                                class="dropify @error('banner_image') is-invalid @enderror"
                                                name="banner_image" id="banner_image"
                                                data-default-file="@isset($setting){{ asset($setting->image) }}@endisset" />
                                        </div>
                                        @error('banner_image')
                                            <span class="text-danger" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-lg-12 mt-4">
                                        <label for="description" class="form-label">Sub service description</label>
                                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                            placeholder="Enter subservice sub description" rows="8">{{ old('description') }}</textarea>
                                        @error('description')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="row mt-5" id="subserviceConfig">

                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" id="submit" value="Submit">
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

            $(document).on('click', '#submit', function(e) {
                // e.preventDefault();
                let SubserviceId = $('#SubserviceId');

                if (SubserviceId.val() == '') {
                    SubserviceId.addClass('is-invalid');
                    toastr.error('Please Select Sub Service');
                    // subConditionTreatId make border red like invalid-feedback
                    return false;
                }
                // $('#SubServiceForm').submit();
            })

            $(document).on('change', '#SubserviceId', function() {

                // console.log($(this).val());
                let id = $(this).val();
                let SubServiceForm = $('#SubServiceForm');
                let subserviceConfig = $('#subserviceConfig');
                let SubServiceSubTitle = $('#SubServiceSubTitle');
                let SubServiceTitle = $('#SubServiceTitle');
                let description = $('#description');
                let banner_image = $('#banner_image');
                let banner_text = $('#banner_text');
                // let newInputGroup = '';

                console.log(subserviceConfig);

                SubServiceForm.attr('action', "{{ route('admin.subservice.update', ':id') }}".replace(
                    ':id', id));


                let url = "{{ route('admin.subservice.subservice-config', ':id') }}";
                // console.log(url);
                $.ajax({
                    type: "GET",
                    url: url.replace(':id', id),
                    success: function(resp) {

                        console.log(resp);
                        // Reloade DataTable
                        $('#data-table').DataTable().ajax.reload();
                        if (resp) {
                            if (resp.banner_image) {
                                var drEvent = $('#banner_image').dropify();
                                drEvent = drEvent.data('dropify');
                                drEvent.resetPreview();
                                drEvent.clearElement();

                                // Build full URL for the image
                                let imageUrl = "{{ asset('') }}" + resp.banner_image;

                                $('#banner_image').attr('data-default-file', imageUrl);
                                drEvent.settings.defaultFile = imageUrl;
                                drEvent.destroy();
                                drEvent.init();
                            } else {
                                // If no image, clear Dropify
                                var drEvent = $('#banner_image').dropify();
                                drEvent = drEvent.data('dropify');
                                drEvent.resetPreview();
                                drEvent.clearElement();
                            }

                            SubServiceTitle.val(resp.title);
                            SubServiceSubTitle.val(resp.sub_title);
                            description.val(resp.description);
                            banner_text.val(resp.banner_text);
                            let newInputGroup = `
                                <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_definition" ${resp.is_definition == 1 ? 'checked' : ''} value="1" id="is_definition">
                                                <label class="form-check-label" for="is_definition">
                                                   Enable Definition
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_benefits == 1 ? 'checked' : ''} name="is_benefits" value="1" id="is_benefits">
                                                <label class="form-check-label" for="is_benefits">
                                                  Enable  Benefits
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_candidate == 1 ? 'checked' : ''} name="is_candidate" value="1" id="is_candidate">
                                                <label class="form-check-label" for="is_candidate">
                                                    Enable Candidate
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_procedure == 1 ? 'checked' : ''} name="is_procedure" value="1" id="is_procedure">
                                                <label class="form-check-label" for="is_procedure">
                                                   Enable Procedure
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_result == 1 ? 'checked' : ''} name="is_result" value="1" id="is_result">
                                                <label class="form-check-label" for="is_result">
                                                    Enable Result
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_faq == 1 ? 'checked' : ''} name="is_faq" value="1" id="is_faq">
                                                <label class="form-check-label" for="is_faq">
                                                   Enable FAQ
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_difference == 1 ? 'checked' : ''} name="is_difference" value="1" id="is_difference">
                                                <label class="form-check-label" for="is_difference">
                                                    Enable Difference
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_consultation == 1 ? 'checked' : ''} name="is_consultation" value="1" id="is_consultation">
                                                <label class="form-check-label" for="is_consultation">
                                                   Enable Consultation
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_option == 1 ? 'checked' : ''} name="is_option" value="1" id="is_option">
                                                <label class="form-check-label" for="is_option">
                                                   Enable Options
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_recovery == 1 ? 'checked' : ''} name="is_recovery" value="1" id="is_recovery">
                                                <label class="form-check-label" for="is_recovery">
                                                    Enable Recovery
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5 d-flex justify-content-start">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_after_before == 1 ? 'checked' : ''} name="is_after_before" value="1" id="is_after_before">
                                                <label class="form-check-label" for="is_after_before">
                                                   Enable After Before
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_choose == 1 ? 'checked' : ''} name="is_choose" value="1" id="is_choose">
                                                <label class="form-check-label" for="is_choose">
                                                    Enable Why choose
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_how_works == 1 ? 'checked' : ''} name="is_how_works" value="1" id="is_how_works">
                                                <label class="form-check-label" for="is_how_works">
                                                    Enable How it works
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_treatment == 1 ? 'checked' : ''} name="is_treatment" value="1" id="is_treatment">
                                                <label class="form-check-label" for="is_treatment">
                                                    Enable Treatment
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_technology == 1 ? 'checked' : ''} name="is_technology" value="1" id="is_technology">
                                                <label class="form-check-label" for="is_technology">
                                                   Enable Technology
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_process == 1 ? 'checked' : ''} name="is_process" value="1" id="is_process">
                                                <label class="form-check-label" for="is_process">
                                                    Enable Process
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_versa == 1 ? 'checked' : ''} name="is_versa" value="1" id="is_versa">
                                                <label class="form-check-label" for="is_versa">
                                                    Enabled Versa
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_testimonial == 1 ? 'checked' : ''} name="is_testimonial" value="1" id="is_testimonial">
                                                <label class="form-check-label" for="is_testimonial">
                                                    Enabled Testimonial
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_others == 1 ? 'checked' : ''} name="is_others" value="1" id="is_others">
                                                <label class="form-check-label" for="is_others">
                                                    Enabled Others
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_others2 == 1 ? 'checked' : ''} name="is_others2" value="1" id="is_others2">
                                                <label class="form-check-label" for="is_others2">
                                                    Enabled Others Two
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" ${resp.is_type == 1 ? 'checked' : ''} name="is_type" value="1" id="is_type">
                                                <label class="form-check-label" for="is_type">
                                                    Enabled Types
                                                </label>
                                            </div>
                                        </div>
                            `;

                            // console.log(newInputGroup);
                            $('#subserviceConfig').html(newInputGroup);
                        }
                    },
                    error: function(error) {
                        // location.reload();
                    }
                });
            });
            $(document).on('click', '.service-feature-remove', function() {
                $(this).parent().remove();
            })
        });
    </script>
@endpush
