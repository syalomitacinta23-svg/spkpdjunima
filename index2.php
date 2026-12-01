<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Login Admin - Kenaikan Pangkat</title>

    <!-- Custom fonts for this template-->
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #3b82f6 100%);
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .login-card {
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.25);
            border: none;
        }

        .login-brand {
            background: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 2.5rem !important;
            text-align: center;
            border-right: 1px solid #eef1f6;
        }

        .login-brand img {
            width: 210px;
            height: auto;
            margin-bottom: 1.75rem;
        }

        .login-brand .brand-kicker {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 0.35rem;
        }

        .login-brand .brand-title {
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: 0.01em;
            color: #1e3a8a;
            text-transform: uppercase;
            line-height: 1.55;
        }

        .login-form-side {
            padding: 3.5rem 4.5rem 3.5rem 5.5rem !important;
        }

        .login-form-side h1 {
            font-weight: 800;
            color: #1e293b;
        }

        .login-form-side .subtitle {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }

        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: #eff6ff;
            color: #1e3a8a;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 0.35rem 0.8rem;
            border-radius: 999px;
            margin-bottom: 1.25rem;
        }

        .input-group-login {
            position: relative;
            margin-bottom: 1.1rem;
        }

        .input-group-login i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .input-group-login input {
            padding-left: 2.75rem;
            height: 3.1rem;
            border-radius: 0.6rem;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 0.95rem;
        }

        .input-group-login input:focus {
            border-color: #2563eb;
            background: #fff;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }

        .btn-login {
            height: 3.1rem;
            border-radius: 0.6rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            background: #1e3a8a;
            border: none;
            transition: background 0.2s ease, transform 0.1s ease;
        }

        .btn-login:hover {
            background: #1e40af;
            transform: translateY(-1px);
        }

        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
        }

        .login-footer a {
            color: #64748b;
            font-size: 0.9rem;
            text-decoration: none;
        }

        .login-footer a:hover {
            color: #1e3a8a;
            text-decoration: underline;
        }

        @media (max-width: 991.98px) {
            .login-brand {
                border-right: none;
                border-bottom: 1px solid #eef1f6;
            }
        }
    </style>

</head>

<body>

    <div class="login-wrapper">
        <div class="container">

            <!-- Outer Row -->
            <div class="row justify-content-center">

                <div class="col-xl-10 col-lg-12 col-md-9">

                    <div class="card login-card my-5">
                        <div class="card-body p-0">
                            <!-- Nested Row within Card Body -->
                            <div class="row no-gutters">
                                <div class="col-lg-5 login-brand">
                                    <img src="assets/logo.png" alt="Logo UNIMA">
                                    <div class="brand-kicker">Sistem Informasi</div>
                                    <div class="brand-title">
                                        Pengajuan Kenaikan Pangkat &amp; Jabatan<br>
                                        Universitas Negeri Manado
                                    </div>
                                </div>
                                <div class="col-lg-7 login-form-side">
                                    <div class="admin-badge">
                                        <i class="fas fa-user-shield"></i> Halaman Admin
                                    </div>
                                    <h1 class="h3 mb-1">Selamat Datang Kembali</h1>
                                    <p class="subtitle">Masuk menggunakan akun admin Anda</p>

                                    <form class="user" method="post" action="cek_login2.php">
                                        <div class="input-group-login">
                                            <i class="fas fa-user"></i>
                                            <input type="text" name="username" class="form-control"
                                                placeholder="Masukkan Username..." required autofocus>
                                        </div>
                                        <div class="input-group-login">
                                            <i class="fas fa-lock"></i>
                                            <input type="password" name="password" class="form-control"
                                                placeholder="Masukkan Password..." required>
                                        </div>
                                        <button type="submit" class="btn btn-login btn-block text-white">
                                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                                        </button>
                                    </form>

                                    <div class="login-footer">
                                        <a href="index.php">
                                            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Halaman Utama
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="assets/js/sb-admin-2.min.js"></script>

</body>

</html>