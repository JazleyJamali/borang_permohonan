
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_nama = 'borang_permohonan';

$tempoh_cookie = 120;

// Pastikan borang dihantar menggunakan POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit;
}

// Fungsi jika berlaku masalah database
function gagal($mesej) {
    $_SESSION['mesej_db'] = $mesej;
    header('Location: index.php?sumber=mysql');
    exit;
}

// Mengambil data daripada borang
$data = array(
    'nama' => isset($_POST['nama']) ? trim($_POST['nama']) : '',
    'no_matrik' => isset($_POST['no_matrik']) ? trim($_POST['no_matrik']) : '',
    'email' => isset($_POST['email']) ? trim($_POST['email']) : '',
    'no_telefon' => isset($_POST['no_telefon']) ? trim($_POST['no_telefon']) : ''
);

$ralat = array();

// VALIDATION NAMA
if ($data['nama'] == '') {
    $ralat['nama'] = 'Sila isi nama.';
} elseif (strlen($data['nama']) > 100) {
    $ralat['nama'] = 'Nama terlalu panjang.';
}

// VALIDATION NO MATRIK
if ($data['no_matrik'] == '') {
    $ralat['no_matrik'] = 'Sila isi nombor matrik.';
} elseif (!ctype_alnum($data['no_matrik'])) {
    $ralat['no_matrik'] = 'Nombor matrik mestilah huruf dan nombor sahaja.';
} elseif (strlen($data['no_matrik']) < 8 || strlen($data['no_matrik']) > 15) {
    $ralat['no_matrik'] = 'Nombor matrik mestilah antara 8 hingga 15 aksara.';
}

// VALIDATION EMAIL
if ($data['email'] == '') {
    $ralat['email'] = 'Sila isi email.';
} elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $ralat['email'] = 'Format email tidak sah.';
} elseif (strlen($data['email']) > 100) {
    $ralat['email'] = 'Email terlalu panjang.';
}

// VALIDATION NO TELEFON
if ($data['no_telefon'] == '') {
    $ralat['no_telefon'] = 'Sila isi nombor telefon.';
} elseif (!ctype_digit($data['no_telefon'])) {
    $ralat['no_telefon'] = 'Nombor telefon mestilah angka sahaja.';
} elseif (strlen($data['no_telefon']) < 10 || strlen($data['no_telefon']) > 11) {
    $ralat['no_telefon'] = 'Nombor telefon mestilah 10 atau 11 digit.';
}

// Jika terdapat ralat
if (count($ralat) > 0) {

    $_SESSION['ralat'] = $ralat;
    $_SESSION['lama'] = $data;

    header('Location: index.php');
    exit;
}

// SIMPAN DATA SESSION
$_SESSION['permohonan'] = $data;

// SIMPAN DATA COOKIES
setcookie(
    'permohonan',
    json_encode($data),
    time() + $tempoh_cookie,
    '/'
);

// SAMBUNGAN MYSQL
$db = @mysqli_connect($db_host, $db_user, $db_pass);

if (!$db) {
    gagal('Tak boleh sambung MySQL: ' . mysqli_connect_error());
}

mysqli_set_charset($db, 'utf8mb4');

// Cipta database jika belum ada
if (!mysqli_query($db, "CREATE DATABASE IF NOT EXISTS $db_nama")) {
    gagal('Gagal cipta database: ' . mysqli_error($db));
}

// Pilih database
mysqli_select_db($db, $db_nama);

// Cipta jadual jika belum ada
$sql_jadual = "CREATE TABLE IF NOT EXISTS permohonan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_matrik VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    no_telefon VARCHAR(11) NOT NULL
)";

if (!mysqli_query($db, $sql_jadual)) {
    gagal('Gagal cipta jadual: ' . mysqli_error($db));
}


// SEMAK DATA DALAM MYSQL
$semak = mysqli_query($db, "SELECT id FROM permohonan WHERE id = 1");

if (!$semak) {
    gagal('Gagal semak data: ' . mysqli_error($db));
}

// Jika data sudah ada, UPDATE
if (mysqli_num_rows($semak) > 0) {

    $sql = "UPDATE permohonan SET
                nama = ?,
                no_matrik = ?,
                email = ?,
                no_telefon = ?
            WHERE id = 1";

} else {

    // Jika belum ada data, INSERT
    $sql = "INSERT INTO permohonan
            (id, nama, no_matrik, email, no_telefon)
            VALUES (1, ?, ?, ?, ?)";
}

$stmt = mysqli_prepare($db, $sql);

if (!$stmt) {
    gagal('Gagal menyediakan arahan SQL: ' . mysqli_error($db));
}

mysqli_stmt_bind_param(
    $stmt,
    'ssss',
    $data['nama'],
    $data['no_matrik'],
    $data['email'],
    $data['no_telefon']
);

if (!mysqli_stmt_execute($stmt)) {
    gagal('Gagal simpan data: ' . mysqli_stmt_error($stmt));
}

// Pastikan hanya satu rekod disimpan
if (!mysqli_query($db, "DELETE FROM permohonan WHERE id <> 1")) {
    gagal('Gagal mengemas kini rekod: ' . mysqli_error($db));
}

// Tutup sambungan
mysqli_stmt_close($stmt);
mysqli_close($db);

// Kembali ke halaman utama
header('Location: index.php?sumber=session');
exit;


?>
