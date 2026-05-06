@extends('layouts.layout')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f5f7fa, #eef3f7);
    }

    .admin-container {
        padding: 80px 20px;
        min-height: 100vh;
    }

    .admin-title {
        font-size: 36px;
        font-weight: 700;
        color: #20c997;
        margin-bottom: 10px;
    }

    .admin-subtitle {
        color: #6c757d;
        margin-bottom: 35px;
    }

    .table-card {
        background: #ffffff;
        border-radius: 24px;
        padding: 30px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.06);
        overflow-x: auto;
    }

    .table {
        margin-bottom: 0;
        min-width: 1400px;
        vertical-align: middle;
    }

    .table thead th {
        background: #f8f9fa;
        color: #495057;
        font-size: 14px;
        font-weight: 600;
        padding: 16px;
        border: none;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 16px;
        font-size: 14px;
        color: #333;
        border-color: #f1f3f5;
        vertical-align: middle;
    }

    .booking-code {
        font-weight: 700;
        color: #20c997;
    }

    .status-badge {
        padding: 8px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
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

    .OnProgress,
    .On\ Progress {
        background: #d1ecf1;
        color: #0c5460;
    }

    .Final {
        background: #e2d9f3;
        color: #5a3d8a;
    }

    .form-select,
    .form-control {
        border-radius: 12px;
        font-size: 13px;
        min-width: 120px;
    }

    .btn-update {
        background: linear-gradient(135deg, #20c997, #17a589);
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        transition: 0.3s;
        width: 100%;
    }

    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(32, 201, 151, 0.25);
    }

    .btn-detail {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 50px;
        background: #343a40;
        color: white;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        transition: 0.3s;
    }

    .btn-detail:hover {
        background: #212529;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 40px;
        color: #6c757d;
    }

    @media (max-width: 768px) {
        .admin-title {
            font-size: 28px;
        }

        .table-card {
            padding: 20px;
        }
    }
</style>

<div class="container admin-container">
    <div class="mb-4">
        <h2 class="admin-title">Admin Booking Dashboard</h2>
        <p class="admin-subtitle">
            Manage incoming client bookings, update progress, payment, and project delivery details professionally.
        </p>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
    <div class="alert alert-success rounded-4 mb-4">
        {{ session('success') }}
    </div>
    @endif

    <div class="table-card">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Layanan</th>
                    <th>Deadline</th>
                    <th>Status Saat Ini</th>
                    <th>Update Booking</th>
                    <th>Detail</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    {{-- Booking Code --}}
                    <td>
                        <span class="booking-code">
                            {{ $booking->kode_booking }}
                        </span>
                    </td>

                    {{-- Client Name --}}
                    <td>{{ $booking->nama }}</td>

                    {{-- Service --}}
                    <td>{{ $booking->layanan }}</td>

                    {{-- Deadline --}}
                    <td>{{ $booking->deadline }}</td>

                    {{-- Current Status --}}
                    <td>
                        <span class="status-badge {{ str_replace(' ', '', $booking->status) }}">
                            {{ $booking->status }}
                        </span>
                    </td>

                    {{-- Update Form --}}
                    <td>
                        <form action="{{ route('admin.booking.update', $booking->id) }}" method="POST" class="d-grid gap-2">
                            @csrf

                            {{-- Status --}}
                            <select name="status" class="form-select" required>
                                <option value="PENDING" {{ $booking->status == 'PENDING' ? 'selected' : '' }}>Pending</option>
                                <option value="ACCEPTED" {{ $booking->status == 'ACCEPTED' ? 'selected' : '' }}>Accepted</option>
                                <option value="ON_PROGRESS" {{ $booking->status == 'ON_PROGRESS' ? 'selected' : '' }}>On Progress</option>
                                <option value="FINAL" {{ $booking->status == 'FINAL' ? 'selected' : '' }}>Final</option>
                                <option value="REJECTED" {{ $booking->status == 'REJECTED' ? 'selected' : '' }}>Rejected</option>
                            </select>

                            {{-- Price --}}
                            <input
                                type="number"
                                name="harga"
                                class="form-control"
                                placeholder="Harga"
                                value="{{ $booking->harga }}">

                            {{-- QRIS --}}
                            <input
                                type="text"
                                name="qr_pembayaran"
                                class="form-control"
                                placeholder="QRIS / Payment Link"
                                value="{{ $booking->qr_pembayaran }}">

                            {{-- Design Link --}}
                            <input
                                type="text"
                                name="link_desain"
                                class="form-control"
                                placeholder="Google Drive Link"
                                value="{{ $booking->link_desain }}">

                            {{-- Payment Status --}}
                            <select name="payment_status" class="form-select">
                                <option value="UNPAID" {{ $booking->status_pembayaran == 'UNPAID' ? 'selected' : '' }}>Unpaid</option>
                                <option value="50" {{ $booking->status_pembayaran == '50' ? 'selected' : '' }}>DP 50%</option>
                                <option value="75" {{ $booking->status_pembayaran == '75' ? 'selected' : '' }}>75%</option>
                                <option value="85" {{ $booking->status_pembayaran == '85' ? 'selected' : '' }}>85%</option>
                                <option value="PAID" {{ $booking->status_pembayaran == 'PAID' ? 'selected' : '' }}>Lunas</option>
                            </select>

                            <input
                                type="number"
                                name="revision_limit"
                                class="form-control"
                                placeholder="Batas Revisi"
                                min="0"
                                value="{{ $booking->revision_limit ?? 0 }}">


                            <button type="submit" class="btn-update">
                                Update Booking
                            </button>
                        </form>
                    </td>

                    {{-- Detail Button --}}
                    <td>
                        <a href="/booking/{{ $booking->kode_booking }}" class="btn-detail">
                            Detail
                        </a>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        Belum ada booking masuk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection