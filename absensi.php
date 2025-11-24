<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Absensi - Absensi Kelas</title>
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
            margin-bottom: 30px;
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
        .print-btn {
            background: linear-gradient(45deg, #3498db, #2980b9);
        }
        .print-btn:hover {
            box-shadow: 0 8px 25px rgba(52, 152, 219, 0.4);
        }
        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            padding: 20px 15px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
        }
        td {
            padding: 18px 15px;
            border-bottom: 1px solid #f1f3f4;
            color: #2c3e50;
            font-weight: 500;
        }
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        tr:hover {
            background: #e8f4fd;
            transition: background 0.3s ease;
        }
        .status-hadir {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .status-tidak-hadir {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .status-sakit, .status-izin {
            background: linear-gradient(45deg, #f39c12, #e67e22);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .action-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-right: 5px;
            transition: all 0.3s ease;
        }
        .edit-btn {
            background: linear-gradient(45deg, #f39c12, #e67e22);
            color: white;
        }
        .edit-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4);
        }
        .delete-btn {
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            color: white;
        }
        .delete-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.4);
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
            font-style: italic;
        }
        .success-message {
            background: rgba(39, 174, 96, 0.1);
            color: #27ae60;
            padding: 15px;
            border-radius: 10px;
            border-left: 4px solid #27ae60;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; width: 100%; }
            .header { flex-direction: column; text-align: center; }
            .form-container { padding: 20px; }
            form { grid-template-columns: 1fr; }
            .button-group { flex-direction: column; }
            .table-container { overflow-x: auto; }
            table { min-width: 800px; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>🏫 Absensi Kelas</h2>
        <a href="dashboard.php">📊 Dasbor</a>
        <a href="siswa.php">👨‍🎓 Data Siswa</a>
        <a href="absensi.php" class="active">📝 Data Absensi</a>
        <a href="logout.php">🚪 Keluar</a>
    </div>
    <div class="main">
        <div class="header">
            <h1>Data Absensi</h1>
        </div>

        <div class="form-container">
            <h2>Tambah Data Absensi</h2>
            <form action="absensi.php" method="POST">
                <div class="form-group">
                    <label for="student_id">Nama Siswa:</label>
                    <select id="student_id" name="student_id" required>
                        <option value="">Pilih Siswa</option>
                        <?php
                        $sql_students = "SELECT id, nama_siswa, jenis_kelamin FROM students ORDER BY nama_siswa";
                        $result_students = $conn->query($sql_students);
                        if ($result_students->num_rows > 0) {
                            while($student = $result_students->fetch_assoc()) {
                                echo "<option value='" . $student["id"] . "'>" . $student["nama_siswa"] . " (" . $student["jenis_kelamin"] . ")</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="hari">Hari:</label>
                    <select id="hari" name="hari" required>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                        <option value="Minggu">Minggu</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tanggal">Tanggal:</label>
                    <input type="date" id="tanggal" name="tanggal" required>
                </div>
                <div class="form-group">
                    <label for="kehadiran">Kehadiran:</label>
                    <select id="kehadiran" name="kehadiran" required>
                        <option value="Hadir">Hadir</option>
                        <option value="Tidak Hadir">Tidak Hadir</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Izin">Izin</option>
                    </select>
                </div>
                <div class="button-group">
                    <button type="submit" name="submit">Tambah Absensi</button>
                    <button type="button" class="print-btn" onclick="window.print()">Cetak Absensi</button>
                </div>
            </form>

            <?php
            if (isset($_POST['submit'])) {
                $student_id = $_POST['student_id'];
                $hari = $_POST['hari'];
                $tanggal = $_POST['tanggal'];
                $kehadiran = $_POST['kehadiran'];

                $sql = "INSERT INTO absensi (student_id, hari, tanggal, kehadiran) VALUES ('$student_id', '$hari', '$tanggal', '$kehadiran')";

                if ($conn->query($sql) === TRUE) {
                    echo "<div class='success-message'>Absensi berhasil ditambahkan.</div>";
                } else {
                    echo "<div class='success-message' style='background: rgba(231, 76, 60, 0.1); color: #e74c3c; border-left-color: #e74c3c;'>Error: " . $sql . "<br>" . $conn->error . "</div>";
                }
            }
            ?>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Jenis Kelamin</th>
                        <th>Hari</th>
                        <th>Tanggal</th>
                        <th>Kehadiran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT a.*, s.nama_siswa, s.jenis_kelamin FROM absensi a JOIN students s ON a.student_id = s.id ORDER BY a.tanggal DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $no = 1;
                        while($row = $result->fetch_assoc()) {
                            $status_class = '';
                            switch($row["kehadiran"]) {
                                case 'Hadir':
                                    $status_class = 'status-hadir';
                                    break;
                                case 'Tidak Hadir':
                                    $status_class = 'status-tidak-hadir';
                                    break;
                                case 'Sakit':
                                case 'Izin':
                                    $status_class = 'status-sakit';
                                    break;
                            }
                            echo "<tr>";
                            echo "<td>" . $no . "</td>";
                            $no++;
                            echo "<td>" . $row["nama_siswa"] . "</td>";
                            echo "<td>" . ($row["jenis_kelamin"] ? $row["jenis_kelamin"] : "-") . "</td>";
                            echo "<td>" . $row["hari"] . "</td>";
                            echo "<td>" . $row["tanggal"] . "</td>";
                            echo "<td><span class='" . $status_class . "'>" . $row["kehadiran"] . "</span></td>";
                            echo "<td>";
                            echo "<a href='edit.php?id=" . $row["id"] . "' class='action-btn edit-btn'>Edit</a>";
                            echo "<a href='hapus.php?id=" . $row["id"] . "' class='action-btn delete-btn' onclick='return confirm(\"Apakah Anda yakin ingin menghapus?\")'>Hapus</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='no-data'>Tidak ada data absensi.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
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
