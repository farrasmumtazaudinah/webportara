{{-- resources/views/booking.blade.php --}}
@extends('layouts.layout')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #f8f9fa, #eef3f7);
    }

    .booking-section {
        padding: 100px 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
    }

    .booking-card {
        background: #ffffff;
        border-radius: 28px;
        padding: 50px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0,0,0,0.04);
        position: relative;
        overflow: hidden;
    }

    .booking-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 6px;
        background: linear-gradient(135deg, #20c997, #17a589);
    }

    .booking-title {
        font-size: 42px;
        font-weight: 700;
        color: #20c997;
        margin-bottom: 12px;
    }

    .booking-subtitle {
        color: #6c757d;
        font-size: 16px;
        max-width: 700px;
        margin: auto;
        line-height: 1.8;
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
    }

    .form-control,
    .form-select {
        height: 55px;
        border-radius: 14px;
        border: 1px solid #dcdcdc;
        padding: 12px 18px;
        transition: all 0.3s ease;
        font-size: 15px;
    }

    textarea.form-control {
        min-height: 160px;
        resize: none;
        padding-top: 15px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #20c997;
        box-shadow: 0 0 0 0.2rem rgba(32, 201, 151, 0.15);
    }

    .btn-booking {
        width: 100%;
        padding: 16px;
        border: none;
        border-radius: 50px;
        background: linear-gradient(135deg, #20c997, #17a589);
        color: white;
        font-size: 18px;
        font-weight: 600;
        transition: all 0.3s ease;
        letter-spacing: 0.5px;
    }

    .btn-booking:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(32, 201, 151, 0.3);
    }

    .booking-note {
        background: #f8f9fa;
        border-left: 4px solid #20c997;
        padding: 15px 20px;
        border-radius: 12px;
        margin-top: 25px;
        color: #6c757d;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .booking-card {
            padding: 35px 20px;
        }

        .booking-title {
            font-size: 30px;
        }

        .booking-subtitle {
            font-size: 14px;
        }
    }
</style>

<div class="booking-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="booking-card">

                    <!-- Heading -->
                    <div class="text-center mb-5">
                        <h1 class="booking-title">Book Your Design Project</h1>
                        <p class="booking-subtitle">
                            Ready to bring your ideas to life? Fill out the form below and let’s create something impactful, aesthetic, and tailored specifically for your brand.
                        </p>
                    </div>

                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="alert alert-success rounded-4 mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Error Validation -->
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4 mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Booking Form -->
                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf

                        <div class="row">

                            <!-- Full Name -->
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label">Full Name</label>
                                    <input 
                                        type="text" 
                                        name="nama" 
                                        class="form-control" 
                                        placeholder="Enter your full name"
                                        value="{{ old('nama') }}"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- WhatsApp -->
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label">WhatsApp Number</label>
                                    <input 
                                        type="text" 
                                        name="whatsapp" 
                                        class="form-control" 
                                        placeholder="08xxxxxxxxxx"
                                        value="{{ old('whatsapp') }}"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- Service -->
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label">Select Service</label>
                                    <select name="layanan" class="form-select" required>
                                        <option value="">Choose Service</option>
                                        <option value="Logo Design" {{ old('layanan') == 'Logo Design' ? 'selected' : '' }}>Logo Design</option>
                                        <option value="Brand Identity" {{ old('layanan') == 'Brand Identity' ? 'selected' : '' }}>Brand Identity</option>
                                        <option value="Social Media Design" {{ old('layanan') == 'Social Media Design' ? 'selected' : '' }}>Social Media Design</option>
                                        <option value="UI/UX Design" {{ old('layanan') == 'UI/UX Design' ? 'selected' : '' }}>UI/UX Design</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Deadline -->
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label class="form-label">Preferred Deadline</label>
                                    <input 
                                        type="date" 
                                        name="deadline" 
                                        class="form-control"
                                        value="{{ old('deadline') }}"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- Brief -->
                            <div class="col-12">
                                <div class="mb-4">
                                    <label class="form-label">Project Brief</label>
                                    <textarea 
                                        name="brief" 
                                        class="form-control" 
                                        placeholder="Tell me about your project, style preferences, target audience, references, and any important details..."
                                        required
                                    >{{ old('brief') }}</textarea>
                                </div>
                            </div>

                        </div>

                        <!-- Button -->
                        <button type="submit" class="btn-booking">
                            Book Now
                        </button>

                        <!-- Note -->
                        <div class="booking-note">
                            <strong>Note:</strong> After submitting, your request will be reviewed and you’ll be contacted via WhatsApp for further discussion, pricing, and project confirmation.
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection