<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — Inventory & POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            padding: 1rem;
        }
        .register-wrapper {
            width: 100%;
            max-width: 900px;
            animation: slideUp .5s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Role Selector Cards */
        .role-selector {
            display: flex; gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .role-card {
            flex: 1;
            background: #fff;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.75rem 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all .3s cubic-bezier(.4,0,.2,1);
            position: relative;
            overflow: hidden;
        }
        .role-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: transparent;
            transition: background .3s ease;
        }
        .role-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,.12);
        }
        .role-card.selected {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,.2), 0 12px 24px rgba(99,102,241,.15);
            transform: translateY(-4px);
        }
        .role-card.selected::before {
            background: linear-gradient(90deg, #6366f1, #0ea5e9);
        }
        .role-card .role-icon {
            width: 64px; height: 64px;
            border-radius: 16px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            margin-bottom: .75rem;
            transition: all .3s ease;
        }
        .role-card:hover .role-icon {
            transform: scale(1.1);
        }
        .role-card.admin-card .role-icon {
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            color: #6366f1;
        }
        .role-card.cashier-card .role-icon {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #059669;
        }
        .role-card h5 { font-weight: 700; font-size: 1.05rem; margin-bottom: .25rem; }
        .role-card p { font-size: .78rem; color: #64748b; margin: 0; }
        .role-card .check-badge {
            position: absolute; top: .75rem; right: .75rem;
            width: 24px; height: 24px; border-radius: 50%;
            background: #6366f1; color: #fff;
            display: none; align-items: center; justify-content: center;
            font-size: .7rem;
            animation: popIn .3s ease;
        }
        .role-card.selected .check-badge { display: flex; }
        @keyframes popIn {
            from { transform: scale(0); }
            to { transform: scale(1); }
        }

        /* Form Card */
        .form-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,.3);
            overflow: hidden;
        }
        .form-header {
            background: linear-gradient(135deg, #6366f1, #0ea5e9);
            padding: 1.75rem 2rem 1.25rem;
            text-align: center;
            color: #fff;
        }
        .form-header .logo {
            width: 50px; height: 50px;
            background: rgba(255,255,255,.2);
            border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            margin-bottom: .5rem;
            backdrop-filter: blur(10px);
        }
        .form-header h3 { margin: 0; font-weight: 700; font-size: 1.2rem; }
        .form-header p { margin: .15rem 0 0; font-size: .78rem; opacity: .85; }
        .form-body { padding: 1.75rem 2rem; }
        .form-floating .form-control {
            border-radius: 10px; border-color: #e2e8f0;
        }
        .form-floating .form-control:focus {
            border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,.15);
        }
        .btn-register {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border: none; color: #fff;
            padding: .7rem; font-weight: 600;
            border-radius: 10px; width: 100%;
            font-size: .95rem;
            transition: transform .15s, box-shadow .15s;
        }
        .btn-register:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(99,102,241,.4);
            color: #fff;
        }
        .btn-register:active { transform: scale(.98); }
        .login-link {
            text-align: center; margin-top: 1rem;
            font-size: .85rem; color: #94a3b8;
        }
        .login-link a { color: #fff; font-weight: 600; text-decoration: none; }
        .login-link a:hover { text-decoration: underline; }

        @media (max-width: 576px) {
            .role-selector { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        {{-- Step 1: Role Selection --}}
        <h4 style="color:#fff; font-weight:700; text-align:center; margin-bottom:.25rem;">Create Your Account</h4>
        <p style="color:#94a3b8; text-align:center; font-size:.88rem; margin-bottom:1.25rem;">Select your role to get started</p>

        <div class="role-selector">
            <div class="role-card admin-card {{ $role === 'admin' ? 'selected' : '' }}" onclick="selectRole('admin')">
                <div class="check-badge"><i class="bi bi-check-lg"></i></div>
                <div class="role-icon"><i class="bi bi-shield-lock-fill"></i></div>
                <h5>Admin</h5>
                <p>Full access — manage products, view reports, and run the POS</p>
            </div>
            <div class="role-card cashier-card {{ $role === 'cashier' ? 'selected' : '' }}" onclick="selectRole('cashier')">
                <div class="check-badge"><i class="bi bi-check-lg"></i></div>
                <div class="role-icon"><i class="bi bi-person-badge-fill"></i></div>
                <h5>Cashier</h5>
                <p>Limited access — process sales through the Point of Sale</p>
            </div>
        </div>

        {{-- Step 2: Registration Form --}}
        <div class="form-card">
            <div class="form-header">
                <div class="logo"><i class="bi bi-box-seam"></i></div>
                <h3>Inventory & POS</h3>
                <p>Fill in your details below</p>
            </div>
            <div class="form-body">
                @if($errors->any())
                    <div class="alert alert-danger py-2 px-3" style="border-radius:10px; font-size:.83rem;">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        @foreach($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf
                    <input type="hidden" name="role" id="roleInput" value="{{ $role }}">

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="name" name="name"
                               placeholder="John Doe" value="{{ old('name') }}" required autofocus>
                        <label for="name"><i class="bi bi-person me-1"></i> Full Name</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control" id="email" name="email"
                               placeholder="name@example.com" value="{{ old('email') }}" required>
                        <label for="email"><i class="bi bi-envelope me-1"></i> Email Address</label>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="Password" required>
                                <label for="password"><i class="bi bi-lock me-1"></i> Password</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                                       placeholder="Confirm Password" required>
                                <label for="password_confirmation"><i class="bi bi-lock-fill me-1"></i> Confirm</label>
                            </div>
                        </div>
                    </div>

                    {{-- Role visual indicator --}}
                    <div class="d-flex align-items-center gap-2 mb-3 p-2 rounded-3" id="roleIndicator"
                         style="background:#f0f9ff; border:1px solid #bae6fd; font-size:.82rem;">
                        <i class="bi bi-info-circle text-primary"></i>
                        <span>Registering as: <strong id="roleLabel" style="text-transform:capitalize;">{{ $role }}</strong></span>
                    </div>

                    <button type="submit" class="btn btn-register">
                        <i class="bi bi-person-plus me-1"></i> Create Account
                    </button>
                </form>

                <div class="login-link mt-3" style="color:#64748b;">
                    Already have an account?
                    <a href="{{ route('login') }}" style="color:#6366f1;">Sign In</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectRole(role) {
            // Update hidden input
            document.getElementById('roleInput').value = role;
            document.getElementById('roleLabel').textContent = role;

            // Toggle selected class with animation
            document.querySelectorAll('.role-card').forEach(card => {
                card.classList.remove('selected');
            });
            const target = role === 'admin' ? '.admin-card' : '.cashier-card';
            document.querySelector(target).classList.add('selected');

            // Update role indicator style
            const indicator = document.getElementById('roleIndicator');
            if (role === 'admin') {
                indicator.style.background = '#e0e7ff';
                indicator.style.borderColor = '#c7d2fe';
            } else {
                indicator.style.background = '#d1fae5';
                indicator.style.borderColor = '#a7f3d0';
            }
        }
    </script>
</body>
</html>
