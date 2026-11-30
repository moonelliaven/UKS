<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | UKS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f3f4f8;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .06);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            color: #1e2133;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #85899a;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #31344b;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #dddfe7;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            background: white;
        }

        input:focus, select:focus {
            border-color: #7886b8;
        }

        .error {
            color: #dc3545;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .login-button {
            width: 100%;
            padding: 13px;
            background: #31344b;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .login-button:hover {
            background: #1e2133;
        }

        .login-footer {
            text-align: center;
            color: #a0a2ad;
            font-size: 11px;
            margin-top: 25px;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-header">
            <h2>Login UKS</h2>
            <p>Silakan masuk ke akun Anda</p>
        </div>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.authenticate') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="identifier">NISN / Username</label>
                <input
                    type="text"
                    name="identifier"
                    id="identifier"
                    placeholder="Masukkan NISN atau username"
                    value="{{ old('identifier') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="login-button">
                Masuk
            </button>

        </form>

        <div class="login-footer">
            UKS Management System
        </div>

    </div>

</body>
</html>