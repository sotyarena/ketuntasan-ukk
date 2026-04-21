<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

// Fungsi untuk generate token baru
function generateNewToken() {
    $_SESSION['token'] = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
    $_SESSION['token_expiry'] = time() + (15 * 60); // Valid 15 menit
}

// Generate token jika pertama kali buka halaman
if (!isset($_SESSION['token'])) {
    generateNewToken();
}

// Update token jika tombol ditekan secara manual
if (isset($_POST['update_token'])) {
    generateNewToken();
}

// Cek jika token sudah expired secara alami (otomatis ganti saat refresh/akses)
if (time() > $_SESSION['token_expiry']) {
    generateNewToken();
}

$remaining = $_SESSION['token_expiry'] - time();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Token Pengawas</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #1a202c; color: white; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .panel { text-align: center; background: #2d3748; padding: 50px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); border: 2px solid #4a5568; }
        .token-display { font-size: 85px; font-weight: 900; letter-spacing: 12px; color: #4fd1c5; margin: 20px 0; text-shadow: 0 0 20px rgba(79, 209, 197, 0.4); }
        .timer { font-size: 18px; color: #a0aec0; margin-bottom: 30px; }
        button { background: #e53e3e; color: white; border: none; padding: 15px 30px; font-size: 16px; font-weight: bold; border-radius: 8px; cursor: pointer; transition: 0.2s; }
        button:hover { background: #c53030; transform: scale(1.05); }
        .info { margin-top: 20px; font-size: 14px; color: #718096; }
    </style>
</head>
<body>

<div class="panel">
    <h2 style="margin: 0; color: #cbd5e0;">KODE AKSES UKK TKJ</h2>
    <div class="token-display"><?php echo $_SESSION['token']; ?></div>
    
    <div class="timer">
        Berlaku hingga: <strong><?php echo date('H:i:s', $_SESSION['token_expiry']); ?></strong> 
        (<?php echo ceil($remaining / 60); ?> menit lagi)
    </div>

    <form method="POST">
        <button type="submit" name="update_token">GENERATE TOKEN BARU</button>
    </form>

    <div class="info">Siswa harus memasukkan kode di atas pada halaman login.</div>
</div>

</body>
</html>