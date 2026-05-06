@extends('layouts.layout')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f5f7fa, #eef3f7);
    }

    .tracking-section {
        min-height: 100vh;
        padding: 90px 0;
    }

    .tracking-card {
        background: #ffffff;
        border-radius: 28px;
        padding: 40px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.06);
        border: 1px solid rgba(0, 0, 0, 0.04);
    }

    .tracking-title {
        font-size: 38px;
        font-weight: 700;
        color: #20c997;
        margin-bottom: 10px;
    }

    .tracking-subtitle {
        color: #6c757d;
        margin-bottom: 35px;
    }

    .form-control {
        height: 58px;
        border-radius: 50px;
        padding: 0 20px;
        border: 1px solid #dcdcdc;
    }

    textarea.form-control {
        min-height: 120px;
        border-radius: 18px;
        padding: 15px;
    }

    .form-control:focus {
        border-color: #20c997;
        box-shadow: 0 0 0 0.2rem rgba(32, 201, 151, 0.15);
    }

    .btn-check {
        height: 58px;
        border: none;
        border-radius: 50px;
        background: linear-gradient(135deg, #20c997, #17a589);
        color: white;
        font-weight: 600;
        padding: 0 30px;
        transition: 0.3s;
    }

    .btn-check:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(32, 201, 151, 0.25);
    }

    .booking-info {
        background: #f8f9fa;
        border-radius: 20px;
        padding: 30px;
        margin-top: 35px;
    }

    .info-title,
    .section-title {
        color: #20c997;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 14px 0;
        border-bottom: 1px solid #e9ecef;
        gap: 20px;
        flex-wrap: wrap;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #495057;
        min-width: 180px;
    }

    .detail-value {
        color: #212529;
        font-weight: 500;
        text-align: right;
        flex: 1;
    }

    .status-badge {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
    }

    .Pending {
        background: #fff3cd;
        color: #856404;
    }

    .Accepted {
        background: #d4edda;
        color: #155724;
    }

    .Rejected {
        background: #f8d7da;
        color: #721c24;
    }

    .OnProgress {
        background: #d1ecf1;
        color: #0c5460;
    }

    .Final {
        background: #e2d9f3;
        color: #5a3d8a;
    }

    .btn-action {
        display: inline-block;
        margin-top: 15px;
        padding: 12px 22px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
        border: none;
    }

    .btn-download {
        background: #20c997;
        color: white;
    }

    .btn-revision {
        background: #0d6efd;
        color: white;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        color: white;
    }

    .revision-box {
        background: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 18px;
        padding: 25px;
        margin-top: 25px;
    }

    .revision-title {
        color: #0d6efd;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .revision-history {
        background: #f8f9fa;
        border-radius: 14px;
        padding: 15px;
        margin-top: 20px;
    }

    .revision-item {
        padding: 12px 0;
        border-bottom: 1px solid #e9ecef;
    }

    .revision-item:last-child {
        border-bottom: none;
    }

    .brief-box {
        background: white;
        border-radius: 14px;
        padding: 18px;
        line-height: 1.8;
        border: 1px solid #e9ecef;
    }

    .qr-image {
        max-width: 220px;
        border-radius: 18px;
        padding: 10px;
        background: white;
        border: 1px solid #dee2e6;
    }

    .price-highlight {
        color: #20c997;
        font-weight: 700;
    }

    .remaining-highlight {
        color: #dc3545;
        font-weight: 700;
    }

    .empty-message {
        margin-top: 25px;
        color: #dc3545;
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .tracking-card {
            padding: 25px;
        }

        .tracking-title {
            font-size: 28px;
        }

        .detail-item {
            flex-direction: column;
        }

        .detail-value {
            text-align: left;
        }
    }
</style>

<div class="tracking-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="tracking-card">

                    <!-- Heading -->
                    <div class="text-center">
                        <h1 class="tracking-title">Check Your Booking</h1>
                        <p class="tracking-subtitle">
                            Enter your booking code to track project progress, payment status, revision, and final delivery.
                        </p>
                    </div>

                    <!-- Search Form -->
                    <form action="/cek-booking" method="GET">
                        <div class="row g-3">
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    name="kode"
                                    class="form-control"
                                    placeholder="Enter your booking code..."
                                    value="{{ request('kode') }}"
                                    required>
                            </div>

                            <div class="col-md-3">
                                <button type="submit" class="btn btn-success w-100">
                                    Check Now
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Not Found -->
                    @if(request('kode') && !$booking)
                    <p class="empty-message text-center">
                        Booking code not found. Please check your code again.
                    </p>
                    @endif

                    <!-- Booking Detail -->
                    @if($booking)
                    <div class="booking-info">

                        <h4 class="info-title">Booking Detail</h4>

                        <!-- Client Information -->
                        <div class="detail-item">
                            <span class="detail-label">Booking Code</span>
                            <span class="detail-value">{{ $booking->kode_booking }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Client Name</span>
                            <span class="detail-value">{{ $booking->nama }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">WhatsApp</span>
                            <span class="detail-value">{{ $booking->whatsapp }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Service</span>
                            <span class="detail-value">{{ $booking->layanan }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Deadline</span>
                            <span class="detail-value">{{ $booking->deadline }}</span>
                        </div>

                        <!-- Project Brief -->
                        <div class="revision-box">
                            <h5 class="section-title">Project Brief</h5>
                            <div class="brief-box">
                                {{ $booking->brief ?? 'No project brief provided.' }}
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="revision-box">
                            <h5 class="section-title">Project Status</h5>

                            <div class="detail-item">
                                <span class="detail-label">Current Status</span>
                                <span class="detail-value">
                                    <span class="status-badge {{ str_replace(' ', '', $booking->status) }}">
                                        {{ $booking->status }}
                                    </span>
                                </span>
                            </div>

                            <div class="detail-item">
                                <span class="detail-label">Progress</span>
                                <span class="detail-value">{{ $booking->progress ?? 0 }}%</span>
                            </div>

                            <div class="detail-item">
                                <span class="detail-label">Payment Status</span>
                                <span class="detail-value">{{ $booking->status_pembayaran ?? 'Unpaid' }}</span>
                            </div>
                        </div>

                        <!-- Payment -->
                        <div class="revision-box">
                            <h5 class="section-title">Payment Overview</h5>

                            <div class="detail-item">
                                <span class="detail-label">Total Price</span>
                                <span class="detail-value price-highlight">
                                    Rp {{ number_format($booking->harga ?? 0, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="detail-item">
                                <span class="detail-label">Paid Amount</span>
                                <span class="detail-value price-highlight">
                                    Rp {{ number_format($booking->total_dibayar ?? 0, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="detail-item">
                                <span class="detail-label">Remaining Balance</span>
                                <span class="detail-value remaining-highlight">
                                    Rp {{ number_format(($booking->harga ?? 0) - ($booking->total_dibayar ?? 0), 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- QR Payment -->
                        @if($booking->qr_pembayaran)
                        <div class="revision-box text-center">
                            <h5 class="section-title">QR Payment</h5>

                            <img
                                src="{{ $booking->qr_pembayaran }}"
                                alt="QR Payment"
                                class="qr-image">
                        </div>
                        @endif

                        <!-- Final Design -->
                        @if($booking->status == 'FINAL'|| 'ON_PROGRESS' && $booking->status_pembayaran != 'UNPAID' && $booking->link_desain)
                        <div class="revision-box">
                            <h5 class="section-title">Final Design Download</h5>

                            <a href="{{ $booking->link_desain }}" target="_blank" class="btn-action btn-download">
                                Download Final Design
                            </a>
                        </div>
                        @endif

                        @if($booking->link_desain)

                        <div class="revision-box">
                            <h5 class="section-title">Revision Request</h5>

                            <div class="mb-3">
                                <strong>Revision Limit:</strong>
                                {{ $booking->revision_limit }}
                            </div>

                            <div class="mb-3">
                                <strong>Used Revision:</strong>
                                {{ $booking->revisions->count() }}
                            </div>

                            @if($booking->revisions->count() < $booking->revision_limit)

                                <!-- Add Revision Button -->
                                <button
                                    class="btn-action btn-revision"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#revisionForm"
                                    aria-expanded="false"
                                    aria-controls="revisionForm">
                                    + Add Revision
                                </button>

                                <!-- Revision Form -->
                                <div class="collapse mt-4" id="revisionForm">
                                    <form action="{{ route('revisions.store') }}" method="POST">
                                        @csrf

                                        <input
                                            type="hidden"
                                            name="booking_id"
                                            value="{{ $booking->id }}">

                                        <input
                                            type="hidden"
                                            name="ke"
                                            value="{{ ($booking->revisions->count() ?? 0) + 1 }}">

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold mb-2">
                                                Revision Description
                                            </label>

                                            <textarea
                                                name="deskripsi"
                                                class="form-control"
                                                style="min-height: 180px; resize: vertical;"
                                                placeholder="Explain clearly what part of the design you want revised..."
                                                required></textarea>
                                        </div>

                                        <div class="mt-4">
                                            <button
                                                type="submit"
                                                class="btn btn-primary w-100"
                                                style="display:block; min-height:58px; padding:16px 24px;">
                                                Submit Revision
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                @else

                                <div class="alert alert-warning mt-3 rounded-4">
                                    Revision limit has been reached.
                                </div>

                                @endif

                                <!-- Revision History -->
                                @if($booking->revisions && $booking->revisions->count() > 0)
                                <div class="revision-history mt-4">
                                    <h6 class="fw-bold mb-3">
                                        Revision History
                                    </h6>

                                    @foreach($booking->revisions as $revision)
                                    <div class="revision-item">
                                        <strong>Revision {{ $revision->ke }}</strong>
                                        <br>
                                        {{ $revision->deskripsi }}
                                        <br>
                                        <small class="text-muted">
                                            {{ $revision->created_at->format('d M Y H:i') }}
                                        </small>
                                    </div>
                                    @endforeach
                                </div>
                                @endif

                        </div>

                        @endif

                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endsection