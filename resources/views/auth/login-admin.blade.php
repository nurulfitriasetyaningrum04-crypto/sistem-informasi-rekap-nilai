<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Sistem Informasi Diploma Unggul</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #6f42c1;
            --primary-dark: #5a32a3;
            --text: #2d3436;
        }

        body {
            background: linear-gradient(135deg, var(--primary), #4b2d8a);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 20px;
        }

        .container-login {
            width: 100%;
            max-width: 450px;
        }

        .header-box {
            background: rgba(255,255,255,0.95);
            padding: 20px;
            border-radius: 14px;
            text-align: center;
            margin-bottom: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .header-box h4 {
            margin: 0;
            font-weight: 800;
            color: var(--primary);
            text-transform: uppercase;
            line-height: 1.3;
        }

        .header-box p {
            margin: 5px 0 0;
            font-weight: 700;
            color: #555;
            font-size: 0.95rem;
        }

        .login-card {
            background: #fff;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        }

        .login-title {
            text-align: center;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 25px;
        }

        .input-group {
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #ddd;
        }

        .input-group:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(111,66,193,0.15);
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: var(--primary);
        }

        .form-control {
            border: none;
            padding: 12px;
        }

        .form-control:focus {
            box-shadow: none;
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-pass {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa;
        }

        .toggle-pass:hover {
            color: var(--primary);
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: var(--primary);
            border: none;
            color: #fff;
            font-weight: 700;
            border-radius: 8px;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }
    </style>
</head>

<body>

<div class="container-login">

    <!-- HEADER -->
    <div class="header-box">
        <h4><b>SISTEM INFORMASI DIPLOMA UNGGUL</b></h4>
        <p><b>Prodi D3 Teknik Informatika</b></p>
    </div>

    <!-- LOGIN CARD -->
    <div class="login-card">
        <h2 class="login-title">MASUK ADMIN</h2>

        <form method="POST" action="{{ route('login.admin.process') }}" autocomplete="off">
            @csrf

            <div class="mb-3">
                <label class="form-label">NIP Admin</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-user-shield"></i>
                    </span>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan NIP Admin"
                        autocomplete="off"
                        required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Kata Sandi</label>

                <div class="password-wrapper">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>

                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Masukkan Password"
                            autocomplete="new-password"
                            required>

                        <span class="input-group-text"
                                onclick="togglePassword()"
                                style="cursor:pointer;">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </span>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-login">Masuk</button>
        </form>
    </div>

</div>

    <script>
    function togglePassword(){
        const pass = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');

        if(pass.type === 'password'){
            pass.type = 'text';
            icon.classList.replace('fa-eye','fa-eye-slash');
        } else {
            pass.type = 'password';
            icon.classList.replace('fa-eye-slash','fa-eye');
        }
    }
    </script>

</body>
</html>