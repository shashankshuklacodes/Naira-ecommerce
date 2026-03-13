@extends('layouts.masterLayout')

@section('title', 'My Profile - Zen-X')

{{-- Bootstrap Icons + Custom CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
    /* Button Hover Effect (Text Never Disappears) */
    .btn .hover-overlay {
        transition: width 0.5s ease;
        pointer-events: none;
        opacity: 0.15; /* Text visible rahega */
    }
    .btn:hover .hover-overlay {
        width: 100%;
    }
    .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.2) !important;
    }
    .btn {
        transition: all 0.3s ease;
    }

    /* Shine Effect on Card Header */
    @keyframes shine {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }
    .shine-effect {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        animation: shine 3s infinite;
        opacity: 0.1;
    }

    /* Auto Hide Alerts */
    .alert-fade {
        transition: opacity 0.6s ease;
    }

    /* Password Eye Icon Inside Input */
    .password-wrapper {
        position: relative;
    }
    .password-wrapper input {
        padding-right: 50px !important;
    }
    .password-wrapper .toggle-password {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #6c757d;
        font-size: 1.1rem;
        z-index: 10;
    }
    .password-wrapper .toggle-password:hover {
        color: #495057;
    }
</style>

@section('content')
<div class="min-vh-100" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
    <div class="container py-5">

        <!-- Page Header -->
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-primary mb-2">My Profile</h1>
            <p class="text-muted">Keep your information up to date</p>
        </div>

        <!-- PROFILE SUCCESS ALERT (Auto Hide) -->
        @if (session('success') && !request()->routeIs('profile.password.update'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm alert-fade"
                 id="profile-success-alert" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Profile Update Card -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header text-white text-center py-4 position-relative"
                         style="background: linear-gradient(45deg, #667eea, #764ba2);">
                        <h4 class="mb-0 fw-bold position-relative z-3">
                            <i class="bi bi-person-circle me-2"></i> Update Profile
                        </h4>
                        <div class="shine-effect"></div>
                    </div>

                    <div class="card-body p-5" style="background: #ffffff;">
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">
                                        <i class="bi bi-person me-2 text-primary"></i> Full Name
                                    </label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                           class="form-control form-control-lg rounded-pill shadow-sm"
                                           placeholder="John Doe" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">
                                        <i class="bi bi-phone me-2 text-primary"></i> Mobile Number
                                    </label>
                                    <input type="text" name="mobile_number"
                                           value="{{ old('mobile_number', $user->mobile_number) }}"
                                           class="form-control form-control-lg rounded-pill shadow-sm"
                                           placeholder="+91 9876543210" required>
                                </div>

                                <div class="col-12">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-8 col-lg-9">
                                            <label class="form-label fw-bold text-dark">
                                                <i class="bi bi-envelope me-2 text-primary"></i> Email Address
                                            </label>
                                            <input type="email" name="email"
                                                   value="{{ old('email', $user->email) }}"
                                                   class="form-control form-control-lg rounded-pill shadow-sm"
                                                   placeholder="john@example.com" required>
                                        </div>

                                        <div class="col-md-4 col-lg-3">
                                            <div class="d-grid">
                                                <button type="submit"
                                                        class="btn btn-primary btn-lg rounded-pill shadow-lg fw-bold text-white
                                                               d-flex align-items-center justify-content-center gap-2
                                                               position-relative overflow-hidden border-0 w-100"
                                                        style="height: 58px;">
                                                    <i class="bi bi-save"></i>
                                                    <span>Save</span>
                                                    <span class="hover-overlay position-absolute start-0 top-0 h-100 w-0 bg-white"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Password Change Section -->
        <div class="row justify-content-center mt-5">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header text-white text-center py-4 position-relative"
                         style="background: linear-gradient(45deg, #ff6b6b, #ee5a52);">
                        <h4 class="mb-0 fw-bold position-relative z-3">
                            <i class="bi bi-shield-lock me-2"></i> Change Password
                        </h4>
                        <div class="shine-effect"></div>
                    </div>

                    <div class="card-body p-5" style="background: #fff8f8;">

                        <!-- PASSWORD ERROR ALERT -->
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- PASSWORD SUCCESS ALERT (Auto Hide) -->
                        @if (session('success') && request()->routeIs('profile.password.update'))
                            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm alert-fade"
                                 id="password-success-alert" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('profile.update.password') }}" method="POST">
                            @csrf

                            <!-- Current Password -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">
                                    <i class="bi bi-lock me-2 text-danger"></i> Current Password
                                </label>
                                <div class="password-wrapper">
                                    <input type="password" name="current_password" id="current_password"
                                           class="form-control form-control-lg rounded-pill shadow-sm" required>
                                    <span class="toggle-password" onclick="togglePassword('current_password', this)">
                                        <i class="bi bi-eye"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="row g-3">
                                <!-- New Password -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">
                                        <i class="bi bi-key me-2 text-warning"></i> New Password
                                    </label>
                                    <div class="password-wrapper">
                                        <input type="password" name="new_password" id="new_password"
                                               class="form-control form-control-lg rounded-pill shadow-sm" required>
                                        <span class="toggle-password" onclick="togglePassword('new_password', this)">
                                            <i class="bi bi-eye"></i>
                                        </span>
                                    </div>
                                </div>

                                <!-- Confirm Password -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">
                                        <i class="bi bi-key-fill me-2 text-success"></i> Confirm Password
                                    </label>
                                    <div class="password-wrapper">
                                        <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                                               class="form-control form-control-lg rounded-pill shadow-sm" required>
                                        <span class="toggle-password" onclick="togglePassword('new_password_confirmation', this)">
                                            <i class="bi bi-eye"></i>
                                        </span>
                                    </div>

                                    <!-- Update Button -->
                                    <div class="d-grid mt-4">
                                        <div class="mx-auto" style="max-width: 280px;">
                                            <button type="submit"
                                                    class="btn btn-warning btn-lg rounded-pill shadow-lg fw-bold text-dark
                                                           d-flex align-items-center justify-content-center gap-2
                                                           position-relative overflow-hidden border-0 w-100">
                                                <i class="bi bi-arrow-repeat"></i>
                                                <span>Update</span>
                                                <span class="hover-overlay position-absolute start-0 top-0 h-100 w-0 bg-dark"></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Note -->
        <div class="text-center mt-5">
            <small class="text-muted">
                <i class="bi bi-shield-check text-success"></i> Your data is secure with us.
            </small>
        </div>
    </div>
</div>

{{-- JavaScript: Show/Hide Password + Auto Hide Alerts --}}
<script>
    // Toggle Password
    function togglePassword(inputId, icon) {
        const input = document.getElementById(inputId);
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        icon.querySelector('i').classList.toggle('bi-eye');
        icon.querySelector('i').classList.toggle('bi-eye-slash');
    }

    // Auto Hide Alerts
    document.addEventListener('DOMContentLoaded', function () {
        const alerts = document.querySelectorAll('.alert-fade');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.6s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 600);
            }, 3000);
        });
    });
</script>
@endsection