
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Sign In - TechNotes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f5f7fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .login-logo {
            width: 110px;
            height: 75px;
            object-fit: contain;
        }

        .login-heading {
            color: #02060c;
            font-weight: 700;
        }

        .form-control {
            height: 48px;
        }

        .password-field {
            position: relative;
        }

        .password-field .form-control {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #6c757d;
            cursor: pointer;
        }

        .login-btn {
            background-color: #02060c;
            border: none;
            height: 48px;
            font-weight: 600;
        }

        .login-btn:hover {
            background-color: #091f3f;
        }
    </style>
</head>

<body>

    <main class="login-card">

        <div class="text-center mb-4">

            <img src="{{ asset('images/blogs.svg') }}"
                 alt="TechNotes Logo"
                 class="login-logo">

            <h2 class="login-heading mt-3">Admin Sign In</h2>

           
        </div>

        <form method="POST" action="/admin/login">
            @csrf

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mb-3">
                <label for="email" class="form-label fw-bold">
                    Email Address
                </label>

                <input type="email"
                       name="email"
                       id="email"
                       class="form-control"
                       placeholder="Enter your email address"
                       value="{{ old('email') }}"
                       required>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-bold">
                    Password
                </label>

                <div class="password-field">
                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control"
                           placeholder="Enter your password"
                           required>

                    <button type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Show password">

                        <i class="bi bi-eye" id="eyeIcon"></i>

                    </button>
                </div>
            </div>

            <button class="btn btn-primary login-btn w-100 text-white"
                    type="submit">
                Login
            </button>

        </form>

    </main>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {

            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (password.type === 'password') {
                password.type = 'text';
                eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                password.type = 'password';
                eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
            }

        });
    </script>

</body>
</html>
