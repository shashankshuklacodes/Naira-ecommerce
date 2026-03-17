<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Signup | E-Com</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            margin: 0;
        }

        .signup-card {
            width: 100%;
            max-width: 460px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 40px 35px;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(40px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .signup-card h3 {
            font-weight: 700;
            color: #0d6efd;
            text-align: center;
            margin-bottom: 25px;
        }

        .input-group-text {
            background-color: #f1f3f4;
            border-right: none;
        }

        .form-control {
            border-left: none;
            box-shadow: none;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.1rem rgba(13, 110, 253, 0.25);
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(13, 110, 253, 0.4);
        }

        .text-muted a {
            color: #0d6efd;
            font-weight: 500;
            text-decoration: none;
        }

        .text-muted a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="signup-card">
        <h3>Create Your E-Com Account</h3>

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            {{-- Full Name --}}
            <div class="mb-3 input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                    placeholder="Full Name" required>
            </div>
            @error('name')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            {{-- Mobile --}}
            <div class="mb-3 input-group">
                <span class="input-group-text"><i class="bi bi-phone"></i></span>
                <input type="tel" name="mobile_number" class="form-control" pattern="[0-9]{10}"
                    value="{{ old('mobile_number') }}" placeholder="Mobile Number" required>
            </div>
            @error('mobile_number')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            {{-- Email --}}
            <div class="mb-3 input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                    placeholder="Email Address" required>
            </div>
            @error('email')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            {{-- Password --}}
            <div class="mb-3 input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            @error('password')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            {{-- Confirm Password --}}
            <div class="mb-4 input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password"
                    required>
            </div>

            {{-- Submit Button --}}
            <button type="submit" class="btn btn-primary w-100 py-2">Register</button>
        </form>

        <p class="text-center text-muted mt-3 mb-0">
            Already have an account?
            <a href="{{ route('login') }}">Login</a>
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
