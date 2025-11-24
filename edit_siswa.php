<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$id = $_GET['id'];
$sql = "SELECT * FROM students WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $nama_siswa = $_POST['nama_siswa'];
    $jenis_kelamin = $_POST['jenis_kelamin'];

    $sql = "UPDATE students SET nama_siswa='$nama_siswa', jenis_kelamin='$jenis_kelamin' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: siswa.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa - Absensi Kelas</title>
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
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .header h1 {
            color: #2c3e50;
            font-size: 28px;
            font-weight: 700;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            max-width: 600px;
        }
        .form-container h2 {
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 22px;
            font-weight: 600;
        }
        form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group label {
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        input, select {
            padding: 15px;
            border: 2px solid #e1e8ed;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: white;
        }
        input:focus, select:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            outline: none;
        }
        .button-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 10px;
        }
        button {
            padding: 15px 30px;
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(39, 174, 96, 0.4);
        }
        .back-btn {
            background: linear-gradient(45deg, #95a5a6, #7f8c8d);
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .back-btn:hover {
            box-shadow: 0 8px 25px rgba(127, 140, 141, 0.4);
        }
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; width: 100%; }
            .header { flex-direction: column; text-align: center; }
            .form-container { padding: 20px; max-width: none; }
            form { grid-template-columns: 1fr; }
            .button-group { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🏫 Absensi Kelas</h2>
        <a href="dashboard.php">📊 Dasbor</a>
        <a href="siswa.php" class="active">👨‍🎓 Data Siswa</a>
        <a href="absensi.php">📝 Data Absensi</a>
        <a href="logout.php">🚪 Keluar</a>
    </div>
    <div class="main">
        <div class="header">
            <h1>Edit Siswa</h1>
        </div>
        <div class="form-container">
            <h2>Edit Data Siswa</h2>
            <form action="edit_siswa.php?id=<?php echo $id; ?>" method="POST">
                <div class="form-group">
                    <label for="nama_siswa">Nama Siswa:</label>
                    <input type="text" id="nama_siswa" name="nama_siswa" value="<?php echo $row['nama_siswa']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin:</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="Laki-laki" <?php if($row['jenis_kelamin']=='Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                        <option value="Perempuan" <?php if($row['jenis_kelamin']=='Perempuan') echo 'selected'; ?>>Perempuan</option>
                    </select>
                </div>
                <div class="button-group">
                    <button type="submit" name="update">Update</button>
                    <a href="siswa.php" class="back-btn">Kembali</a>
                </div>
            </form>
        </div>
    </div>

    <?php $conn->close(); ?>
</body>
</html>
