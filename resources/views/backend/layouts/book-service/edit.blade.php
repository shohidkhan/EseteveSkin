@extends('backend.app')
@section('title', 'Service Details')

@section('content')
    <div class="container my-5">
        <!-- Buttons -->
        <div class="d-flex justify-content-end mb-3 no-print">
            <button onclick="printInvoice()" class="btn btn-secondary me-2">
                <i class="bi bi-printer"></i> Print Invoice
            </button>
            <button id="download-btn" class="btn btn-success">
                <i class="bi bi-download"></i> Download PDF
            </button>
        </div>

        <!-- Printable Invoice -->
        <div id="invoice-printable">
            <div class="card p-4 shadow-sm">
                <!-- Invoice Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold">Invoice</h2>
                        <p class="mb-0">Service Book Id #{{ $data->id }}</p>
                        <small class="text-muted">Placed on:
                            {{ \Carbon\Carbon::parse($data->created_at)->format('d M, Y') }}</small>
                    </div>
                    <div>
                        <span
                            class="badge
                        @if ($data->status == 'confirmed') bg-success
                        @elseif ($data->status == 'processing') bg-info text-white
                        @elseif ($data->status == 'on the way') bg-warning text-white
                        @elseif($data->status == 'pending') bg-secondary text-dark
                        @elseif($data->status == 'canceled') bg-danger text-white
                        @else bg-secondary @endif
                        fs-6 px-3 py-2">
                            {{ ucfirst($data->status) }}
                        </span>
                    </div>
                </div>

                <!-- Billing & Payment Info -->
                <div class="row mb-4 print-flex">
                    <!-- Billing Info -->
                    <div class="col-md-6">
                        <h5 class="fw-bold">Billed To:</h5>
                        <p class="mb-1">{{ $data->user->name }}</p>
                        <p class="mb-1">{{ $data->user->email }}</p>
                        <p class="mb-1">{{ $data->user->billingAddress->phone }}</p>
                        <p class="mb-0">{{ $data->user->billingAddress->address1 }},
                            {{ $data->user->billingAddress->city }}, {{ $data->user->billingAddress->state }},
                            {{ $data->user->billingAddress->zip_code }}, {{ $data->user->billingAddress->country }}
                        </p>
                    </div>

                    <!-- Payment Info -->
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <h5 class="fw-bold">Payment Info:</h5>
                        <p class="mb-1"><strong>Method:</strong> {{ ucfirst($data->payment_method) }}</p>
                        <p class="mb-1"><strong>Status:</strong> {{ ucfirst($data->payment_status) }}</p>
                        <p class="mb-0"><strong>Coupon:</strong> {{ $data->coupon_code ?? 'N/A' }}</p>
                    </div>
                </div>

                <!-- Order Items Table -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Service</th>
                                <th>Service date</th>
                                <th>Duration</th>
                                <th>Details</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data->bookItems as $index => $item)
                                <tr>
                                    <th>{{ $index + 1 }}</th>
                                    <td>
                                        <div>{{ $item->treatment->treatment_name }}</div>
                                    </td>

                                    <td>{{ Carbon\Carbon::parse($item->date)->format('d M, Y') }}</td>
                                    <td>{{ $item->treatment->duration }} Minutes</td>
                                    <td>{{ $item->details }}</td>
                                    <td>{{ date('h:i A', strtotime($item->start_time)) }}</td>
                                    <td>{{ date('h:i A', strtotime($item->end_time)) }}</td>
                                    <td>${{ $item->treatment->price }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Totals -->
                <div class="row justify-content-end mb-4">
                    <div class="col-md-4">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Subtotal</span>
                                <strong>${{ $data->sub_total_amount }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Discount</span>
                                <strong>{{ $data->discount_amount == 0 ? 0 : '-$' . $data->discount_amount }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between bg-light fw-bold">
                                <span>Total</span>
                                <strong>${{ $data->total_amount }}</strong>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Order Status Form -->
        <div class="mt-4 no-print">
            <form action="{{ route('admin.booking.update', $data->id) }}" method="POST"
                class="row g-2 align-items-end justify-content-between">
                @csrf
                @method('PUT')
                <div class="col-md-4">
                    <label for="status" class="form-label fw-semibold">Update Order Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="pending" {{ $data->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="booked" {{ $data->status == 'booked' ? 'selected' : '' }}>Booked</option>
                        <option value="completed" {{ $data->status == 'completed' ? 'selected' : '' }}>Completed</option>

                        <option value="processing" {{ $data->status == 'running' ? 'selected' : '' }}>Running
                        </option>
                        <option value="canceled" {{ $data->status == 'canceled' ? 'selected' : '' }}>Canceled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Update Status</button>

                </div>
                <div class="col-lg-6 text-right">
                    <a href="{{ route('admin.booking.index') }}" class="btn btn-danger">Back</a>
                </div>
            </form>
        </div>
    </div>

    <!-- JS Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <!-- Print & Download PDF Scripts -->
    <script>
        function printInvoice() {
            const printContents = document.getElementById('invoice-printable').innerHTML;
            const originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload();
        }

        // Download PDF
        document.getElementById('download-btn').addEventListener('click', function() {
            const element = document.getElementById('invoice-printable');
            html2pdf().set({
                margin: 0.5,
                filename: 'invoice-{{ $data->id }}.pdf',
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2,
                    logging: true,
                    dpi: 192,
                    letterRendering: true
                },
                jsPDF: {
                    unit: 'in',
                    format: 'a4',
                    orientation: 'portrait'
                }
            }).from(element).save();
        });
    </script>

    <!-- Print Styles -->
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                margin: 0;
                padding: 0;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #000 !important;
            }

            table {
                font-size: 12pt;
            }

            /* Keep billing & payment info side by side */
            .row.print-flex {
                display: flex !important;
                flex-wrap: nowrap !important;
            }

            .row.print-flex>.col-md-6 {
                width: 50% !important;
                float: left;
            }
        }
    </style>
@endsection
