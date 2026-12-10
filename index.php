<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sumber = $_GET['sumber'] ?? 'mysql';

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors']);
unset($_SESSION['old']);

if (!empty($errors)) {
    $data = $old;

} elseif ($sumber == "session") {
    $data = $_SESSION['permohonan'] ?? [];

} elseif ($sumber == "cookies") {
    $data = [];

    if (isset($_COOKIE['permohonan'])) {
        $data = json_decode($_COOKIE['permohonan'], true) ?? [];
    }

} else {
    $result = $conn->query("SELECT * FROM permohonan WHERE id = 1");

    $data = [];

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
    }
}

$nama = $data['nama'] ?? "";
$no_kp = $data['no_kp'] ?? "";
$email = $data['email'] ?? "";
$tarikh = $data['tarikh'] ?? "";
$sebab = $data['sebab'] ?? "";

$conn->close();

require 'borang.view.php';