
<?php

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

// PROSES PADAM SESSION
if (isset($_GET['hapus']) && $_GET['hapus'] == 'session') {

    $_SESSION = [];
    session_destroy();

    header("Location: index.php");
    exit;
}

// PROSES BORANG
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $no_matrik = trim($_POST['no_matrik'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $no_telefon = trim($_POST['no_telefon'] ?? '');

    // VALIDATION
    if (
        $nama == '' ||
        $no_matrik == '' ||
        $email == '' ||
        $no_telefon == ''
    ) {
        die("Sila lengkapkan semua maklumat.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Format email tidak sah.");
    }

    // SESSION
    $_SESSION['permohonan'] = [
        'nama' => $nama,
        'no_matrik' => $no_matrik,
        'email' => $email,
        'no_telefon' => $no_telefon
    ];

    // COOKIES (1 HARI)
    setcookie('nama', $nama, time() + 86400, '/');
    setcookie('no_matrik', $no_matrik, time() + 86400, '/');
    setcookie('email', $email, time() + 86400, '/');
    setcookie('no_telefon', $no_telefon, time() + 86400, '/');

    // MYSQL
    try {

        $pdo = new PDO(
            "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
            "root",
            ""
        );

        $sql = "INSERT INTO permohonan
        (nama, no_matrik, email, no_telefon)
        VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $nama,
            $no_matrik,
            $email,
            $no_telefon
        ]);

        header("Location: index.php?papar=session");
        exit;

    } catch (PDOException $e) {

        die("Ralat database: " . htmlspecialchars($e->getMessage()));

    }

}

?>
