
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Arsip SP2D</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
            background: #eef3f9;
        }

        .login-container {
            width: 900px;
            min-height: 500px;
            display: flex;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.10);
        }

        .login-left {
            width: 45%;
            background: linear-gradient(135deg, #174b91, #2879c7);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .login-left img {
            width: 110px;
            height: 125px;
            object-fit: contain;
            margin-bottom: 20px;
        }

        .login-left h2 {
            font-size: 23px;
            margin-bottom: 12px;
        }

        .login-left p {
            font-size: 13px;
            line-height: 1.7;
            color: #e2edff;
        }

        .login-right {
            width: 55%;
            padding: 55px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h1 {
            font-size: 27px;
            color: #263b5e;
            margin-bottom: 8px;
        }

        .login-description {
            color: #888;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            color: #333;
            margin-bottom: 9px;
            font-weight: bold;
        }

        .input-box {
            display: flex;
            align-items: center;
            border: 1px solid #dce2ea;
            border-radius: 6px;
            padding: 0 13px;
            height: 45px;
        }

        .input-box i {
            color: #888;
            margin-right: 10px;
        }

        .input-box input {
            width: 100%;
            border: none;
            outline: none;
            font-size: 13px;
        }

        .login-button {
            width: 100%;
            height: 45px;
            border: none;
            border-radius: 6px;
            background: #174b91;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
        }

        .login-button:hover {
            background: #2879c7;
        }

        .login-footer {
            text-align: center;
            font-size: 11px;
            color: #999;
            margin-top: 30px;
        }

        @media (max-width: 700px) {
            .login-container {
                width: 90%;
                flex-direction: column;
            }

            .login-left, .login-right {
                width: 100%;
            }

            .login-left {
                padding: 30px;
            }

            .login-right {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-left">
            <img src="/images/logo-palembang.png" alt="Logo Kota Palembang">

            <h2>ARSIP SP2D</h2>

            <p>
                BPKAD KOTA PALEMBANG
                <br><br>
                Aplikasi pencatatan dan penyimpanan
                arsip SP2D secara digital.
            </p>
        </div>

        <div class="login-right">

            <h1>Selamat Datang</h1>

            <p class="login-description">
                Silakan masuk untuk mengakses pengelolaan arsip SP2D.
            </p>

            <form action="/login" method="POST">
                @csrf
                @if ($errors->any())
                <p style="color: red; font-size: 13px; margin-bottom: 15px;">
                    {{ $errors->first() }}
                </p>
                @endif
                <div class="form-group">
                    <label>Username</label>
                    <div class="input-box">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="username" placeholder="Masukkan username" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-box">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" placeholder="Masukkan password" required>
                    </div>
                </div>

                <button type="submit" class="login-button">
                    Masuk
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="login-footer">
                © BPKAD Kota Palembang
            </div>

        </div>

    </div>

</body>
</html>
