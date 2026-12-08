
<?php

session_start();

// 1. Sambungan database
$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// 2. Ambil data daripada borang
$nama = trim($_POST['nama'] ?? '');
$no_kp = trim($_POST['no_kp'] ?? '');
$email = trim($_POST['email'] ?? '');
$tarikh = trim($_POST['tarikh'] ?? '');
$sebab = trim($_POST['sebab'] ?? '');

// 3. Validation
$errors = [];

if (empty($nama)) {
    $errors['nama'] = "Sila isi nama penuh.";
}

if (empty($no_kp)) {
    $errors['no_kp'] = "Sila isi nombor kad pengenalan.";
} elseif (!ctype_digit($no_kp)) {
    $errors['no_kp'] = "Nombor kad pengenalan mestilah angka sahaja.";
} elseif (strlen($no_kp) != 12) {
    $errors['no_kp'] = "Nombor kad pengenalan mestilah 12 digit.";
}

if (empty($email)) {
    $errors['email'] = "Sila isi alamat e-mel.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "E-mel anda tidak lengkap atau tidak sah.";
}

if (empty($tarikh)) {
    $errors['tarikh'] = "Sila pilih tarikh permohonan.";
} elseif (!DateTime::createFromFormat('!Y-m-d', $tarikh) ||
          DateTime::createFromFormat('!Y-m-d', $tarikh)->format('Y-m-d') !== $tarikh) {
    $errors['tarikh'] = "Tarikh permohonan tidak sah.";
}

if (empty($sebab)) {
    $errors['sebab'] = "Sila nyatakan sebab permohonan.";
}

// 4. Jika terdapat error
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;

    $_SESSION['old'] = [
        'nama' => $nama,
        'no_kp' => $no_kp,
        'email' => $email,
        'tarikh' => $tarikh,
        'sebab' => $sebab
    ];

    header("Location: index.php");
    exit();
}

// 5. Simpan data dalam Session
$data = [
    'nama' => $nama,
    'no_kp' => $no_kp,
    'email' => $email,
    'tarikh' => $tarikh,
    'sebab' => $sebab
];

$_SESSION['permohonan'] = $data;

// 6. Simpan data dalam Cookies selama 3 minit
setcookie(
    'permohonan',
    json_encode($data),
    time() + 180,
    '/'
);

// 7. Simpan data dalam MySQL
$sql = "INSERT INTO permohonan
        (id, nama, no_kp, email, tarikh, sebab)
        VALUES (1, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
        nama = VALUES(nama),
        no_kp = VALUES(no_kp),
        email = VALUES(email),
        tarikh = VALUES(tarikh),
        sebab = VALUES(sebab)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param(
    "sssss",
    $nama,
    $no_kp,
    $email,
    $tarikh,
    $sebab
);

if ($stmt->execute()) {

    unset($_SESSION['errors']);
    unset($_SESSION['old']);

    header("Location: index.php?sumber=mysql");
    exit();

} else {
    die("Data gagal disimpan: " . $stmt->error);
}

$stmt->close();
$conn->close();

?>
