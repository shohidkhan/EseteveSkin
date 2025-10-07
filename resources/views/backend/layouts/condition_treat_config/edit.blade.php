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
                        <form id="sunConditionTreatForm" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('POST')
                            <div class="row">
                                <div class="mt-4 col-lg-6">
                                    {{-- Condition Treat Name --}}
                                    <div class="mt-4">
                                        <label for="condition_treat_name" class="form-label">Condition Treat Name</label>
                                        <input type="text" id="condition_treat_name"
                                            class="form-control @error('condition_treat_name') is-invalid @enderror"
                                            value="{{ old('condition_treat_name', $data->condition_treat_name) }}">
                                        @error('condition_treat_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    {{-- Condition Treat Description --}}
                                </div>
                                <div class="mt-4 col-lg-6">
                                    {{-- Condition Treat Name --}}
                                    <div class="mt-4">
                                        <label for="condition_treat_name" class="form-label">Sub Condition Treats</label>
                                        <select name="sub_condition_treat_id" id="subConditionTreatId" class="form-control">
                                            <option value="">Select Sub Condition Treat</option>
                                            @foreach ($data->subConditionTreats as $subCondition)
                                                <option value="{{ $subCondition->id }}">{{ $subCondition->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    {{-- Condition Treat Description --}}
                                </div>
                                <div class="mt-4 col-lg-4">
                                    <label for="title" class="form-label">Sub Condition Treat Title</label>
                                    <input type="text" id="title" name="title" placeholder="Enter Title"
                                        class="form-control @error('title', $data->title) is-invalid @enderror">
                                    @error('title')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-8">
                                    <label for="banner_text" class="form-label">Sub Condition Treat banner
                                        description</label>
                                    <input type="text" id="banner_text" name="banner_text"
                                        placeholder="Enter banner text"
                                        class="form-control @error('banner_text', $data->banner_text) is-invalid @enderror">
                                    @error('banner_text')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="mt-4 col-lg-6">
                                    <label for="description" class="form-label">Sub Condition Treat description</label>
                                    <textarea type="text" id="description" name="description" placeholder="Enter description"
                                        class="form-control @error('description') is-invalid @enderror" rows="8">{{ old('description', $data->description) }}</textarea>
                                    @error('description')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-lg-6 mt-4">
                                    <div class="input-style-1">
                                        <label for="banner_image">Image</label>
                                        <input type="file" class="dropify @error('banner_image') is-invalid @enderror"
                                            name="banner_image" id="banner_image"
                                            data-default-file="@isset($data){{ asset($data->banner_image) }}@endisset" />
                                    </div>
                                    @error('banner_image')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                {{-- Sub Condition Treats --}}
                            </div>
                            <div class="row mt-5 p-3 mx-2 rounded border border-2 shadow-sm" id="subConditionTreatConfig">

                            </div>
                            <div class="mt-4">
                                <input type="submit" id="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.condition-treat-config.index') }}"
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
            $(document).on('click', '#submit', function(e) {

                let subConditionTreatId = $('#subConditionTreatId');

                if (subConditionTreatId.val() == '') {

                    subConditionTreatId.addClass('is-invalid');
                    toastr.error('Please Select Sub Condition Treat');
                    // subConditionTreatId make border red like invalid-feedback

                    return false;
                }

            })
            $(document).on('change', '#subConditionTreatId', function() {
                let id = $(this).val();
                console.log(id);
                let subConditionTreatConfig = $('#subConditionTreatConfig');
                let sunConditionTreatForm = $('#sunConditionTreatForm');
                let banner_text = $('#banner_text');
                let banner_image = $('#banner_image');
                let description = $('#description');
                let title = $('#title');

                sunConditionTreatForm.attr('action',
                    "{{ route('admin.condition-treat-config.update', ':id') }}".replace(':id', id));
                let url = "{{ route('admin.condition-treat-config.show', ':id') }}";
                console.log(url);
                $.ajax({
                    type: 'GET',
                    url: url.replace(':id', id),
                    success: function(resp) {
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
                            banner_text.val(resp.banner_text);
                            description.val(resp.description);
                            title.val(resp.title);


                            let newInputGroup = `
                                <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_botox"  value="1" ${resp.is_botox == 1 ? 'checked' : ''} id="is_botox">
                                                <label class="form-check-label" for="is_botox">
                                                   Enable Botox
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_dysport" value="1" ${resp.is_dysport == 1 ? 'checked' : ''} id="is_dysport">
                                                <label class="form-check-label" for="is_dysport">
                                                  Enable  Dysport
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_dermal_fillers" value="1" ${resp.is_dermal_fillers == 1 ? 'checked' : ''} id="is_dermal_fillers">
                                                <label class="form-check-label" for="is_dermal_fillers">
                                                    Enable Dermal Fillers
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_morpheus" value="1" ${resp.is_morpheus == 1 ? 'checked' : ''} id="is_morpheus">
                                                <label class="form-check-label" for="is_morpheus">
                                                   Enable Morpheus
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_opus_plasma" value="1" ${resp.is_opus_plasma == 1 ? 'checked' : ''} id="is_opus_plasma">
                                                <label class="form-check-label" for="is_opus_plasma">
                                                    Enable Opus Plasma
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_tetra_co2" value="1" ${resp.is_tetra_co2 == 1 ? 'checked' : ''} id="is_tetra_co2">
                                                <label class="form-check-label" for="is_tetra_co2">
                                                   Enable Tetra Co2
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_prp_hair_restoration" value="1" ${resp.is_prp_hair_restoration == 1 ? 'checked' : ''} id="is_prp_hair_restoration">
                                                <label class="form-check-label" for="is_prp_hair_restoration">
                                                   Enable PRP Hair Restoration
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_clear_lift" value="1" ${resp.is_clear_lift == 1 ? 'checked' : ''} id="is_clear_lift">
                                                <label class="form-check-label" for="is_clear_lift">
                                                    Enable Clear Lift
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_microneedling" value="1" ${resp.is_microneedling == 1 ? 'checked' : ''} id="is_microneedling">
                                                <label class="form-check-label" for="is_microneedling">
                                                   Enable Microneedling
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_chemical_peels" value="1" ${resp.is_chemical_peels == 1 ? 'checked' : ''} id="is_chemical_peels">
                                                <label class="form-check-label" for="is_chemical_peels">
                                                   Enable Chemical Peels
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_custom_facials" value="1" ${resp.is_custom_facials == 1 ? 'checked' : ''} id="is_custom_facials">
                                                <label class="form-check-label" for="is_custom_facials">
                                                    Enable Custom Facials
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5 d-flex justify-content-start">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_bodytite" value="1" ${resp.is_bodytite == 1 ? 'checked' : ''} id="is_bodytite">
                                                <label class="form-check-label" for="is_bodytite">
                                                   Enable Bodytite
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_facetite" value="1" ${resp.is_facetite == 1 ? 'checked' : ''} id="is_facetite">
                                                <label class="form-check-label" for="is_facetite">
                                                    Enable Facetite
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_accutite" value="1" ${resp.is_accutite == 1 ? 'checked' : ''} id="is_accutite">
                                                <label class="form-check-label" for="is_accutite">
                                                    Enable Accutite
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_dyevl" value="1" ${resp.is_dyevl == 1 ? 'checked' : ''} id="is_dyevl">
                                                <label class="form-check-label" for="is_dyevl">
                                                    Enable Dyevl
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_iv_drip_therapy" value="1" ${resp.is_iv_drip_therapy == 1 ? 'checked' : ''} id="is_iv_drip_therapy">
                                                <label class="form-check-label" for="is_iv_drip_therapy">
                                                   Enable IV Drip Therapy
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_hormone_therapy" value="1" ${resp.is_hormone_therapy == 1 ? 'checked' : ''} id="is_hormone_therapy">
                                                <label class="form-check-label" for="is_hormone_therapy">
                                                    Enable Hormone Therapy
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_semaglutide" value="1" ${resp.is_semaglutide == 1 ? 'checked' : ''} id="is_semaglutide">
                                                <label class="form-check-label" for="is_semaglutide">
                                                    Enabled Semaglutide
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_laser_hair_removal" ${resp.is_laser_hair_removal == 1 ? 'checked' : ''} value="1" id="is_laser_hair_removal">
                                                <label class="form-check-label" for="is_laser_hair_removal">
                                                    Enabled Laser Hair Removal
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_laser_tattoo_removal" ${resp.is_laser_tattoo_removal == 1 ? 'checked' : ''} value="1" id="is_laser_tattoo_removal">
                                                <label class="form-check-label" for="is_laser_tattoo_removal">
                                                    Enabled Laser Tattoo Removal
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_nail_fungus_laser_treatment" value="1" ${resp.is_nail_fungus_laser_treatment == 1 ? 'checked' : ''}id="is_nail_fungus_laser_treatment">
                                                <label class="form-check-label" for="is_nail_fungus_laser_treatment">
                                                    Enabled Nail Fungus Laser Treatment
                                                </label>
                                            </div>
                                        </div>
                            <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_hormone_replacement_therapy" value="1" ${resp.is_hormone_replacement_therapy == 1 ? 'checked' : ''} id="is_hormone_replacement_therapy">
                                                <label class="form-check-label" for="is_hormone_replacement_therapy">
                                                    Enabled Hormone Replacement Therapy
                                                </label>
                                            </div>
                            </div>
                            <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_skin_tag_removal" value="1" ${resp.is_skin_tag_removal == 1 ? 'checked' : ''} id="is_skin_tag_removal">
                                                <label class="form-check-label" for="is_skin_tag_removal">
                                                    Enabled Skin Tag Removal
                                                </label>
                                            </div>
                            </div>
                            <div class="col-lg-3 mt-5">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"  name="is_alma_duo" value="1" ${resp.is_alma_duo == 1 ? 'checked' : ''} id="is_alma_duo">
                                                <label class="form-check-label" for="is_alma_duo">
                                                    Enabled Alma Duo
                                                </label>
                                            </div>
                            </div>
                        `;

                            subConditionTreatConfig.html(newInputGroup);

                        }
                    },
                    error: function(error) {
                        // location.reload();
                        console.log("error");
                    }
                })


            })
        });
    </script>
@endpush
