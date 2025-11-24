<?php
session_start();

// If user clicked confirm logout
if (isset($_POST['confirm_logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// If user clicked cancel or accessed directly, redirect to dashboard
if (isset($_POST['cancel_logout']) || !isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keluar - Absensi Kelas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            position: relative;
            overflow: hidden;
        }
        body:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="80" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="60" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="60" cy="30" r="1.5" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: 100px 100px;
            animation: float 20s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .logout-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 450px;
            position: relative;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-align: center;
        }
        .logout-container h2 {
            color: #2c3e50;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .logout-container h2:before {
            content: '👋';
            font-size: 32px;
        }
        .logout-message {
            color: #7f8c8d;
            font-size: 16px;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .user-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .user-info h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }
        .user-info p {
            margin: 5px 0 0 0;
            opacity: 0.9;
        }
        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            min-width: 120px;
        }
        .logout-btn {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
        }
        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(231, 76, 60, 0.4);
        }
        .cancel-btn {
            background: linear-gradient(45deg, #95a5a6, #7f8c8d);
            color: white;
        }
        .cancel-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(127, 140, 141, 0.4);
        }
        @media (max-width: 480px) {
            .logout-container {
                width: 90%;
                margin: 20px;
                padding: 30px 20px;
            }
            .button-group {
                flex-direction: column;
            }
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <h2>Konfirmasi Keluar</h2>
        <div class="user-info">
            <h3><?php echo htmlspecialchars($_SESSION['username']); ?></h3>
            <p>Administrator - Sistem Absensi Kelas</p>
        </div>
        <div class="logout-message">
            <p>Apakah Anda yakin ingin keluar dari sistem?</p>
            <p>Anda akan diarahkan kembali ke halaman masuk.</p>
        </div>
        <form method="POST">
            <div class="button-group">
                <button type="submit" name="confirm_logout" class="btn logout-btn">Ya, Keluar</button>
                <button type="submit" name="cancel_logout" class="btn cancel-btn">Batal</button>
            </div>
        </form>
    </div>
</body>
</html>
