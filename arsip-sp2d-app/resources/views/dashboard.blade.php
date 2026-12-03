
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip SP2D | BPKAD Palembang</title>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            display: flex;
            color: #333;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #263b80;
            color: white;
            position: fixed;
            padding: 20px 15px;
        }


        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            margin-bottom: 35px;
            text-decoration: none;
        }

        .logo img {
            width: 48px;
            height: 58px;
            object-fit: contain;
            display: block;
            flex-shrink: 0;
        }

        .logo span {
            font-size: 17px;
            font-weight: bold;
            color: #ffffff;
        }

        .logo small {
            display: block;
            font-size: 9px;
            font-weight: normal;
            margin-top: 5px;
            color: #ffffff;
        }


        .menu-title {
            font-size: 11px;
            color: #b9c7ee;
            margin: 20px 10px 10px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: white;
            text-decoration: none;
            padding: 13px 12px;
            border-radius: 5px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .menu a i {
            width: 19px;
            text-align: center;
            font-size: 15px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 12px;
            border-radius: 5px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #405da9;
        }


/* WELCOME DASHBOARD */
        .main {
            margin-left: 250px;
            padding: 30px;
        }
        
        .header {
            margin-bottom: 25px;
        }
        
        .header h2 {
            font-size: 23px;
            margin-bottom: 5px;
            color: #263b5e;
        }
        
        .header p {
            font-size: 13px;
            color: #777;
        }
        
        .welcome-card {
            background: linear-gradient(120deg, #174b91, #2879c7);
            color: white;
            padding: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 260px;
            overflow: hidden;
        }
        
        .welcome-text {
            max-width: 650px;
        }
        
        .welcome-label {
            font-size: 12px;
            letter-spacing: 1px;
            color: #d5e7ff;
        }
        
        .welcome-text h1 {
            font-size: 32px;
            margin: 15px 0 8px;
        }
        
        .welcome-text h3 {
            font-size: 18px;
            margin-bottom: 15px;
        }
        
        .welcome-text p {
            font-size: 13px;
            line-height: 1.8;
            color: #e5efff;
            margin-bottom: 22px;
        }
        
        .welcome-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: #174b91;
            padding: 11px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }
        
        .welcome-button:hover {
            background: #e8f1ff;
        }
        
        .welcome-icon {
            font-size: 115px;
            color: rgba(255, 255, 255, 0.18);
            padding: 20px;
        }
        
        .info-section {
            margin-top: 30px;
        }
        
        .info-section h3 {
            font-size: 18px;
            color: #263b5e;
            margin-bottom: 8px;
        }
        
        .info-section > p {
            font-size: 13px;
            color: #777;
            margin-bottom: 20px;
        }
        
        .info-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }
        
        .info-card {
            background: white;
            padding: 22px;
            border-radius: 8px;
            border: 1px solid #e8edf3;
        }
        
        .info-card i {
            font-size: 25px;
            color: #2879c7;
            margin-bottom: 15px;
        }
        
        .info-card h4 {
            font-size: 14px;
            color: #263b5e;
            margin-bottom: 8px;
        }
        
        .info-card p {
            font-size: 12px;
            color: #777;
            line-height: 1.6;
        }
        
        .logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            border: none;
            background: transparent;
            color: #dc3545;
            font-size: 14px;
            text-align: left;
            cursor: pointer;
            border-radius: 8px;
        }

.logout-button:hover {
    background: #fff0f0;
}
    </style>
</head>

<body>

    <aside class="sidebar">

       <a href="/dashboard" class="logo">
            <img src="/images/logo-palembang.png" alt="Logo Kota Palembang">

        <span>
            ARSIP SP2D
        <small>BPKAD KOTA PALEMBANG</small>
        </span>
    </a>

        <div class="menu">
            <p class="menu-title">MENU UTAMA</p>

            <a href="/" class="active">
                <i class="fa-solid fa-gauge-high"></i>
                Dashboard
            </a>

            <a href="#">
                <i class="fa-solid fa-folder-open"></i>
                Data Arsip SP2D
            </a>

            <a href="#">
                <i class="fa-solid fa-file-circle-plus"></i>
                Tambah Arsip
            </a>

            <p class="menu-title">LAPORAN</p>

            <a href="#">
                <i class="fa-solid fa-file-lines"></i>
                Laporan Arsip
            </a>

            <p class="menu-title">PENGATURAN</p>

            <a href="#">
                <i class="fa-solid fa-gear"></i>
                Pengaturan
            </a>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </button>
            </form>

        </div>
    </aside>

    <main class="main">

        <div class="header">
        <h2>Dashboard</h2>
        <p>Sistem Informasi Arsip SP2D</p>
    </div>

    <div class="welcome-card">
        <div class="welcome-text">
            <span class="welcome-label">BPKAD KOTA PALEMBANG</span>

            <h1>Selamat Datang!</h1>

            <h3>Sistem Informasi Arsip SP2D</h3>

            <p>
                Selamat datang di Sistem Informasi Arsip SP2D
                BPKAD Kota Palembang. Sistem ini dirancang untuk
                membantu proses pencatatan, penyimpanan, dan
                pengelolaan arsip SP2D secara digital agar lebih
                mudah, terstruktur, dan efisien.
            </p>

            <a href="#" class="welcome-button">
                Mulai Kelola Arsip
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="welcome-icon">
            <i class="fa-solid fa-folder-open"></i>
        </div>
    </div>

    <div class="info-section">
        <h3>Informasi Sistem</h3>
        <p>
            Gunakan menu di sebelah kiri untuk mengakses fitur
            pengelolaan arsip SP2D.
        </p>

        <div class="info-cards">

            <div class="info-card">
                <i class="fa-solid fa-folder"></i>
                <h4>Data Arsip SP2D</h4>
                <p>Melihat dan mengelola data arsip SP2D.</p>
            </div>

            <div class="info-card">
                <i class="fa-solid fa-file-circle-plus"></i>
                <h4>Tambah Arsip</h4>
                <p>Melakukan pencatatan arsip SP2D baru.</p>
            </div>

            <div class="info-card">
                <i class="fa-solid fa-file-lines"></i>
                <h4>Laporan Arsip</h4>
                <p>Melihat laporan pencatatan arsip SP2D.</p>
            </div>

        </div>
    </div>

    </main>

</body>
</html>
