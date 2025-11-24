<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$id = $_GET['id'];
$type = isset($_GET['type']) ? $_GET['type'] : 'absensi';

if ($type == 'siswa') {
    $sql = "DELETE FROM students WHERE id = $id";
    $redirect = "siswa.php";
} else {
    $sql = "DELETE FROM absensi WHERE id = $id";
    $redirect = "absensi.php";
}

if ($conn->query($sql) === TRUE) {
    header("Location: $redirect");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
