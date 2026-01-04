<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang | SMPN 1 Kesamben</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #eaf2ff, #f8fbff);
            color: #0f172a;
        }

        /* =====================
           TOP ACTION BUTTON
        ===================== */
        .top-actions {
            position: fixed;
            top: 20px;
            right: 25px;
            display: flex;
            gap: 12px;
            z-index: 1000;
        }

        .top-actions a {
            padding: 10px 18px;
            background: white;
            border-radius: 30px;
            text-decoration: none;
            color: #1e3a8a;
            font-weight: bold;
            font-size: 13px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.12);
            transition: all 0.25s ease;
        }

        .top-actions a:hover {
            background: #2563eb;
            color: white;
            transform: translateY(-2px);
        }

        /* =====================
           HERO
        ===================== */
        .hero {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: white;
            padding: 90px 20px 120px;
            text-align: center;
            position: relative;
        }

        .hero h1 {
            margin: 0;
            font-size: 38px;
            letter-spacing: 1px;
        }

        .hero p {
            margin-top: 14px;
            font-size: 18px;
            opacity: 0.95;
        }

        /* =====================
           CONTAINER
        ===================== */
        .container {
            max-width: 1100px;
            margin: -70px auto 40px;
            padding: 0 20px;
        }

        /* =====================
           CARD
        ===================== */
        .card {
            background: white;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 18px 40px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .card h2 {
            margin-top: 0;
            color: #1e3a8a;
            margin-bottom: 12px;
        }

        .card p {
            line-height: 1.8;
            color: #334155;
        }

        /* =====================
           GRID INFO
        ===================== */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
            margin-top: 20px;
        }

        .info {
            background: #f8fafc;
            border-radius: 16px;
            padding: 24px;
            border-left: 5px solid #2563eb;
            transition: transform 0.25s ease;
        }

        .info:hover {
            transform: translateY(-6px);
        }

        .info h3 {
            margin-top: 0;
            margin-bottom: 8px;
            color: #1e40af;
        }

        .info p {
            font-size: 14px;
            color: #475569;
        }

        /* =====================
           FOOTER
        ===================== */
        .footer {
            text-align: center;
            font-size: 13px;
            color: #64748b;
            padding: 25px;
        }
    </style>
</head>
<body>

    <!-- BUTTON POJOK -->
    <div class="top-actions">
        <a href="login.php">🚪 Login</a>
    </div>

    <!-- HERO -->
    <div class="hero">
        <h1>Sistem Informasi Inventaris Sekolah</h1>
        <p>SMP Negeri 1 Kesamben • Kabupaten Blitar</p>
    </div>

    <!-- CONTENT -->
    <div class="container">

        <div class="card">
            <h2>👋 Selamat Datang</h2>
            <p>
                Selamat datang di <b>Sistem Informasi Inventaris Sekolah</b>
                SMP Negeri 1 Kesamben Kabupaten Blitar.
                Sistem ini dirancang untuk mendukung pengelolaan sarana dan prasarana
                sekolah secara efektif, transparan, dan terintegrasi.
            </p>
        </div>

        <div class="card">
            <h2>🏫 Gambaran Sekolah</h2>
            <p>
                SMP Negeri 1 Kesamben merupakan lembaga pendidikan menengah pertama
                di Kabupaten Blitar yang berkomitmen terhadap peningkatan mutu pendidikan,
                tata kelola aset, dan pelayanan administrasi sekolah yang profesional.
            </p>
        </div>

        <div class="card">
            <h2>📊 Fungsi Sistem</h2>

            <div class="grid">
                <div class="info">
                    <h3>📦 Inventaris Barang</h3>
                    <p>Pendataan aset sekolah secara terstruktur dan terpusat.</p>
                </div>

                <div class="info">
                    <h3>📝 Survei Aset</h3>
                    <p>Monitoring kondisi barang dan laporan berkala.</p>
                </div>

                <div class="info">
                    <h3>📂 Arsip Digital</h3>
                    <p>Penyimpanan dokumen inventaris secara digital.</p>
                </div>

                <div class="info">
                    <h3>💰 Transparansi</h3>
                    <p>Mendukung akuntabilitas pengelolaan dana sekolah.</p>
                </div>
            </div>
        </div>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        © <?= date('Y') ?> SMP Negeri 1 Kesamben Kabupaten Blitar
    </div>

</body>
</html>
