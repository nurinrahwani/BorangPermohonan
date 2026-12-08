
<?php
session_start();

// Sambungan database
$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Tetapkan sumber data
$sumber = $_GET['sumber'] ?? 'mysql';

// Ambil mesej error dan data lama
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

// Kosongkan error selepas diambil
unset($_SESSION['errors']);
unset($_SESSION['old']);

// Nilai asal input
$nama = "";
$no_kp = "";
$email = "";
$tarikh = "";
$sebab = "";

// Paparkan data mengikut sumber yang dipilih
if (!empty($errors)) {

    // Jika terdapat error, paparkan data yang pernah diisi
    $data = $old;

} elseif ($sumber == "session") {

    $data = $_SESSION['permohonan'] ?? [];

} elseif ($sumber == "cookies") {

    $data = [];

    if (isset($_COOKIE['permohonan'])) {
        $data = json_decode($_COOKIE['permohonan'], true) ?? [];
    }

} else {

    // Ambil data daripada MySQL
    $result = $conn->query(
        "SELECT * FROM permohonan WHERE id = 1"
    );

    $data = [];

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
    }
}

// Masukkan data ke dalam input
$nama = $data['nama'] ?? "";
$no_kp = $data['no_kp'] ?? "";
$email = $data['email'] ?? "";
$tarikh = $data['tarikh'] ?? "";
$sebab = $data['sebab'] ?? "";

?>

<!DOCTYPE html>
<html>
<head>

    <title>Borang Permohonan Pelajar</title>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

    <!-- Tiga butang di bahagian atas -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?sumber=session"
           class="btn btn-primary">
            Session
        </a>

        <a href="index.php?sumber=cookies"
           class="btn btn-warning">
            Cookies
        </a>

        <a href="index.php?sumber=mysql"
           class="btn btn-success">
            MySQL
        </a>

    </div>

    <!-- Tajuk borang -->
    <h2 class="text-center mb-4">
        BORANG PERMOHONAN
    </h2>

    <h5 class="mb-4">
        Permohonan Bangun Awal Pada Hari Cuti
    </h5>

    <form action="proses.php" method="POST">

        <!-- Nama -->
        <div class="mb-3">

            <label class="form-label">
                Nama Penuh
                <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="nama"
                   class="form-control"
                   value="<?php echo htmlspecialchars($nama); ?>">

            <?php if (isset($errors['nama'])) { ?>
                <div class="text-danger">
                    <?php echo $errors['nama']; ?>
                </div>
            <?php } ?>

        </div>

        <!-- Nombor Kad Pengenalan -->
        <div class="mb-3">

            <label class="form-label">
                Nombor Kad Pengenalan
                <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="no_kp"
                   class="form-control"
                   value="<?php echo htmlspecialchars($no_kp); ?>">

            <?php if (isset($errors['no_kp'])) { ?>
                <div class="text-danger">
                    <?php echo $errors['no_kp']; ?>
                </div>
            <?php } ?>

        </div>

        <!-- Email -->
        <div class="mb-3">

            <label class="form-label">
                E-mel
                <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="email"
                   class="form-control"
                   value="<?php echo htmlspecialchars($email); ?>">

            <?php if (isset($errors['email'])) { ?>
                <div class="text-danger">
                    <?php echo $errors['email']; ?>
                </div>
            <?php } ?>

        </div>

        <!-- Tarikh -->
        <div class="mb-3">

            <label class="form-label">
                Tarikh Permohonan
                <span class="text-danger">*</span>
            </label>

            <input type="date"
                   name="tarikh"
                   class="form-control"
                   value="<?php echo htmlspecialchars($tarikh); ?>">

            <?php if (isset($errors['tarikh'])) { ?>
                <div class="text-danger">
                    <?php echo $errors['tarikh']; ?>
                </div>
            <?php } ?>

        </div>

        <!-- Sebab -->
        <div class="mb-3">

            <label class="form-label">
                Sebab Permohonan
                <span class="text-danger">*</span>
            </label>

            <textarea name="sebab"
                      class="form-control"
                      rows="3"><?php echo htmlspecialchars($sebab); ?></textarea>

            <?php if (isset($errors['sebab'])) { ?>
                <div class="text-danger">
                    <?php echo $errors['sebab']; ?>
                </div>
            <?php } ?>

        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary">
            Submit
        </button>

    </form>

</div>

</body>
</html>

<?php
$conn->close();
?>
