<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

// Statistik
$sql_total_absensi = "SELECT COUNT(*) as total FROM absensi";
$result_total = $conn->query($sql_total_absensi);
$total_absensi = $result_total->fetch_assoc()['total'];

$sql_hadir = "SELECT COUNT(*) as total FROM absensi WHERE kehadiran = 'Hadir'";
$result_hadir = $conn->query($sql_hadir);
$total_hadir = $result_hadir->fetch_assoc()['total'];

$sql_tidak_hadir = "SELECT COUNT(*) as total FROM absensi WHERE kehadiran = 'Tidak Hadir'";
$result_tidak_hadir = $conn->query($sql_tidak_hadir);
$total_tidak_hadir = $result_tidak_hadir->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Absensi Kelas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
        }
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            color: white;
            height: 100vh;
            padding: 30px 20px;
            position: fixed;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        .sidebar h2 {
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: 600;
            text-align: center;
            border-bottom: 2px solid #3498db;
            padding-bottom: 15px;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            margin-bottom: 8px;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
            position: relative;
        }
        .sidebar a:hover, .sidebar a.active {
            background: linear-gradient(45deg, #3498db, #2980b9);
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        .sidebar a:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: #3498db;
            border-radius: 2px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .sidebar a.active:before { opacity: 1; }
        .main {
            margin-left: 280px;
            padding: 30px;
            width: calc(100% - 280px);
            background: #f8f9fa;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: linear-gradient(135deg, #4CAF50, #45a049);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            color: white;
        }
        .header-content {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .header h1 {
            color: white;
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .header h1:before {
            content: '📚';
            font-size: 32px;
        }
        .welcome-text {
            font-size: 16px;
            opacity: 0.9;
            margin: 5px 0 0 0;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        .stat {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
        }
        .stat-icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: block;
        }
        .stat.total-absensi {
            border-left: 5px solid #3498db;
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.1), rgba(52, 152, 219, 0.05));
        }
        .stat.total-hadir {
            border-left: 5px solid #27ae60;
            background: linear-gradient(135deg, rgba(39, 174, 96, 0.1), rgba(39, 174, 96, 0.05));
        }
        .stat.total-tidak-hadir {
            border-left: 5px solid #e74c3c;
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.1), rgba(231, 76, 60, 0.05));
        }
        .stat h2 {
            color: #2c3e50;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .stat p {
            color: #7f8c8d;
            font-size: 16px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat {
            animation: fadeInUp 0.6s ease-out;
        }

        .stat:nth-child(1) { animation-delay: 0.1s; }
        .stat:nth-child(2) { animation-delay: 0.2s; }
        .stat:nth-child(3) { animation-delay: 0.3s; }

        /* Additional classroom theme elements */
        .main::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><text fill="%23ffffff" font-size="20" y="50%">📚</text></svg>') repeat;
            opacity: 0.02;
            pointer-events: none;
            z-index: 0;
        }

        .main {
            position: relative;
            z-index: 1;
        }

        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; width: 100%; }
            .header { flex-direction: column; text-align: center; }
            .stats { grid-template-columns: 1fr; }
            .stat-icon { font-size: 36px; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🏫 Absensi Kelas</h2>
        <a href="dashboard.php" class="active">📊 Dasbor</a>
        <a href="siswa.php">👨‍🎓 Data Siswa</a>
        <a href="absensi.php">📝 Data Absensi</a>
        <a href="logout.php">🚪 Keluar</a>
    </div>
    <div class="main">
        <div class="header">
            <div class="header-content">
                <h1>Dasbor</h1>
                <div class="welcome-text">Selamat datang di Sistem Absensi Kelas! 🎓</div>
            </div>
        </div>
        <div class="stats">
            <div class="stat total-absensi">
                <span class="stat-icon">📋</span>
                <h2><?php echo $total_absensi; ?></h2>
                <p>Total Absensi</p>
            </div>
            <div class="stat total-hadir">
                <span class="stat-icon">✅</span>
                <h2><?php echo $total_hadir; ?></h2>
                <p>Total Hadir</p>
            </div>
            <div class="stat total-tidak-hadir">
                <span class="stat-icon">❌</span>
                <h2><?php echo $total_tidak_hadir; ?></h2>
                <p>Total Tidak Hadir</p>
            </div>
        </div>
    </div>

    <footer style="
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 15px;
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: white;
        text-align: center;
        border-top: 2px solid #3498db;
        box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
        z-index: 1000;
    ">
        <div style="max-width: 1200px; margin: 0 auto;">
        <p style="margin: 0; font-size: 14px; font-weight: 600;">
               Dibuat oleh: Syahrul Hidayah | <a href="https://wa.me/085854388231" target="_blank" style="color: white; text-decoration: none;"> 📱 💬 </a> | <a href="https://www.instagram.com/srullxz" target="_blank" style="color: white; text-decoration: none;">📸 @srullxz</a>
            </p>
        </div>
    </footer>

    <?php $conn->close(); ?>
</body>
</html>
