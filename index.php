<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$query = $conn->prepare("SELECT username, email, otp_expire FROM users WHERE username = ?");
$query->bind_param("s", $user);
$query->execute();
$result = $query->get_result();
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard - Sistem Login OTP</title>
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

    .dashboard-container {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 25px;
        backdrop-filter: blur(20px);
        padding: 45px 50px;
        width: 460px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
        animation: fadeInUp 0.8s ease forwards;
        text-align: center;
    }

    h2 {
        font-weight: 700;
        margin-bottom: 12px;
        font-size: 2em;
        letter-spacing: 1px;
        color: #fff;
        text-shadow: 0 2px 10px rgba(0,0,0,0.4);
    }

    .subtext {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 30px;
    }

    .content {
        background: rgba(255, 255, 255, 0.08);
        border-radius: 18px;
        padding: 22px;
        margin-bottom: 30px;
        box-shadow: inset 0 0 8px rgba(255,255,255,0.1);
    }

    .content p {
        color: rgba(255, 255, 255, 0.9);
        font-size: 15px;
        margin-bottom: 12px;
    }

    .logout-btn {
        background: linear-gradient(135deg, #ff6a00, #ee0979);
        color: #fff;
        padding: 12px 28px;
        border-radius: 12px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.4s ease;
        display: inline-block;
        box-shadow: 0 5px 15px rgba(255,105,0,0.4);
    }

    .logout-btn:hover {
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 10px 25px rgba(255,105,0,0.5);
    }

    @keyframes fadeInUp {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>

<div class="dashboard-container">
    <h2>Selamat Datang 🎉</h2>
    <p class="subtext"><?= htmlspecialchars($data['username']) ?> | <?= htmlspecialchars($data['email']) ?></p>

    <div class="content">
        <p>Anda berhasil login dengan sistem <b>verifikasi OTP</b>.</p>
    </div>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

</body>
</html>