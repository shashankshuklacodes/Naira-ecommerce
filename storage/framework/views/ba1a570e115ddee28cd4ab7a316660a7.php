<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Com Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(145deg, #1e3a8a, #3b82f6);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 1.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            padding: 2.5rem;
            width: 100%;
            max-width: 450px;
            transform: scale(1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-card:hover {
            transform: scale(1.02);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
        }

        .login-logo {
            width: 80px;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }

        .login-logo:hover {
            transform: rotate(360deg);
        }

        .btn-custom {
            background: linear-gradient(to right, #2563eb, #1e40af);
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn-custom:hover {
            background: linear-gradient(to right, #1e40af, #2563eb);
            transform: translateY(-2px);
        }

        .form-control {
            border-radius: 0.75rem;
            border: 1px solid #d1d5db;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            padding-right: 45px !important;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
        }

        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: none;
        }

        /* Eye Icon Inside Input */
        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6b7280;
            font-size: 1.1rem;
            z-index: 10;
        }

        .toggle-password:hover {
            color: #374151;
        }
    </style>
</head>

<body>
    <div class="login-card text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="E-Com Admin Logo"
            class="login-logo mx-auto">
        <h3 class="text-2xl font-bold text-blue-900 mb-6">Admin Login</h3>

        <form id="loginForm" method="POST" action="<?php echo e(route('admin.login.submit')); ?>">
            <?php echo csrf_field(); ?>

            
            <?php if($errors->has('login')): ?>
                <div class="mb-4 text-red-600 text-sm text-center">
                    <?php echo e($errors->first('login')); ?>

                </div>
            <?php endif; ?>

            <div class="mb-4 text-left">
                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Email / Username</label>
                <input type="text" name="username" id="username" value="<?php echo e(old('username')); ?>"
                    class="form-control w-full p-3 <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    placeholder="Enter email or username">
                <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-600 text-sm mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Password with Show/Hide -->
            <div class="mb-4 text-left">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password"
                        class="form-control w-full p-3 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        placeholder="Enter password">
                    <span class="toggle-password" onclick="togglePassword(this)">
                        <i class="bi bi-eye"></i>
                    </span>
                </div>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-600 text-sm mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="flex justify-between items-center mb-6">
                <div class="form-check">
                    <input class="form-check-input h-4 w-4 text-blue-600" type="checkbox" name="remember"
                        id="remember">
                    <label class="form-check-label text-sm text-gray-600" for="remember">Remember me</label>
                </div>
                <a href="#" class="text-sm text-blue-600 hover:underline">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-custom w-full p-3 text-white">Login</button>
        </form>
    </div>

    <!-- JavaScript for Show/Hide Password -->
    <script>
        function togglePassword(icon) {
            const input = icon.previousElementSibling;
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            icon.querySelector('i').classList.toggle('bi-eye');
            icon.querySelector('i').classList.toggle('bi-eye-slash');
        }
    </script>
</body>

</html><?php /**PATH C:\PROJECTS\zen-x\resources\views/admin-panel/auth/login.blade.php ENDPATH**/ ?>