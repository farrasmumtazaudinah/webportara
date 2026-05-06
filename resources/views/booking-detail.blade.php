@extends('layouts.layout')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f5f7fa, #eef3f7);
    }

    .detail-section {
        min-height: 100vh;
        padding: 90px 0;
    }

    .detail-card {
        background: #ffffff;
        border-radius: 28px;
        padding: 40px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.06);
        border: 1px solid rgba(0,0,0,0.04);
    }

    .detail-title {
        font-size: 36px;
        font-weight: 700;
        color: #20c997;
        margin-bottom: 8px;
    }

    .detail-subtitle {
        color: #6c757d;
        margin-bottom: 35px;
    }

    .section-box {
        background: #f8f9fa;
        border-radius: 20px;
        padding: 28px;
        margin-bottom: 25px;
    }

    .section-title {
        font-size: 20px;
        font-weight: 700;
        color: #20c997;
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
        padding: 8px 18px;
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

    .btn-custom {
        display: inline-block;
        padding: 14px 24px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
        margin: 5px;
    }

    .btn-back {
        background: #343a40;
        color: white;
    }

    .btn-back:hover {
        background: #212529;
        color: white;
    }

    .btn-track {
        background: linear-gradient(135deg, #20c997, #17a589);
        color: white;
    }

    .btn-track:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(32, 201, 151, 0.25);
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

    .brief-box {
        background: white;
        border-radius: 14px;
        padding: 18px;
        line-height: 1.8;
        border: 1px solid #e9ecef;
    }

    @media (max-width: 768px) {
        .detail-card {
            padding: 25px;
        }

        .detail-title {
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

<div class="detail-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="detail-card">

                    <!-- Header -->
                    <div class="mb-4">
                        <h1 class="detail-title">Booking Detail Dashboard</h1>
                        <p class="detail-subtitle">
                            Complete booking information, payment details, project progress, and client submission overview.
                        </p>
                    </div>

                    <!-- Booking Information -->
                    <div class="section-box">
                        <h4 class="section-title">Client Information</h4>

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
                    </div>

                    <!-- Project Brief -->
                    <div class="section-box">
                        <h4 class="section-title">Project Brief</h4>

                        <div class="brief-box">
                            {{ $booking->brief ?? 'No project brief provided.' }}
                        </div>
                    </div>

                    <!-- Status & Progress -->
                    <div class="section-box">
                        <h4 class="section-title">Project Status</h4>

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

                    <!-- Pricing -->
                    <div class="section-box">
                        <h4 class="section-title">Payment Overview</h4>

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

                    <!-- Payment QR -->
                    @if($booking->qr_pembayaran)
                    <div class="section-box text-center">
                        <h4 class="section-title">QR Payment</h4>

                        <img 
                            src="{{ $booking->qr_pembayaran }}" 
                            alt="QR Payment"
                            class="qr-image"
                        >
                    </div>
                    @endif

                    <!-- Final Design -->
                    @if($booking->link_desain)
                    <div class="section-box">
                        <h4 class="section-title">Final Design Link</h4>

                        <a href="{{ $booking->link_desain }}" target="_blank">
                            {{ $booking->link_desain }}
                        </a>
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="text-center mt-4">
                        <a href="/admin/bookings" class="btn-custom btn-back">
                            Back to Dashboard
                        </a>

                        <a href="/cek-booking?kode={{ $booking->kode_booking }}" class="btn-custom btn-track">
                            View Client Tracking Page
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection