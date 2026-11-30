```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | UKS Management</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
            align-items: center;
            justify-content: center;
            background: #eef0f5;
            padding: 30px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            aspect-ratio: 4 / 3;
            max-height: 750px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(32, 38, 59, .10);
        }

        /* LEFT SIDE */

        .login-banner {
            background: #20263b;
            color: white;
            padding: 55px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-banner::before {
            content: '';
            position: absolute;
            width: 350px;
            height: 350px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            right: -130px;
            top: 100px;
        }

        .login-banner::after {
            content: '';
            position: absolute;
            width: 250px;
            height: 250px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            right: -80px;
            top: 150px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            position: relative;
            z-index: 1;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            background: #7886b8;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .brand h3 {
            font-size: 16px;
            font-weight: 700;
        }

        .brand p {
            font-size: 10px;
            color: #aeb5cc;
            margin-top: 4px;
        }

        .banner-content {
            position: relative;
            z-index: 1;
        }

        .banner-content .tag {
            display: inline-block;
            padding: 7px 12px;
            background: rgba(255,255,255,.1);
            border-radius: 5px;
            color: #c2cae4;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 22px;
        }

        .banner-content h1 {
            font-size: clamp(28px, 3vw, 38px);
            line-height: 1.3;
            margin-bottom: 18px;
            font-weight: 700;
        }

        .banner-content h1 span {
            color: #9eacd9;
        }

        .banner-content > p {
            font-size: 12px;
            line-height: 1.9;
            color: #b0b7ca;
            max-width: 310px;
        }

        .banner-decoration {
            width: 100%;
            height: 110px;
            margin-top: 35px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .decoration-box {
            height: 85px;
            width: 85px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 14px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            color: #aab7e3;
            background: rgba(255,255,255,.04);
        }

        .banner-footer {
            font-size: 10px;
            color: #8993ad;
            position: relative;
            z-index: 1;
        }

        /* RIGHT SIDE */

        .login-form-section {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px;
        }

        .login-form {
            width: 100%;
            max-width: 340px;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading .subtitle {
            color: #7886b8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .form-heading h2 {
            color: #20263b;
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .form-heading p {
            color: #9297a7;
            font-size: 12px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #31344b;
            margin-bottom: 10px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9da3b5;
            font-size: 14px;
        }

        .input-wrapper input {
            width: 100%;
            height: 47px;
            padding: 0 15px 0 43px;
            border: 1px solid #e2e4eb;
            border-radius: 8px;
            outline: none;
            font-size: 12px;
            color: #31344b;
            background: #fafbfc;
            transition: .2s;
        }

        .input-wrapper input:focus {
            border-color: #7886b8;
            background: white;
            box-shadow: 0 0 0 3px rgba(120,134,184,.10);
        }

        .input-wrapper input::placeholder {
            color: #b2b5c0;
        }

        .error {
            padding: 12px;
            background: #fff1f1;
            color: #d94b4b;
            border-radius: 7px;
            font-size: 11px;
            margin-bottom: 20px;
        }

        .login-button {
            width: 100%;
            height: 47px;
            border: none;
            border-radius: 8px;
            background: #31344b;
            color: white;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            margin-top: 5px;
        }

        .login-button:hover {
            background: #20263b;
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(32,38,59,.15);
        }

        .login-button i {
            margin-left: 8px;
        }

        .form-footer {
            text-align: center;
            font-size: 10px;
            color: #a4a8b4;
            margin-top: 30px;
            line-height: 1.8;
        }

        @media (max-width: 700px) {
            body {
                padding: 18px;
            }

            .login-wrapper {
                max-width: 430px;
                aspect-ratio: auto;
                max-height: none;
                grid-template-columns: 1fr;
            }

            .login-banner {
                padding: 30px;
                min-height: 220px;
            }

            .banner-content {
                margin-top: 35px;
            }

            .banner-content h1 {
                font-size: 26px;
            }

            .banner-content > p,
            .banner-decoration,
            .banner-footer {
                display: none;
            }

            .login-form-section {
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <!-- LEFT BANNER -->
        <div class="login-banner">

            <div class="brand">
                <div class="brand-icon">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>

                <div>
                    <h3>UKS Management</h3>
                    <p>School Health Information System</p>
                </div>
            </div>

            <div class="banner-content">
                <span class="tag">HEALTHY SCHOOL ENVIRONMENT</span>

                <h1>
                    Your Health,<br>
                    Our <span>Priority.</span>
                </h1>

                <p>
                    Sistem informasi pengelolaan Unit Kesehatan Sekolah
                    untuk mendukung pelayanan kesehatan yang lebih
                    terorganisir dan efisien.
                </p>

                <div class="banner-decoration">
                    <div class="decoration-box">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>

                    <div class="decoration-box">
                        <i class="fa-solid fa-notes-medical"></i>
                    </div>

                    <div class="decoration-box">
                        <i class="fa-solid fa-stethoscope"></i>
                    </div>
                </div>
            </div>

            <div class="banner-footer">
                &copy; {{ date('Y') }} UKS Management System. All rights reserved.
            </div>

        </div>

        <!-- RIGHT LOGIN FORM -->
        <div class="login-form-section">

            <div class="login-form">

                <div class="form-heading">
                    <div class="subtitle">Welcome Back</div>
                    <h2>Login</h2>
                    <p>Silakan masuk menggunakan akun yang telah terdaftar.</p>
                </div>

                @if ($errors->any())
                    <div class="error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.authenticate') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="identifier">NISN / Username</label>

                        <div class="input-wrapper">
                            <i class="fa-solid fa-user"></i>
                            <input
                                type="text"
                                name="identifier"
                                id="identifier"
                                placeholder="Masukkan NISN atau username"
                                value="{{ old('identifier') }}"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>

                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock"></i>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Masukkan password"
                                required
                            >
                        </div>
                    </div>

                    <button type="submit" class="login-button">
                        Masuk ke Dashboard
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                </form>

                <div class="form-footer">
                    UKS Management System<br>
                    Secure Access Portal
                </div>

            </div>

        </div>

    </div>

</body>
</html>
```