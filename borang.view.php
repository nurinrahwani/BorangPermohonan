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