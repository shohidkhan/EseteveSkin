@extends('backend.app')
@section('title', 'Edit availability time')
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

                    <li class="breadcrumb-item text-muted"> Edit availability time </li>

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
                        <h1 class="mb-4">Edit coupon</h1>
                        <form action="{{ route('admin.availability.update', $data->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="mt-4 col-lg-4">
                                    <label for="date" class="form-label">Date</label>
                                    <input name="date" id="date" type="date"
                                        class="form-control @error('date') is-invalid @enderror" placeholder="Enter date"
                                        value="{{ old('date', $data->date) }}">
                                    @error('date')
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

                                <div class="row mt-5">
                                    @foreach ($timeSlots as $slot)
                                        <div class="mt-4 col-lg-2">
                                            <input type="checkbox" name="time_slot_ids[]"
                                                id="time_slot_{{ $slot['id'] }}" value="{{ $slot['id'] }}"
                                                class="form-check-input @error('time_slot_ids') is-invalid @enderror"
                                                {{ (in_array($slot['id'], old('time_slot_ids', $data->timeSlots->pluck('id')->toArray()))
                                                        ? 'checked'
                                                        : '')
                                                    ? 'checked'
                                                    : '' }}>
                                            <label for="time_slot_{{ $slot['id'] }}" class="form-label">
                                                {{ date('h:i A', strtotime($slot['time'])) }}
                                            </label>
                                        </div>
                                    @endforeach
                                    @error('time_slot_ids')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.availability.index') }}" class="btn btn-danger btn-lg">Back</a>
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
