<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

// --- KONFIGURASI DATABASE ---
$host = 'localhost'; $db = 'kelulusan_db'; $user = 'root'; $pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) { 
    $pesan = "<div class='alert error'>Koneksi database terputus.</div>"; 
}

$pesan = "";
$siswa = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input_nis   = $_POST['nis'];
    $input_token = strtoupper(trim($_POST['token']));

    if (!isset($_SESSION['token'])) {
        $pesan = "<div class='alert error'>Token belum dibuat oleh pengawas.</div>";
    } elseif (time() > $_SESSION['token_expiry']) {
        $pesan = "<div class='alert error'>Token kedaluwarsa! Minta kode baru ke pengawas.</div>";
    } elseif ($input_token !== $_SESSION['token']) {
        $pesan = "<div class='alert error'>Kode token yang Anda masukkan salah.</div>";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM siswa WHERE nis = ?");
        $stmt->execute([$input_nis]);
        $siswa = $stmt->fetch();
        if (!$siswa) $pesan = "<div class='alert warning'>NIS tidak ditemukan dalam sistem.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kelulusan UKK TKJ 2026</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e293b;
            --accent: #3b82f6;
            --success: #10b981;
            --danger: #ef4444;
            --bg: #f1f5f9;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 20px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #334155;
        }

        .main-card {
            background: white;
            width: 100%;
            max-width: 450px;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .header {
            background: var(--primary);
            padding: 40px 20px;
            text-align: center;
            color: white;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .header p {
            margin: 10px 0 0;
            opacity: 0.8;
            font-size: 14px;
        }

        .content {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #64748b;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
            box-sizing: border-box;
            font-family: inherit;
        }

        input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Alert Styles */
        .alert {
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }
        .error { background: #fef2f2; color: #991b1b; border: 1px solid #fee2e2; }
        .warning { background: #fffbeb; color: #92400e; border: 1px solid #fef3c7; }

        /* Result Section */
        .result-container {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 2px dashed #e2e8f0;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .student-name {
            font-size: 20px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 5px;
        }

        .student-nis {
            text-align: center;
            font-size: 14px;
            color: #64748b;
            margin-bottom: 20px;
        }

        .status-card {
            padding: 20px;
            border-radius: 15px;
            text-align: center;
        }

        .status-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .status-text {
            font-size: 28px;
            font-weight: 800;
        }

        .lulus { background: #ecfdf5; color: #065f46; }
        .gagal { background: #fef2f2; color: #991b1b; }

        .score-badge {
            display: inline-block;
            margin-top: 15px;
            background: #f8fafc;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 13px;
            border: 1px solid #e2e8f0;
        }

        footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<div class="main-card">
    <div class="header">
        <h1>HASIL UJI KOMPETENSI KEJURUAN</h1>
        <p>Teknik Komputer dan Jaringan 2025/2026</p>
    </div>

    <div class="content">
        <?php echo $pesan; ?>

        <form method="POST">
            <div class="form-group">
                <label>NOMOR INDUK SISWA (NIS)</label>
                <input type="text" name="nis" placeholder="Contoh: 12345" required>
            </div>
            <div class="form-group">
                <label>KODE AKSES TOKEN</label>
                <input type="text" name="token" placeholder="Masukkan 6 Digit Token" required maxlength="6" style="text-transform: uppercase;">
            </div>
            <button type="submit">LIHAT HASIL SEKARANG</button>
        </form>

        <?php if ($siswa): ?>
            <div class="result-container">
                <div class="student-name"><?php echo htmlspecialchars($siswa['nama']); ?></div>
                <div class="student-nis">NIS: <?php echo htmlspecialchars($siswa['nis']); ?></div>
                
                <div class="status-card <?php echo $siswa['status'] == 'LULUS' ? 'lulus' : 'gagal'; ?>">
                    <div class="status-label">Status Kelulusan</div>
                    <div class="status-text"><?php echo $siswa['status']; ?></div>
                </div>

                <div style="text-align: center;">
                    <div class="score-badge">
                        Predikat : <strong><?php echo $siswa['predikat']; ?></strong>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>


</body>
</html>