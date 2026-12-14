
<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow border-0">
        <div class="card-body p-4 p-md-5">

            <!-- BUTTON PILIH SUMBER DATA -->
            <div class="d-flex justify-content-end gap-2 mb-3">

                <a href="index.php?sumber=session"
                   class="btn <?php echo aktif($sumber, 'session'); ?>">
                    Session
                </a>

                <a href="index.php?sumber=cookies"
                   class="btn <?php echo aktif($sumber, 'cookies'); ?>">
                    Cookies
                </a>

                <a href="index.php?sumber=mysql"
                   class="btn <?php echo aktif($sumber, 'mysql'); ?>">
                    MySQL
                </a>

            </div>

            <!-- MESEJ DATABASE -->
            <?php if ($mesej_db != '') { ?>
                <div class="alert alert-danger">
                    <?php echo h($mesej_db); ?>
                </div>
            <?php } ?>

            <!-- TAJUK BORANG -->
            <h3 class="text-primary fw-bold mb-4">
                Borang Permohonan
            </h3>

            <hr>

            <h5 class="mb-4">
                Sila Isi Maklumat Permohonan
            </h5>

            <!-- BORANG -->
            <form action="proses.php" method="post" novalidate>

                <div class="mb-3">

                    <label for="nama" class="form-label">
                        Nama <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        class="form-control<?php echo salah('nama'); ?>"
                        id="nama"
                        name="nama"
                        value="<?php echo h($data['nama']); ?>"
                        placeholder="Masukkan nama anda"
                        required
                    >

                    <?php mesej('nama'); ?>

                </div>

                <div class="mb-3">

                    <label for="no_matrik" class="form-label">
                        No Matrik <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        class="form-control<?php echo salah('no_matrik'); ?>"
                        id="no_matrik"
                        name="no_matrik"
                        value="<?php echo h($data['no_matrik']); ?>"
                        placeholder="Masukkan nombor matrik"
                        required
                    >

                    <?php mesej('no_matrik'); ?>

                </div>

                <div class="mb-3">

                    <label for="email" class="form-label">
                        Email <span class="text-danger">*</span>
                    </label>

                    <input
                        type="email"
                        class="form-control<?php echo salah('email'); ?>"
                        id="email"
                        name="email"
                        value="<?php echo h($data['email']); ?>"
                        placeholder="Masukkan email"
                        required
                    >

                    <?php mesej('email'); ?>

                </div>

                <div class="mb-4">

                    <label for="no_telefon" class="form-label">
                        No Telefon <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        class="form-control<?php echo salah('no_telefon'); ?>"
                        id="no_telefon"
                        name="no_telefon"
                        value="<?php echo h($data['no_telefon']); ?>"
                        placeholder="Masukkan nombor telefon"
                        required
                    >

                    <?php mesej('no_telefon'); ?>

                </div>

                <button type="submit" class="btn btn-success w-100">
                    Submit
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>
