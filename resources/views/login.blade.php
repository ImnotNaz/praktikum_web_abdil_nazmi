<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Login Inventaris</title>

    <!-- Font Awesome -->
    <link href="{{ asset('sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900"
        rel="stylesheet">

    <!-- SB Admin CSS -->
    <link href="{{ asset('sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #224abe);
            min-height: 100vh;
        }

        .login-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .logo-section {
            background: #f8f9fc;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .logo-section img {
            max-width: 80%;
            height: auto;
        }

        .login-form {
            padding: 50px;
        }

        .login-title {
            font-size: 28px;
            font-weight: 700;
            color: #4e73df;
            margin-bottom: 10px;
        }

        .login-subtitle {
            color: #858796;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-control-user {
            border-radius: 50px;
            padding: 24px 20px;
            font-size: 14px;
        }

        .btn-login {
            border-radius: 50px;
            padding: 12px;
            font-weight: 600;
            font-size: 15px;
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            color: #858796;
            font-size: 13px;
        }

        .card {
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-10">

                <div class="card login-card my-5">

                    <div class="card-body p-0">

                        <div class="row">

                            <!-- Logo -->
                            <div class="col-lg-6 d-none d-lg-flex logo-section">

                                <img src="{{ asset('sbadmin/logo.png') }}" alt="Logo Inventaris">

                            </div>

                            <!-- Form Login -->
                            <div class="col-lg-6">

                                <div class="login-form">

                                    <div class="text-center">

                                        <h1 class="login-title">
                                            LOGIN INVENTARIS
                                        </h1>

                                        <p class="login-subtitle">
                                            Silakan login menggunakan akun Anda
                                        </p>

                                    </div>

                                    @if(session('error'))
                                        <div class="alert alert-danger">
                                            {{ session('error') }}
                                        </div>
                                    @endif

                                    <form action="/login" method="POST">

                                        @csrf

                                        <div class="form-group">

                                            <input
                                                type="text"
                                                name="username"
                                                class="form-control form-control-user"
                                                placeholder="Masukkan Username"
                                                required>

                                        </div>

                                        <div class="form-group">

                                            <input
                                                type="password"
                                                name="password"
                                                class="form-control form-control-user"
                                                placeholder="Masukkan Password"
                                                required>

                                        </div>

                                        <button
                                            type="submit"
                                            class="btn btn-primary btn-login btn-block">

                                            <i class="fas fa-sign-in-alt mr-2"></i>
                                            Login

                                        </button>

                                    </form>

                                    <div class="footer-text">
                                        © {{ date('Y') }} Sistem Inventaris
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- JQuery -->
    <script src="{{ asset('sbadmin/vendor/jquery/jquery.min.js') }}"></script>

    <!-- Bootstrap -->
    <script src="{{ asset('sbadmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- JQuery Easing -->
    <script src="{{ asset('sbadmin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- SB Admin JS -->
    <script src="{{ asset('sbadmin/js/sb-admin-2.min.js') }}"></script>

</body>

</html>