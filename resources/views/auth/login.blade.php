<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Inventory & POS</title>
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
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,.3);
            overflow: hidden;
            animation: slideUp .5s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .login-header {
            background: linear-gradient(135deg, #6366f1, #0ea5e9);
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            color: #fff;
        }
        .login-header .logo {
            width: 56px; height: 56px;
            background: rgba(255,255,255,.2);
            border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            margin-bottom: .75rem;
            backdrop-filter: blur(10px);
        }
        .login-header h3 { margin: 0; font-weight: 700; font-size: 1.35rem; }
        .login-header p { margin: .25rem 0 0; font-size: .8rem; opacity: .85; }
        .login-body { padding: 2rem; }
        .form-floating .form-control {
            border-radius: 10px; border-color: #e2e8f0;
        }
        .form-floating .form-control:focus {
            border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,.15);
        }
        .btn-login {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border: none; color: #fff;
            padding: .7rem; font-weight: 600;
            border-radius: 10px; width: 100%;
            font-size: .95rem;
            transition: transform .15s, box-shadow .15s;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(99,102,241,.4);
            color: #fff;
        }
        .demo-info {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 10px;
            padding: .75rem 1rem;
            font-size: .78rem;
            color: #0c4a6e;
        }
        .demo-info strong { font-weight: 600; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <div class="logo"><i class="bi bi-box-seam"></i></div>
            <h3>Inventory & POS</h3>
            <p>Sign in to your account</p>
        </div>
        <div class="login-body">
            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="alert alert-danger py-2 px-3" style="border-radius:10px; font-size:.83rem;">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Success Messages --}}
            @if(session('success'))
                <div class="alert alert-success py-2 px-3" style="border-radius:10px; font-size:.83rem;">
                    <i class="bi bi-check-circle me-1"></i>
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email"
                           placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                    <label for="email"><i class="bi bi-envelope me-1"></i> Email address</label>
                </div>
                <div class="form-floating mb-4">
                    <input type="password" class="form-control" id="password" name="password"
                           placeholder="Password" required>
                    <label for="password"><i class="bi bi-lock me-1"></i> Password</label>
                </div>
                <button type="submit" class="btn btn-login mb-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                </button>
            </form>

            {{-- <div class="demo-info">
                <strong><i class="bi bi-info-circle me-1"></i> Demo Accounts:</strong><br>
                Admin: <code>admin@pos.com</code> / <code>password</code><br>
                Cashier: <code>cashier@pos.com</code> / <code>password</code>
            </div> --}}

            <div class="text-center mt-3" style="font-size:.85rem; color:#64748b;">
                Don't have an account?<br>
                <a href="{{ route('register', ['role' => 'admin']) }}" style="color:#6366f1; font-weight:600; text-decoration:none;">
                    Sign up as Admin
                </a>
                &nbsp;·&nbsp;
                <a href="{{ route('register', ['role' => 'cashier']) }}" style="color:#059669; font-weight:600; text-decoration:none;">
                    Sign up as Cashier
                </a>
            </div>
        </div>
    </div>
</body>
</html>
