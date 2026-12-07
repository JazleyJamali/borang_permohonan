
<?php

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

$papar = $_GET['papar'] ?? '';
$paparanData = [];
$error = '';

$cookie_nama = $_COOKIE['nama'] ?? '';

// ==========================
// SESSION
// ==========================

if ($papar == 'session' && isset($_SESSION['permohonan'])) {

    $paparanData[] = $_SESSION['permohonan'];

}

// ==========================
// COOKIES
// ==========================

elseif ($papar == 'cookies') {

    if (isset($_COOKIE['nama'])) {

        $paparanData[] = [
            'nama' => $_COOKIE['nama'],
            'no_matrik' => $_COOKIE['no_matrik'] ?? '',
            'email' => $_COOKIE['email'] ?? '',
            'no_telefon' => $_COOKIE['no_telefon'] ?? ''
        ];

    }

}

// ==========================
// MYSQL
// ==========================

elseif ($papar == 'mysql') {

    try {

        $pdo = new PDO(
            "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
            "root",
            ""
        );

        $stmt = $pdo->query(
            "SELECT * FROM permohonan ORDER BY id DESC"
        );

        $paparanData = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {

        $error = "Database tidak dapat disambungkan.";

    }

}

// ==========================
// FUNCTION
// ==========================

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body {
            background-color: #eef3f9;
            font-family: Arial, sans-serif;
            color: #102b50;
        }

        .main-container {
            max-width: 1250px;
            margin: 55px auto;
        }

        .main-card {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 5px 25px rgba(16, 43, 80, 0.10);
        }

        .main-title {
            color: #102b50;
            font-weight: bold;
        }

        .btn-group-custom {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-theme {
            background-color: #102b50;
            color: white;
            border: 2px solid #102b50;
            border-radius: 7px;
            padding: 10px 20px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-theme:hover {
            background-color: #1c4778;
            color: white;
            border-color: #1c4778;
        }

        .btn-theme.active {
            background-color: white;
            color: #102b50;
        }

        .section-title {
            color: #102b50;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .form-label {
            color: #102b50;
            font-weight: 600;
        }

        .form-control {
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            padding: 11px;
        }

        .form-control:focus {
            border-color: #102b50;
            box-shadow: 0 0 0 0.2rem rgba(16, 43, 80, 0.12);
        }

        .btn-submit {
            background-color: #102b50;
            color: white;
            border: none;
            border-radius: 7px;
            padding: 12px;
            font-weight: bold;
        }

        .btn-submit:hover {
            background-color: #1c4778;
            color: white;
        }

        .table thead th {
            background-color: #102b50;
            color: white;
            padding: 14px;
        }

        .table tbody td {
            padding: 13px;
            vertical-align: middle;
        }

        .table {
            border-color: #d8e1ed;
        }

        .btn-back {
            background-color: #102b50;
            color: white;
            border: none;
            border-radius: 7px;
            padding: 11px;
            text-decoration: none;
            display: block;
            text-align: center;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-back:hover {
            background-color: #1c4778;
            color: white;
        }

        .divider {
            border-color: #d8e1ed;
            margin: 30px 0;
        }

        @media (max-width: 768px) {

            .main-container {
                margin: 20px 12px;
            }

            .main-card {
                padding: 20px;
            }

            .header-area {
                flex-direction: column;
                align-items: flex-start !important;
            }

            .btn-group-custom {
                width: 100%;
            }

            .btn-theme {
                flex: 1;
                text-align: center;
                padding: 9px;
            }

        }

    </style>

</head>

<body>

<div class="container-fluid main-container">

    <div class="main-card">

        <!-- HEADER -->

        <div class="d-flex justify-content-between align-items-center header-area flex-wrap gap-3">

            <h2 class="main-title mb-0">
                Borang Permohonan
            </h2>

            <!-- BUTTON SESSION COOKIES MYSQL -->

            <div class="btn-group-custom">

                <a href="?papar=session"
                   class="btn-theme <?= $papar == 'session' ? 'active' : '' ?>">
                    Session
                </a>

                <a href="?papar=cookies"
                   class="btn-theme <?= $papar == 'cookies' ? 'active' : '' ?>">
                    Cookies
                </a>

                <a href="?papar=mysql"
                   class="btn-theme <?= $papar == 'mysql' ? 'active' : '' ?>">
                    MySQL
                </a>

            </div>

        </div>

        <hr class="divider">

        <!-- JIKA HALAMAN DATA -->

        <?php if ($papar != ''): ?>

            <h4 class="section-title">
                Data <?= h(ucfirst($papar)) ?>
            </h4>

            <?php if ($error != ''): ?>

                <div class="alert alert-danger">
                    <?= h($error) ?>
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>No Matrik</th>
                                <th>Email</th>
                                <th>No Telefon</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (!empty($paparanData)): ?>

                                <?php foreach ($paparanData as $row): ?>

                                    <tr>

                                        <td>
                                            <?= h($row['id'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= h($row['nama'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= h($row['no_matrik'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= h($row['email'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= h($row['no_telefon'] ?? '-') ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="text-center">
                                        Tiada data dijumpai.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

            <!-- BUTTON KEMBALI HANYA UNTUK HALAMAN DATA -->

            <hr class="divider">

            <a href="index.php" class="btn-back">
                Kembali ke Borang
            </a>

        <!-- JIKA HALAMAN UTAMA -->

        <?php else: ?>

            <h4 class="section-title">
                Sila Isi Maklumat Permohonan
            </h4>

            <form action="proses.php" method="POST">

                <div class="mb-3">

                    <label class="form-label">Nama</label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        value="<?= h($cookie_nama) ?>"
                        placeholder="Masukkan nama anda"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">No Matrik</label>

                    <input
                        type="text"
                        name="no_matrik"
                        class="form-control"
                        placeholder="Masukkan nombor matrik"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">No Telefon</label>

                    <input
                        type="text"
                        name="no_telefon"
                        class="form-control"
                        placeholder="Masukkan nombor telefon"
                        required
                    >

                </div>

                <button type="submit" class="btn btn-submit w-100">
                    Hantar Permohonan
                </button>

            </form>

        <?php endif; ?>

    </div>

</div>

</body>
</html>