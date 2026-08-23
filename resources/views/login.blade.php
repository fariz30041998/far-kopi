<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - FAR KOPI</title>

    <!-- Font Awesome -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <!-- SB Admin 2 -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #08005c, #1600a8);
            font-family: Arial, sans-serif;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .login-container {
            width: 100%;
            max-width: 1200px;
            min-height: 680px;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
            display: flex;
        }

        /* =========================
           BAGIAN KIRI
        ========================= */

        .login-left {
            width: 50%;
            min-height: 680px;

            background-image:
                linear-gradient(
                    rgba(0, 0, 0, 0.25),
                    rgba(0, 0, 0, 0.70)
                ),
                url("{{ asset('img/far-kopi.jpg') }}");

            background-size: cover;
            background-position: center;

            position: relative;

            display: flex;
            flex-direction: column;
            justify-content: flex-end;

            padding: 50px;
            color: white;
        }

        .logo-kecil {
            position: absolute;
            top: 35px;
            left: 35px;

            width: 110px;
            height: 110px;

            object-fit: contain;

            background: white;
            border-radius: 15px;

            padding: 8px;
        }

        .brand-title {
            font-size: 42px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .brand-description {
            font-size: 18px;
            margin-bottom: 30px;
        }

        .features {
            display: flex;
            gap: 35px;
        }

        .feature {
            text-align: center;
        }

        .feature i {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .feature span {
            display: block;
            font-size: 13px;
        }


        /* =========================
           BAGIAN KANAN
        ========================= */

        .login-right {
            width: 50%;
            padding: 55px 70px;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-form {
            width: 100%;
            max-width: 430px;
        }

        .logo-login {
            width: 110px;
            height: 110px;

            object-fit: contain;

            display: block;
            margin: 0 auto 20px;
        }

        .welcome-title {
            text-align: center;
            font-size: 30px;
            font-weight: bold;
            color: #30364d;

            margin-bottom: 8px;
        }

        .welcome-text {
            text-align: center;
            color: #858796;
            margin-bottom: 30px;
        }

        .form-control-user {
            height: 55px;
            border-radius: 12px;
            padding-left: 20px;
            font-size: 15px;
        }

        .input-group-text {
            border-radius: 12px 0 0 12px;
            background: white;
        }

        .btn-login {
            width: 100%;
            height: 55px;

            border-radius: 12px;

            background: linear-gradient(
                90deg,
                #173cff,
                #4024d8
            );

            border: none;

            color: white;
            font-size: 17px;
            font-weight: bold;

            transition: 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(40, 50, 200, 0.3);
        }

        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin: 15px 0 25px;

            font-size: 14px;
        }

        .forgot-password {
            color: #2463eb;
            text-decoration: none;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 30px 0;
            color: #858796;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #ddd;
        }

        .divider span {
            padding: 0 15px;
        }

        .btn-other {
            width: 100%;
            height: 50px;

            border: 1px solid #ddd;
            border-radius: 12px;

            background: white;
            color: #444;

            margin-bottom: 12px;
        }

        .btn-other:hover {
            background: #f8f9fc;
        }

        .coffee-message {
            margin-top: 25px;
            padding: 18px;

            background: #f4f7ff;

            border-radius: 15px;

            display: flex;
            align-items: center;
            gap: 15px;
        }

        .coffee-message i {
            font-size: 35px;
            color: #1729bd;
        }

        .coffee-message strong {
            display: block;
            color: #30364d;
            font-size: 15px;
        }

        .coffee-message span {
            font-size: 13px;
            color: #858796;
        }

        .copyright {
            position: fixed;
            bottom: 10px;
            left: 0;
            width: 100%;

            text-align: center;
            color: rgba(255, 255, 255, 0.8);

            font-size: 13px;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {

            .login-container {
                max-width: 550px;
            }

            .login-left {
                display: none;
            }

            .login-right {
                width: 100%;
                padding: 45px 35px;
            }
        }

        @media (max-width: 500px) {

            .login-wrapper {
                padding: 15px;
            }

            .login-container {
                min-height: auto;
            }

            .login-right {
                padding: 40px 25px;
            }

            .welcome-title {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-container">

        <!-- =====================================
             KIRI
        ====================================== -->

        <div class="login-left">

            <!-- Logo FAR KOPI -->
            <img
                src="{{ asset('img/far-kopi-logo.png') }}"
                class="logo-kecil"
                alt="FAR KOPI"
            >

            <div>

                <div class="brand-title">
                    FAR KOPI
                </div>

                <div class="brand-description">
                    Kopi Berkualitas, Momen Bermakna.
                    <br>
                    Setiap tegukan, cerita baru dimulai.
                </div>

                <div class="features">

                    <div class="feature">
                        <i class="fas fa-coffee"></i>
                        <span>Kopi Berkualitas</span>
                    </div>

                    <div class="feature">
                        <i class="fas fa-heart"></i>
                        <span>Pelayanan Ramah</span>
                    </div>

                    <div class="feature">
                        <i class="fas fa-star"></i>
                        <span>Pengalaman Berkesan</span>
                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================
             KANAN
        ====================================== -->

        <div class="login-right">

            <div class="login-form">

                <!-- Logo -->
                <img
                    src="{{ asset('img/far-kopi-logo.png') }}"
                    class="logo-login"
                    alt="FAR KOPI"
                >

                <h1 class="welcome-title">
                    Selamat Datang Kembali!
                </h1>

                <p class="welcome-text">
                    Silakan login untuk melanjutkan ke sistem FAR KOPI
                </p>


                <!-- FORM LOGIN -->

                <form method="POST" action="#">

                    @csrf

                    <!-- EMAIL -->

                    <div class="form-group">

                        <div class="input-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                            </div>

                            <input
                                type="email"
                                name="email"
                                class="form-control form-control-user"
                                placeholder="Email atau Username"
                                required
                            >

                        </div>

                    </div>


                    <!-- PASSWORD -->

                    <div class="form-group">

                        <div class="input-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                            </div>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control form-control-user"
                                placeholder="Password"
                                required
                            >

                        </div>

                    </div>


                    <!-- OPTIONS -->

                    <div class="login-options">

                        <div>
                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                            >

                            <label for="remember">
                                Ingat saya
                            </label>
                        </div>

                        <a href="#" class="forgot-password">
                            Lupa password?
                        </a>

                    </div>


                    <!-- LOGIN -->

                    <button
                        type="submit"
                        class="btn btn-login"
                    >

                        <i class="fas fa-sign-in-alt mr-2"></i>

                        Login

                    </button>

                </form>


                <!-- DIVIDER -->

                <div class="divider">
                    <span>atau masuk dengan</span>
                </div>


                <!-- GOOGLE -->

                <button class="btn btn-other">

                    <i class="fab fa-google mr-2 text-danger"></i>

                    Lanjutkan dengan Google

                </button>


                <!-- ADMIN -->

                <button class="btn btn-other">

                    <i class="fas fa-user-shield mr-2"></i>

                    Login sebagai Admin

                </button>


                <!-- COFFEE MESSAGE -->

                <div class="coffee-message">

                    <i class="fas fa-mug-hot"></i>

                    <div>

                        <strong>
                            Nikmati hari, nikmati kopi ☕
                        </strong>

                        <span>
                            FAR KOPI selalu ada untukmu.
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<div class="copyright">
    © 2026 FAR KOPI. Semua Hak Dilindungi.
</div>


</body>

</html>