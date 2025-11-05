<?php
require_once 'config.php';
session_start();

$page = $_GET['page'] ?? 'login';

if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}

// LOGIN
if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($conn->real_escape_string($_POST['username']));
    $password = $_POST['password'];
    $result = $conn->query("SELECT * FROM users WHERE username='$username' LIMIT 1");
    $user = $result->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        $otp = rand(100000, 999999);
        $expire = date("Y-m-d H:i:s", strtotime("+5 minutes"));
        $conn->query("UPDATE users SET otp='$otp', otp_expire='$expire' WHERE id={$user['id']}");
        // Kirim OTP
        $send = sendOTP($user['email'], $otp);
        if ($send === true) {
            $_SESSION['pending_email'] = $user['email'];
            header("Location: ?page=verify");
            exit;
        } else {
            $error = "Gagal mengirim OTP. Coba lagi.<br><small style='color:#555;'>$send</small>";
        }
    } else {
        $error = "Username atau password salah.";
    }
}

// REGISTER
if ($page === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($conn->real_escape_string($_POST['username']));
    $email    = trim($conn->real_escape_string($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $check = $conn->query("SELECT id FROM users WHERE email='$email' LIMIT 1");
    if ($check->num_rows > 0) {
        $error = "Email sudah digunakan.";
    } else {
        $insert = $conn->query("INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')");
        if ($insert) {
            echo "<script>alert('Pendaftaran berhasil! Silakan login.');window.location='index.php';</script>";
            exit;
        } else {
            $error = "Terjadi kesalahan saat pendaftaran.";
        }
    }
}

// OTP
if ($page === 'verify' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['pending_email'])) {
        header("Location: index.php");
        exit;
    }
    $email = $_SESSION['pending_email'];
    $otp   = trim($_POST['otp']);
    $result = $conn->query("SELECT * FROM users WHERE email='$email' AND otp='$otp' LIMIT 1");
    $user = $result->fetch_assoc();
    if ($user) {
        if (strtotime($user['otp_expire']) > time()) {
            $_SESSION['user'] = $user['username'];
            $conn->query("UPDATE users SET otp=NULL, otp_expire=NULL WHERE id={$user['id']}");
            unset($_SESSION['pending_email']);
            echo "<script>alert('Verifikasi berhasil!');window.location='index.php';</script>";
            exit;
        } else {
            $error = "OTP sudah kadaluarsa.";
        }
    } else {
        $error = "Kode OTP salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login & OTP</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
    }

    .container {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 25px;
        backdrop-filter: blur(20px);
        padding: 45px 35px;
        width: 360px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
        animation: fadeInUp 0.8s ease forwards;
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        font-weight: 700;
        font-size: 1.8em;
        letter-spacing: 1px;
        color: #fff;
        text-shadow: 0 2px 10px rgba(0,0,0,0.4);
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    input {
        padding: 12px 16px;
        border-radius: 12px;
        border: none;
        outline: none;
        font-size: 15px;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        transition: all 0.3s ease;
        backdrop-filter: blur(5px);
        box-shadow: inset 0 0 5px rgba(255,255,255,0.1);
    }

    input::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }

    input:focus {
        background: rgba(255, 255, 255, 0.2);
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
    }

    button {
        background: linear-gradient(135deg, #ff6a00, #ee0979);
        color: #fff;
        padding: 12px;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.4s ease;
        box-shadow: 0 5px 15px rgba(255, 105, 0, 0.4);
    }

    button:hover {
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 10px 25px rgba(255, 105, 0, 0.5);
    }

    p {
        font-size: 14px;
        text-align: center;
        margin-top: 10px;
        color: rgba(255, 255, 255, 0.8);
    }

    a {
        color: #ff6a00;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.3s;
    }

    a:hover {
        color: #ee0979;
        text-decoration: underline;
    }

    .error {
        background: rgba(255, 0, 0, 0.2);
        color: #ffbaba;
        border-left: 4px solid #ff6b6b;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 8px;
        text-align: center;
        font-size: 14px;
        box-shadow: 0 2px 10px rgba(255,0,0,0.2);
    }

    @keyframes fadeInUp {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>
<div class="container">
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if ($page === 'login'): ?>
        <h2>Login</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p>Belum punya akun? <a href="?page=register">Daftar</a></p>

    <?php elseif ($page === 'register'): ?>
        <h2>Daftar Akun Baru</h2>
        <form method="POST" action="?page=register">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="index.php">Login</a></p>

    <?php elseif ($page === 'verify'): ?>
        <h2>Verifikasi OTP</h2>
        <form method="POST" action="?page=verify">
            <p style="font-size:13px;text-align:center;margin-bottom:10px;">
                Masukkan kode OTP yang dikirim ke email
                <b><?= htmlspecialchars($_SESSION['pending_email']) ?></b>
            </p>
            <input type="text" name="otp" placeholder="Masukkan Kode OTP" required>
            <button type="submit">Verifikasi</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
