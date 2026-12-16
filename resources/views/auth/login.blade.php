<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockWise | Admin Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f1f5f9;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            color: #1e3a5f;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .logo span {
            color: #f59e0b;
        }

        .logo p {
            color: #64748b;
            font-size: 14px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h2 {
            color: #1e293b;
            font-size: 22px;
            margin-bottom: 8px;
        }

        .heading p {
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #1e3a5f;
            box-shadow: 0 0 0 3px rgba(30,58,95,0.1);
        }

        /* PASSWORD SHOW/HIDE */
        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            cursor: pointer;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
        }

        .toggle-password:hover {
            color: #1e3a5f;
        }

        .toggle-password svg {
            width: 21px;
            height: 21px;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background: #1e3a5f;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
        }

        .login-btn:hover {
            background: #294f7c;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 25px;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="logo">
            <h1>STOCK<span>WISE</span></h1>
            <p>Motor Parts Inventory Management System</p>
        </div>

        <div class="heading">
            <h2>Welcome Back!</h2>
            <p>Sign in to access your administrator account.</p>
        </div>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        onclick="togglePasswordVisibility()"
                        aria-label="Show password"
                        aria-pressed="false"
                    >

                        <!-- Eye Icon -->
                        <svg id="eyeIcon"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/>

                            <circle cx="12" cy="12" r="3"/>

                        </svg>

                    </button>

                </div>
            </div>

            <button type="submit" class="login-btn">
                Sign In
            </button>

        </form>

        <div class="footer">
            &copy; {{ date('Y') }} StockWise. All Rights Reserved.
        </div>

    </div>

    <script>
        function togglePasswordVisibility() {

            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            const toggleButton = document.getElementById('togglePassword');

            if (password.type === 'password') {

                // Show password
                password.type = 'text';

                eyeIcon.innerHTML = `
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M3 3l18 18M10.58 10.59a2 2 0 002.83 2.83"/>

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M9.88 5.09A10.94 10.94 0 0112 4.75c6.25 0 9.75 7.25 9.75 7.25a17.5 17.5 0 01-3.12 3.91M6.61 6.61C3.75 8.47 2.25 12 2.25 12s3.5 7.25 9.75 7.25c1.4 0 2.67-.31 3.81-.81"/>
                `;

                toggleButton.setAttribute('aria-label', 'Hide password');
                toggleButton.setAttribute('aria-pressed', 'true');

            } else {

                // Hide password
                password.type = 'password';

                eyeIcon.innerHTML = `
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/>

                    <circle cx="12" cy="12" r="3"/>
                `;

                toggleButton.setAttribute('aria-label', 'Show password');
                toggleButton.setAttribute('aria-pressed', 'false');

            }
        }
    </script>

</body>
</html>